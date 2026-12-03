# Evolvia Academy

Internal professional training platform for Evolvia ABA Services. Angular 21, Tailwind CSS 4, Laravel 12, Sanctum, Filament 4, Spatie permissions and local MySQL-compatible MariaDB.

## Local development

Start XAMPP MySQL. The database is `evolvia_academy` at `127.0.0.1:3306`.

Backend, from `backend/`:

```powershell
composer install
npm ci
npm run build # Compiles the Filament administration theme.
Copy-Item .env.example .env # Only for a new checkout; preserve existing .env.
php artisan key:generate
php artisan migrate --seed
php artisan academy:local-access
php artisan serve --host=localhost --port=8000
```

For video uploads, start the backend from the repository root with `./infrastructure/serve-backend.ps1` instead. It applies the local 500 MB upload settings. Read docs/LEARNING.md for material upload, learner playback/tracking and the distinction between private delivery and DRM.

Frontend, from `frontend/`:

```powershell
npm ci
npm start
```

Open http://localhost:4200 for the portal and http://localhost:8000/admin for administration. Use `localhost` consistently for cookie authentication. The frontend proxies API and Sanctum requests to Laravel. First-party auth uses HttpOnly session cookies and a CSRF cookie; no tokens are stored in browser local storage.

`academy:local-access` creates local review accounts with random passwords. Credentials are in `backend/storage/app/private/local-access.json`, excluded from version control. Re-running preserves the existing file. Never deploy this file. Demo records use `.test` addresses and fictional curriculum awaiting professional validation. Development mail is written to `backend/storage/logs/laravel.log` until SMTP is configured.

## Verification

```powershell
# backend/
php artisan test
php vendor/bin/pint --test
php artisan migrate:status

# frontend/
npm test -- --watch=false
npm run build
```

PHP tests use SQLite in memory, separate from the local application database. See docs/PROGRESS.md for implemented behavior and remaining phases. The full requirements are preserved in docs/MASTER_PROMPT.md. This is an active implementation, not a production-ready release.
