# Verification

This reference branch is intentionally scoped to one homework. It does not include later module code.

```bash
composer install
php artisan route:list
php artisan test
```

## Lesson Scope

Database queue job, event, mail, and notification scenario for product changes.

```bash
php artisan queue:table
php artisan migrate
php artisan queue:work --once
```
