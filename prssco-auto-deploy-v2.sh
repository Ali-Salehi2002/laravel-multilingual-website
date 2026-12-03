#!/usr/bin/env bash
set -Eeuo pipefail

site=/home/pachim/prssco.ir
remote=https://github.com/Ali-Salehi2002/laravel-multilingual-website.git
unit=prssco-github-deploy
installed=/usr/local/sbin/prssco-auto-deploy

fail() {
    printf '%s\n' "$*" >&2
    exit 1
}

clear_caches() {
    php artisan config:clear
    php artisan route:clear
    php artisan event:clear
    php artisan view:clear
    php artisan package:discover --no-interaction
}

deploy() {
    [[ $(id -un) == pachim ]] || fail 'Deployment must run as pachim.'
    cd "$site"
    exec 9>"${STATE_DIRECTORY:?Missing service state directory}/deploy.lock"
    flock -n 9 || exit 0

    [[ $(git symbolic-ref --short HEAD) == master ]] ||
        fail 'The live checkout must be on master.'
    export GIT_TERMINAL_PROMPT=0
    git fetch --no-tags "$remote" '+refs/heads/master:refs/remotes/prssco-github/master'
    previous=$(git rev-parse HEAD)
    target=$(git rev-parse refs/remotes/prssco-github/master)
    [[ $target != "$previous" ]] || return 0
    git merge-base --is-ancestor "$previous" "$target" ||
        fail 'GitHub master has diverged from the live checkout.'
    git read-tree -m -u -n "$previous" "$target" ||
        fail 'GitHub master would overwrite files in the live checkout. Review the paths above.'
    git diff --quiet "$previous" "$target" -- .env storage database/migrations ||
        fail 'This push changes production data paths or migrations and needs a manual deployment review.'
    [[ -f .env && -f vendor/autoload.php ]] || fail 'Missing .env or installed Composer dependencies.'
    [[ ! -e storage/framework/down ]] || fail 'The site is already in maintenance mode.'

    stage=$(mktemp -d "$site/.prssco-deploy.XXXXXXXX")
    maintenance=0
    updated=0
    vendor_saved=0
    build_saved=0
    new_build=0

    finish() {
        result=$?
        trap - EXIT
        set +e
        if (( result != 0 && maintenance )); then
            restored=1
            if (( updated )); then
                if [[ $(git rev-parse HEAD) != "$target" ]] ||
                    ! git read-tree -m -u "$target" "$previous" ||
                    ! git update-ref -m 'Rollback prssco.ir deployment' HEAD "$previous" "$target"; then
                    restored=0
                fi
            fi
            if (( vendor_saved )); then
                rm -rf -- vendor
                mv -T -- "$stage/previous-vendor" vendor || restored=0
            fi
            if (( new_build )); then
                rm -rf -- public/build
            fi
            if (( build_saved )); then
                mv -T -- "$stage/previous-build" public/build || restored=0
            fi
            if (( restored )) && clear_caches && php artisan up; then
                printf 'Restored the live checkout to %s.\n' "$previous" >&2
            else
                printf 'Rollback needs attention. Build and backup files are in %s.\n' "$stage" >&2
                exit "$result"
            fi
        fi
        rm -rf -- "$stage"
        exit "$result"
    }
    trap finish EXIT
    trap 'exit 143' TERM
    trap 'exit 130' INT

    mkdir "$stage/source"
    git archive "$target" | tar -xf - -C "$stage/source"
    (
        cd "$stage/source"
        if [[ -f package-lock.json ]]; then
            npm ci --include=dev --no-audit --no-fund
        else
            npm install --include=dev --no-audit --no-fund
        fi
        npm run build
        test -s public/build/manifest.json
        if ! git -C "$site" diff --quiet "$previous" "$target" -- composer.json composer.lock; then
            composer install --no-dev --prefer-dist --no-interaction --optimize-autoloader --no-scripts
        fi
    )
    if [[ -d public/build/assets ]]; then
        mkdir -p "$stage/source/public/build/assets"
        cp -an -- public/build/assets/. "$stage/source/public/build/assets/"
    fi

    # Check again after building in case another process updated the checkout.
    [[ $(git rev-parse HEAD) == "$previous" ]] ||
        fail 'The live commit changed while the assets were building.'
    git read-tree -m -u -n "$previous" "$target" ||
        fail 'GitHub master would overwrite files in the live checkout. Review the paths above.'
    php artisan down --render='errors::503'
    maintenance=1

    git merge --ff-only --no-overwrite-ignore "$target"
    updated=1
    if [[ -d "$stage/source/vendor" ]]; then
        mv -T -- vendor "$stage/previous-vendor"
        vendor_saved=1
        mv -T -- "$stage/source/vendor" vendor
    fi
    if [[ -e public/build ]]; then
        mv -T -- public/build "$stage/previous-build"
        build_saved=1
    fi
    mv -T -- "$stage/source/public/build" public/build
    new_build=1
    clear_caches
    php artisan route:list > /dev/null
    php artisan up
    maintenance=0
    printf 'Deployed %s to prssco.ir.\n' "$target"
}

install_timer() {
    [[ $EUID -eq 0 ]] || fail 'Run the installer with sudo.'
    [[ -d "$site/.git" ]] || fail 'The expected Git checkout was not found.'
    for command in git php composer node npm flock systemctl; do
        command -v "$command" > /dev/null || fail "Missing command: $command"
    done
    if [[ $(realpath -- "$0") != "$installed" ]]; then
        install -m 0755 -- "$0" "$installed"
    fi

    cat > "/etc/systemd/system/$unit.service" <<'SERVICE'
[Unit]
Description=Deploy prssco.ir from GitHub master
After=network-online.target
Wants=network-online.target

[Service]
Type=oneshot
User=pachim
Group=pachim
WorkingDirectory=/home/pachim/prssco.ir
StateDirectory=prssco-github-deploy
StateDirectoryMode=0750
Environment=HOME=/home/pachim
Environment=PATH=/usr/local/bin:/usr/bin:/bin
ExecStart=/usr/local/sbin/prssco-auto-deploy --deploy
TimeoutStartSec=20min
SERVICE

    cat > "/etc/systemd/system/$unit.timer" <<'TIMER'
[Unit]
Description=Check GitHub master for prssco.ir updates

[Timer]
OnActiveSec=1min
OnUnitInactiveSec=1min
AccuracySec=5s

[Install]
WantedBy=timers.target
TIMER

    systemctl daemon-reload
    if ! systemctl start "$unit.service"; then
        journalctl -u "$unit.service" -n 35 --no-pager
        fail 'The initial deployment did not complete. Review the log above before enabling the timer.'
    fi
    systemctl enable --now "$unit.timer"
    systemctl list-timers "$unit.timer" --no-pager
}

case "${1:-}" in
    --deploy) deploy ;;
    --install) install_timer ;;
    *) fail "Usage: sudo bash $0 --install" ;;
esac
