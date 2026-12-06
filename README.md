# PRSS — Multilingual Corporate Website

A commercial Laravel website for Pishro Rahe Sanat Sahel (PRSS), a construction materials and concrete company.

[Live website](https://prssco.ir/) · [Developer portfolio](https://ali-salehi.me/)

## Project Overview

The Persian and English site presents the company's concrete services, completed projects and technical content. An authenticated administration area supports content publishing and the review of customer enquiries and recruitment applications.

## My Responsibilities

I developed and maintained the corporate website as a Web Developer at PRSS from 2022 to 2025. I also independently developed most of the company's internal Management Information System (MIS) during that role. Alongside the corporate website, this checkout includes admin modules for sales, daily operations, tenders and machinery.

## Key Features

- Persian and English public pages with right-to-left (RTL) and left-to-right (LTR) layouts. The language switch links to the equivalent page and carries over search and pagination parameters.
- Corporate homepage with selected projects, articles and products, alongside company, contact and concrete services pages.
- Project catalogue with category filters, pinned projects and image galleries. A separate product catalogue has category pages and technical product details.
- Searchable articles and technical content with individual article pages.
- Localised customer order-request and recruitment forms, with submissions stored for administrative review.
- Staff and superuser access to administration, with Laravel Gates for granular permissions. The content tools cover projects, products, categories and articles, including previews and a recycle bin.

## Screenshots

Suggested captures for the portfolio. Use approved public pages and leave the order-request form empty.

| Capture | Suggested filename |
| --- | --- |
| Persian homepage at `/`, showing the RTL navigation | `docs/screenshots/home-fa-rtl.png` |
| English homepage at `/en`, showing the LTR navigation | `docs/screenshots/home-en-ltr.png` |
| English project catalogue at `/en/projects`, with a category selected | `docs/screenshots/projects-en-filter.png` |
| English project detail at `/en/projects/{project}`, with photos approved for public use | `docs/screenshots/project-gallery-en.png` |
| English concrete services page at `/en/concrete` | `docs/screenshots/concrete-services-en.png` |
| English article listing at `/en/blogs` with public search results | `docs/screenshots/articles-en-search.png` |
| Empty English order-request form at `/en/client_orders/create` | `docs/screenshots/order-request-en.png` |

## Technology Stack

| Area | Technologies |
| --- | --- |
| Application | PHP 8.2 for the locked dependencies, Laravel 10, Blade and Eloquent |
| Database | MySQL by default, with Laravel schema migrations |
| Public frontend | Vite 6, Tailwind CSS 3, daisyUI and Alpine.js |
| Administration | Blade, Bootstrap-based assets and CKEditor 4 |
| Integrations | LibreTranslate or Google Cloud Translation for public content, Kavenegar for order notifications, Laravel Excel for spreadsheet import and export |
| Testing | PHPUnit 10 and Laravel's HTTP testing utilities |

## Architecture

- [Public routes](routes/web/public.php) define both language versions. [Web route registration](routes/web/userEnd.php) mounts the English routes under `/en`, with middleware setting the request locale.
- [Controllers](app/Http/Controllers) use [Eloquent models](app/Models) to load content and process submissions. Public pages share a [Blade layout](resources/views/layouts/app.blade.php) and navigation partials.
- [Admin routes](routes/web/adminEnd.php) are mounted under `/admin`. An authentication and staff-access middleware group covers admin routes, and controllers use Gates for individual permissions.
- [Translation support](app/Support/PublicContentTranslations.php) batches translation requests, caches results, and preserves markup when translating text in rich content.

## Local Development

Use PHP 8.2 with Composer 2 and a local MySQL database. The manifest declares PHP 8.1 or later. The locked packages raise the minimum to PHP 8.2. The PHP installation needs PDO MySQL and Composer's platform extensions, including cURL, DOM, GD, mbstring, XML and ZIP. Use Node.js 22+ with npm for the Vite build.

1. In the repository root, create a local `.env`. Create an empty local MySQL database and replace the example database name, user and password with your own local credentials. The app checks the database during bootstrap, so have it ready before running Composer's Artisan hooks.

   ```dotenv
   APP_NAME=PRSS
   APP_ENV=local
   APP_KEY=
   APP_DEBUG=true
   APP_URL=http://127.0.0.1:8000

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=prss_local
   DB_USERNAME=prss_local
   DB_PASSWORD=
   ```

2. Install dependencies, generate the local key and apply the migrations to the new local database.

   ```sh
   composer install
   composer check-platform-reqs
   php artisan key:generate
   php artisan migrate
   npm install
   ```

3. Run `php artisan serve` and `npm run dev` in separate terminals. Open `http://127.0.0.1:8000/` or `http://127.0.0.1:8000/en`. Use `npm run build` to compile the assets for serving without a Vite dev server.

The default seeder adds no sample content or admin account. Use approved demo records for a populated catalogue and a locally provisioned staff or superuser account for admin access. The frontend lockfile is ignored, so `npm install` resolves dependencies from `package.json`.

## Multilingual Support

Persian is the default at `/`, and English is under `/en`. The [Persian](lang/fa) and [English](lang/en) language files supply interface text. A configured provider can translate eligible database content, including project, article and catalogue text on English pages. English pages show the original text when a translation is unavailable.

- **LibreTranslate.** Enable a Persian-to-English language pair on your LibreTranslate instance. Set `LIBRETRANSLATE_URL=http://127.0.0.1:5000` in `.env` using the base URL. Laravel appends `/translate`. If both services share a private Docker network, use the LibreTranslate container hostname. `LIBRETRANSLATE_TIMEOUT` defaults to 25 seconds per batch.
- **Google Cloud Translation.** Leave `LIBRETRANSLATE_URL` unset and supply `GOOGLE_TRANSLATE_API_KEY` through the local environment. A configured LibreTranslate URL takes precedence.

After changing provider settings, run `php artisan config:clear` locally. In an environment using cached configuration, rebuild it with `php artisan config:cache`.

```sh
php artisan translation:check
php artisan translation:check --project=1
php artisan translation:warm-projects
```

The first command sends a sample Persian greeting. For the second, replace `1` with the ID of a published project to check and cache its title and description. The warm-up command preloads published project titles with a longer LibreTranslate timeout and reuses cached translations. Successful translations are cached per provider for 30 days. Use a persistent cache driver if running warm-up separately from web requests.

## Testing

Use a dedicated local test database or set up `.env.testing` before running the suite. Some authentication and profile tests use Laravel's `RefreshDatabase` trait, so the test database must be disposable. The public feature tests expect the application schema. Use MySQL for the full suite. An initial SQLite migration stops when the daily-reports migration tries to drop a foreign key.

```sh
php artisan test
php artisan test --filter PublicLanguageTest
php artisan test --filter ProjectTranslationsTest
```

The public tests cover language switching, text direction, preservation of search state, localised order validation and the admin sign-in boundary. Translation tests mock provider HTTP responses and exercise caching, rich-text handling and fallback behaviour.

## Security and Privacy

Use synthetic order and recruitment records in demos. Keep environment files, credentials, database exports, application logs and submitted records out of version control. Mock outbound SMS before testing successful order submissions. Translation providers receive eligible public content. Send only material cleared for the selected provider. Review asset permissions and preserve applicable third-party notices when redistributing the project.

## Project Status

This project dates from my 2022–2025 employment at PRSS. The current checkout also includes later repository changes.

## Author

**Ali Salehi**, Web Developer

[Portfolio](https://ali-salehi.me/) · [GitHub](https://github.com/Ali-Salehi2002) · [LinkedIn](https://www.linkedin.com/in/ali-salehi-web/) · [Email](mailto:ali.salehi.web@gmail.com)
