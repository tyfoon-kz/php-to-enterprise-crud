# Product NSI Laravel Reference

Reference solution for modules 14-15 of the PHP to Enterprise CRUD course.

The Laravel 13 application lives in the repository root. It includes database sessions, database cache, database queues, Product NSI migrations, API endpoints, Filament 5 admin panel, policies, seed data, upload diagnostics, and feature tests.

## Quick Start

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan storage:link
php artisan route:list
php artisan test
```

Admin panel:

- URL: `/admin`
- Admin user: `admin@example.com` / `password`
- Regular user: `operator@example.com` / `password`

The `is_admin` flag is a beginner-friendly simplification for this course stage. Access is still checked on the server through `User::canAccessPanel()` and policies, not through hidden UI controls.

## Useful Checks

```bash
php artisan route:list | grep admin
php artisan queue:work --once
curl -i http://localhost:8000/session/current
curl -i http://localhost:8000/catalog/cache-summary
```

For production-like deployment, keep `APP_DEBUG=false`, run `php artisan config:cache`, `php artisan route:cache`, `php artisan view:cache`, `php artisan migrate --force`, `php artisan storage:link`, and supervise `php artisan queue:work`.
