# Laravel Runtime Model

A production Laravel request starts at nginx. nginx must use the repository `public/` directory as `root`, serve static files directly, and pass PHP requests to php-fpm through `fastcgi_pass`.

Laravel code is not served from the repository root. `public/index.php` is the front controller and bootstraps the application. Composer dependencies stay outside the document root.

php-fpm runs PHP worker processes for web requests. `php artisan` commands run in php-cli, not in nginx. Queue workers and scheduler commands are separate long-running or cron-managed CLI processes.

Production cache commands are safe only after environment is configured:

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Octane is only a future performance topic. It is not required for this homework and does not replace the basic nginx/php-fpm model.
