# Laravel Deployment Checklist

1. Build artifact from a tagged commit.
2. Install dependencies with `composer install --no-dev --optimize-autoloader`.
3. Provide secrets through environment manager, never Git.
4. Set `APP_DEBUG=false` in production.
5. Run `php artisan migrate --force`.
6. Run `php artisan storage:link`.
7. Run `php artisan config:cache`, `route:cache`, and `view:cache`.
8. Restart php-fpm and queue workers.
9. Check `/up`, logs, queue health, scheduler, and rollback plan.
