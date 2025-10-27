
    @foreach($permissionsToShow as $permission)
        @if($user->hasAnyPermissionInTree($permission))
            @if(!empty($permission->url))
            <div class="col-4 col-sm-3 dashboard-item">
                <a href="{{ route($permission->url) }}" class="dashboard-link">
                    <div class="app-icon-circle position-relative" style="background-color: {{ $permission->color ?? '#007bff' }};">
                        <i data-feather="{{ $permission->icon ?? 'grid' }}"></i>

                        @if($permission->name === 'tender-comments.create' && $uncommentedTendersCount > 0)
                        {{ dd('hi') }}
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                {{ $uncommentedTendersCount }}
                            </span>
                        @endif
                    </div>

                    <div class="app-icon-label">
                        {{ $permission->label ?? $permission->name }}
                    </div>
                </a>
            </div>

            @endif
        @endif
    @endforeach


