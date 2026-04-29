# Reference Homework Notes

## Проверка

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan products:collections-demo
```

## Ограничения

Эталонная ветка построена от текущего `main` `1263f00` и содержит только артефакты соответствующей homework и необходимые предыдущие шаги внутри того же учебного сценария.
