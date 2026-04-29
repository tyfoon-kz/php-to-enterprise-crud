# Product NSI

Laravel 13 app with Product NSI config report.

## Как запустить локально

```bash
php -v
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

## Проверка

```bash
php artisan route:list
php artisan test
curl -i http://127.0.0.1:8000/health
```

Laravel расположен в корне репозитория. `vendor/`, локальный `.env` и база данных не коммитятся.
