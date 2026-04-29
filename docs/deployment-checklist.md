# Laravel Deployment Checklist

1. Build artifact from a tagged commit.
2. Install dependencies with `composer install --no-dev --optimize-autoloader`.
3. Install frontend dependencies with `npm install`.
4. Build Vite assets with `npm run build`.
5. Provide secrets through environment manager, never Git.
6. Set `APP_DEBUG=false` in production.
7. Run `php artisan migrate --force`.
8. Run `php artisan storage:link`.
9. Run `php artisan config:cache`, `route:cache`, and `view:cache`.
10. Restart php-fpm and queue workers.
11. Check `/up`, logs, queue health, scheduler, and rollback plan.
