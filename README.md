# Laravel CRM Starter

A compact Laravel 5.8 CRM starter kit for small service businesses: manage clients, employee records, uploaded documents with expiry reminders, performance reviews and reference checks. It ships with role-based access control (admin, staff, carer, user), a Bootstrap 4 admin theme and neutral example data so you can evaluate it immediately.

> **Status:** maintained as a legacy starter. It runs on Laravel 5.8 and PHP 7.x, both of which are end-of-life upstream. The application is verified working on PHP 7.4.33 and SQLite/MySQL-compatible schema; see [Limitations](#limitations) before using it in production.

---

## Features

- **Authentication** – registration, login, logout, password reset, optional email activation, optional two-step verification, optional social login (Google, Facebook, Twitter, GitHub, YouTube, Twitch, Instagram, 37signals/Basecamp).
- **Roles and permissions** – `admin`, `staff`, `carer`, `user`, `unverified` roles backed by `jeremykenedy/laravel-roles`, with a roles/permissions GUI.
- **Employee management** – CRUD for employees with profile fields (contact details, next of kin, emergency contact, start/termination dates), CSV bulk import, avatar upload, soft deletes and status toggling.
- **Client management** – client records, client categories, CSV bulk import, document uploads per category with issue/expiry dates and status toggling.
- **Documents and reminders (Sentinel)** – attach documents to employees or clients, configure per-category reminder frequency, and send expiry reminder emails through token-protected cron endpoints.
- **Performance reviews and reference checks** – employees can complete their own reviews; admins and staff can view and manage all of them.
- **Admin area** – user management, themes, activity log, login blocker, route list, PHP info and log viewer (admin only).
- **Dashboard** – counts of clients, employees and reminders with quick links.
- **Lean public assets** – pruned compiled theme assets required at runtime (Bootstrap, jQuery, Font Awesome, Material Design Icons, themify, Chartist, C3/D3, Morris.js, Raphael, Dropzone, chosen, jquery-confirm, etc.).

## Tech stack

| Layer | Technology |
|---|---|
| Framework | Laravel 5.8 (PHP) |
| Database | SQLite (default) or MySQL/MariaDB |
| Auth & ACL | Laravel auth, `jeremykenedy/laravel-roles`, `laravel2step`, `laravel-blocker`, `laravel-logger` |
| Front end | Blade templates, Bootstrap 4, jQuery, AdminBite theme assets, Laravel Mix 4 (optional) |
| Tests | PHPUnit 7.5 |
| PHP version | PHP 7.1.3 – 7.4.x (verified on 7.4.33) |

## Requirements

- **PHP 7.1.3 – 7.4.x** (verified with PHP 7.4.33 CLI). Laravel 5.8 does not support PHP 8.
- Required PHP extensions: `openssl`, `pdo`, `pdo_sqlite` and/or `pdo_mysql`, `mbstring`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo`, `gd`, `curl`, `intl`, `dom`.
- **Composer 2.x** (verified with Composer 2.2.34).
- A database: SQLite 3 (default, zero configuration) or MySQL/MariaDB 5.7+ / 10.x.
- **Node.js** is optional. Compiled CSS/JS are included in `public/`; the npm toolchain is only needed if you want to rebuild `resources/assets` with Laravel Mix 4 (which expects a legacy Node release; see [Front-end assets](#front-end-assets)).

## Project structure

```
app/                      Application code (controllers, models, middleware, notifications)
config/                   Laravel and package configuration (incl. cron.php, laravel-logger.php)
database/
  migrations/             Core auth tables + CRM tables (clients, documents, reminders...)
  seeds/                  Roles, permissions, themes, demo users, example CRM data
public/                   Web root (index.php, prebuilt theme assets, sample CSVs)
resources/views/          Blade templates (CRM pages, admin, auth, profiles)
routes/                   web.php plus clients, users, files, sentinel, performance, reference
server.php                Router script used by `php artisan serve`
storage/                  Logs, framework caches and private uploads (created on install)
tests/                    Feature and unit tests (PHPUnit)
.env.example              Environment template (placeholders only)
```

## Installation

### Quick start (SQLite)

```bash
composer install
cp .env.example .env            # Windows: copy .env.example .env
php artisan key:generate
touch database/database.sqlite  # Windows PowerShell: New-Item database/database.sqlite -ItemType File
php artisan migrate --seed
php artisan serve
```

Open <http://127.0.0.1:8000>. `php artisan serve` serves the app from `public/` and uses `server.php`, so all assets and download routes work out of the box.

The `.env.example` defaults to SQLite with `MAIL_DRIVER=log`, so no external services are needed. Any seeded demo passwords that were not supplied through environment variables are printed once by `php artisan db:seed`.

### Using MySQL / MariaDB

1. Create an empty database (for example `laravel_crm_starter`).
2. In `.env` set `DB_CONNECTION=mysql` and fill `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`.
3. Run `php artisan migrate --seed`.

### Demo accounts

`DatabaseSeeder` creates three neutral demo accounts (skipped automatically when `APP_ENV=production`, unless `SEED_DEMO_USERS=true`):

| Role | Email | Password |
|---|---|---|
| Admin | `alex@example.com` | value of `DEMO_ADMIN_PASSWORD`, or a random password printed once during seeding |
| Staff | `jordan@example.com` | value of `DEMO_STAFF_PASSWORD`, or random / printed once |
| Carer | `sam@example.com` | value of `DEMO_CARER_PASSWORD`, or random / printed once |

No default password is hard-coded. To choose your own before seeding, set the `DEMO_*_PASSWORD` variables in `.env` (keep them at least 8 characters) and run `php artisan migrate:fresh --seed`. To create a real administrator later, log in as the seeded admin and use **Employees → Create**, or edit the seeder before production use.

Demo data also includes five document categories and one example client (Jamie Rivera). A randomly generated application key is created by `php artisan key:generate`; never commit `.env`.

## Environment variables

All values below are placeholders. See `.env.example` for the complete annotated list (including optional Roles, Blocker, Logger, 2-step and social-login settings read from `config/*.php`).

| Variable | Example | Purpose |
|---|---|---|
| `APP_NAME` | `Laravel CRM Starter` | Brand name shown in titles/emails |
| `APP_ENV` | `local` | `local`, `staging` or `production` |
| `APP_KEY` | *(generated)* | Encryption key – set with `php artisan key:generate` |
| `APP_DEBUG` | `false` | Keep `false` in production |
| `APP_URL` | `http://localhost` | Base URL used in links |
| `DB_CONNECTION` | `sqlite` | `sqlite` or `mysql` |
| `DB_DATABASE` | *(empty)* | SQLite file path (empty = `database/database.sqlite`) or MySQL database name |
| `DB_HOST` / `DB_PORT` | `127.0.0.1` / `3306` | MySQL host and port |
| `DB_USERNAME` / `DB_PASSWORD` | `root` / *(empty)* | MySQL credentials |
| `MAIL_DRIVER` | `log` | `log` locally, `smtp` for delivery |
| `MAIL_HOST` / `MAIL_PORT` | `smtp.example.com` / `587` | SMTP server |
| `MAIL_USERNAME` / `MAIL_PASSWORD` | *(empty)* | SMTP credentials |
| `MAIL_FROM_ADDRESS` | `hello@example.com` | Sender address |
| `ACTIVATION` | `true` | Require email activation for self-registration |
| `CRON_TOKEN` | *(empty)* | Shared secret for `/sentinel/*` cron endpoints; empty disables them |
| `DEMO_ADMIN_PASSWORD` | *(empty)* | Optional password for the seeded admin account |
| `DEMO_STAFF_PASSWORD` | *(empty)* | Optional password for the seeded staff account |
| `DEMO_CARER_PASSWORD` | *(empty)* | Optional password for the seeded carer account |
| `SEED_DEMO_USERS` | `false` | Allow demo users when `APP_ENV=production` |
| `USER_RESTORE_ENCRYPTION_KEY` | *(empty)* | Optional key for account-restore tokens (falls back to `APP_KEY`) |
| `ENABLE_RECAPTCHA` | `false` | Enable Google reCAPTCHA on registration |
| `RE_CAP_SITE` / `RE_CAP_SECRET` | *(empty)* | reCAPTCHA credentials |
| `GOOGLEMAPS_API_STATUS` / `GOOGLEMAPS_API_KEY` | `false` / *(empty)* | Optional Google Maps lookup |
| `PUSHER_APP_*` | *(empty)* | Optional broadcasting credentials |
| `GOOGLE_*`, `FB_*`, `TW_*`, `GITHUB_*`, `YOUTUBE_*`, `TWITCH_*`, `INSTAGRAM_*`, `37SIGNALS_*` | *(empty)* | Optional social login credentials and redirect URLs |
| `LARAVEL_2STEP_ENABLED` | `false` | Optional two-step login verification |
| `LARAVEL_BLOCKER_ROLES_ENABLED` | `true` | Keep the blocker admin-only |
| `LARAVEL_LOGGER_ROLES_ENABLED` | `true` | Keep the activity log admin-only |

## Roles and access

| Area | Admin | Staff | Carer | User |
|---|---|---|---|---|
| Dashboard `/home`, own profile | yes | yes | yes | yes |
| Clients list, create/edit, documents | yes | yes | list is empty; can create | list is empty; can create |
| Performance reviews / reference checks | manage all | manage all | own records only | own records only |
| Sentinel reminders (view) | yes | yes | yes | yes |
| Sentinel settings, deletes, client sentinel deletes | yes | no | no | no |
| Employees (`/users`), employee categories/documents | yes | yes | no | no |
| Create/edit/delete employees, assign roles | yes | yes (cannot grant `admin` or modify admins) | no | no |
| Roles, permissions, blocker, activity log, routes, logs, PHP info | yes | no | no | no |

Destructive actions use `DELETE`/`POST` forms with CSRF tokens instead of plain links.

## Scheduled jobs (document reminders)

The `/sentinel` cron endpoints are stateless and require `CRON_TOKEN`, passed as `?token=...` or the `X-Cron-Token` header. When `CRON_TOKEN` is empty every cron endpoint returns 403.

| Endpoint | Purpose |
|---|---|
| `GET /sentinel/add-cron-data/{frequency}` | Queue reminders for `daily`, `weekly`, `monthly` or `oneoff` |
| `GET /sentinel/send-mail` | Send employee document reminders that are due |
| `GET /sentinel/client-files` | Snapshot client documents expiring within 30 days |
| `GET /sentinel/client-reminder` | Send client document reminders |

Example crontab (replace the host and token):

```cron
0 1 * * *  curl -fsS "https://crm.example.com/sentinel/add-cron-data/daily?token=CHANGE_ME" >/dev/null
0 2 * * *  curl -fsS "https://crm.example.com/sentinel/add-cron-data/weekly?token=CHANGE_ME" >/dev/null
0 3 * * *  curl -fsS "https://crm.example.com/sentinel/send-mail?token=CHANGE_ME" >/dev/null
30 3 * * * curl -fsS "https://crm.example.com/sentinel/client-files?token=CHANGE_ME" >/dev/null
0 4 * * *  curl -fsS "https://crm.example.com/sentinel/client-reminder?token=CHANGE_ME" >/dev/null
```

Reminder emails use the configured mail driver; an SMTP provider is required for real delivery.

## Front-end assets

Compiled assets are committed under `public/` (only the files actually referenced at runtime are kept, which keeps the repository small). `npm install && npm run dev` rebuilds `resources/assets` via Laravel Mix 4, which targets legacy Node/Webpack; modern Node versions are not supported by that toolchain. Rebuilding is not required to run the application.

## Testing

```bash
vendor/bin/phpunit
```

The test suite uses an in-memory SQLite database (`phpunit.xml`), runs all migrations and seeders, and covers public pages, authentication, role/permission boundaries, cron token checks, registration and upload validation. In this environment (PHP 7.4.33) the 16 tests / 90 assertions pass.

Useful checks:

```bash
composer validate --no-check-publish
find . -path ./vendor -prune -o -name "*.php" -print0 | xargs -0 -n1 php -l
```

## Security notes

Fixed during the rebrand/cleanup of this starter:

- All CRM routes are behind `auth`, `activated` and `checkblocked` middleware; admin/staff-only actions use role or permission middleware.
- Destructive CRM routes (`delete` client/category/review/reference) and bulk actions now require `DELETE`/`POST` with CSRF instead of `GET`.
- `/sentinel` cron endpoints require a shared `CRON_TOKEN` (empty token disables them).
- Employee CSV bulk import is admin-only; client CSV import is limited to admin/staff; uploads accept only PDF/DOC/DOCX/JPG/PNG/CSV/TXT up to 10 MB, are stored under `storage/app/uploads` with random names and are served through an authorised `files/download/{id}` route (owner, admin or staff only). The attacker-controlled table name used by the legacy upload endpoint is gone.
- Profile update/avatar routes verify that the authenticated user is acting on their own account; admins and staff can no longer be edited or demoted by other roles, and non-admins cannot assign the `admin` role.
- Stored/reflected XSS sinks (`{!! trans(...) !!}` with user names/emails) are escaped; unescaped `$content` remains only in the internal exception-email template.
- Login blocker and activity log are admin-only by default; the default blocked-domain seed no longer blocks `@example.com`.
- Hard-coded legacy secrets were removed (`USER_RESTORE_ENCRYPTION_KEY` has no default and falls back to a key derived from `APP_KEY`; `.env.travis`, database dumps, logs, real CSVs and `.well-known` files are not part of the repository).
- Passwords require at least 8 characters; new registrations get the `unverified` role when activation is enabled and `user` otherwise.
- Vendor SQLite incompatibilities (`CONCAT`) and missing User-Agent handling were fixed; `APP_DEBUG` defaults to `false`.

Recommended before production use:

- Serve only over HTTPS, set `APP_ENV=production`, `APP_DEBUG=false`, rotate `APP_KEY`/`CRON_TOKEN`/demo passwords, and remove the demo users.
- Configure a real mail transport; queue workers are not required by default (`QUEUE_DRIVER=sync`).
- Keep `storage/` and `.env` outside version control and back up the database and uploaded files.

## Deployment

This is a standard PHP/Laravel application. **Vercel (including Hobby) is not a suitable target**: there is no supported PHP runtime for Laravel 5.8, no persistent local storage for uploads/SQLite/logs, and the cron endpoints expect a long-running server or external scheduler. Deploy on ordinary PHP hosting instead:

- **Development / demo:** `php artisan serve` (uses `server.php`).
- **Apache (shared hosting or VPS):** set the document root to `public/`. If the hosting panel only lets you use the project root, the included root `.htaccess` forwards requests into `public/`.
- **Nginx:** `root /path/to/app/public;` with `try_files $uri $uri/ /index.php?$query_string;` and PHP-FPM 7.x.
- **Docker (optional):** any `php:7.4-apache`/`php:7.4-fpm` image with the required extensions, `public/` as web root, and persistent volumes for `storage/` and the database.
- Point the database at MySQL/MariaDB for multi-user production use, and schedule the cron commands from the host or an external scheduler.

GitHub hosting of the source repository itself is fine; only the running application needs PHP hosting.

## Limitations

- **End-of-life stack:** Laravel 5.8, PHP 7.x and several dependencies (for example `laravelcollective/html`, `swiftmailer`, `fzaninotto/faker`) are no longer maintained. Upgrading to Laravel 10/11 and PHP 8.2+ is a separate migration project.
- **Legacy domain schema:** the CRM tables still use the original column names (including `NDISNumber`, which is displayed as a generic client reference number). Some columns are plain text instead of typed dates/enums for cross-database compatibility.
- **No formal ownership model for client records:** any authenticated, activated user can create a client record; listing/editing/deleting clients is limited to admin/staff (others see an empty list).
- **AdminBite theme assets:** only runtime files were kept. The theme's original license is not included in this repository; if you redistribute or use it commercially, verify the theme's license or replace the theme assets. Some admin screens (default theme customiser, chat/message demo blocks) are static template leftovers.
- **Social login, reCAPTCHA, Google Maps, Pusher and two-step verification** are wired but not end-to-end tested here; each needs its own credentials and provider setup. Social accounts created via the legacy controller are auto-activated.
- **Activity log user-agent parsing:** the bundled `laravel-logger` view expects a browser-like User-Agent; requests without one are normalised to a default Chrome UA so the log does not fail.
- **Uploads and avatars** require a writable `storage/` directory and are not backed up automatically.
- **Front-end rebuild:** Laravel Mix 4 will not run on current Node versions without legacy tooling.

## License and attribution

This project is distributed under the **MIT License** – see [`LICENSE`](LICENSE).

It is a derivative of the open-source starter **[jeremykenedy/laravel-auth](https://github.com/jeremykenedy/laravel-auth)** (Laravel 5.8 authentication, roles and permissions scaffolding), Copyright (c) 2017–2019 Jeremy Kenedy, also under the MIT License. The original copyright and permission notice is preserved verbatim in `LICENSE`. Packages such as `jeremykenedy/laravel-roles`, `laravel2step`, `laravel-blocker`, `laravel-logger` and `laravel-phpinfo` remain under their respective MIT licenses and retain their namespaces.

The original CRM layer added on top of that starter was refactored, rebranded and sanitised for this repository. Third-party front-end libraries and icon fonts bundled in `public/` (Bootstrap, jQuery, Font Awesome, Material Design Iconic Font, Themify Icons, Simple Line Icons, Weather Icons, Flag Icons, Chartist, C3, D3, Morris.js, Raphael, Perfect Scrollbar, Sparkline, Dropzone, chosen, jquery-confirm, and the AdminBite theme assets) are subject to their own licenses.

All names, email addresses, phone numbers, addresses, domains and accounts in seeders, tests, docs and sample files are fictional examples (`example.com`, `+1 555 0100`, `123 Example Street, Sample City`).
