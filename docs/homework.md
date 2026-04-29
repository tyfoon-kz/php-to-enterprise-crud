# Homework 15-01 Reference: Filament Install and Admin Access

Scope: minimal Filament 5 install, panel provider, admin user seed, and server-side panel access. No NSI resources from later lessons are included.

## Commands

```bash
node -v
npm -v
composer require filament/filament:"^5.0"
npm install
npm run build
php artisan filament:install --panels
php artisan migrate --seed --class=AdminUserSeeder
php artisan route:list | grep admin
php artisan test
```

Composer installs PHP packages and registers the Laravel/Filament server-side code. npm installs frontend packages, and `npm run build` compiles the Vite assets that the panel expects in a production-like build.

`is_admin` is a beginner simplification. It is still checked server-side in `User::canAccessPanel()`.
