# Homework 15-01 Reference: Filament Install and Admin Access

Scope: minimal Filament 5 install, panel provider, admin user seed, and server-side panel access. No NSI resources from later lessons are included.

## Commands

```bash
composer require filament/filament:"^5.0"
php artisan filament:install --panels
php artisan migrate --seed --class=AdminUserSeeder
php artisan route:list | grep admin
php artisan test
```

`is_admin` is a beginner simplification. It is still checked server-side in `User::canAccessPanel()`.
