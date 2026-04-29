# Reference Homework Notes

## Проверка

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan route:list --path=api/products
php artisan test
```

## Ограничения

Эталонная ветка построена от текущего `main` `1263f00` и содержит только артефакты соответствующей homework и необходимые предыдущие шаги внутри того же учебного сценария.
