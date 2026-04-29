# Homework 15-01 Reference: Filament Install and Admin Access

This branch is the minimal reference state after installing Laravel 13 and
Filament 5 panel builder. It intentionally contains only the admin panel setup
for this lesson: no NSI resources, products, or final-project CRUD from later
lessons.

## Required Checks

```bash
composer install
npm install
npm run build
php artisan route:list | grep admin
php artisan test
```

## Composer and npm/Vite

Composer installs PHP dependencies from `composer.lock`, including
`laravel/framework` and `filament/filament`. It also runs Laravel package
discovery so PHP service providers and Artisan commands are available.

npm installs frontend tooling from `package-lock.json`. Vite is the frontend
bundler; `npm run build` compiles the Laravel application assets into
`public/build` for a production-like asset check.

## Admin User

The admin panel is registered in `bootstrap/providers.php` through
`App\Providers\Filament\AdminPanelProvider`. The panel lives at `/admin`.

Access is checked server-side in `App\Models\User::canAccessPanel()`. A user
can access the admin panel only when `is_admin` is true.

Create the deterministic lesson admin account with:

```bash
php artisan migrate --seed
```

Credentials:

```text
Email: admin@example.com
Password: password
```
