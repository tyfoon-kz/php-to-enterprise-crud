# Reference Homework Notes

## Проверка

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan route:list
curl -i http://127.0.0.1:8000/health
curl -i http://127.0.0.1:8000/debug/request
```

## Ограничения

Эталонная ветка построена от текущего `main` `1263f00` и содержит только артефакты соответствующей homework и необходимые предыдущие шаги внутри того же учебного сценария.
