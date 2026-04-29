# Reference Homework Notes

## Проверка

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan route:list
php artisan test
curl -i http://127.0.0.1:8000/demo/products/create
```

## Ограничения

Эталонная ветка построена от текущего `main` `1263f00` и содержит только артефакты соответствующей homework и необходимые предыдущие шаги внутри того же учебного сценария.
