# Verification

This reference branch is intentionally scoped to one homework. It does not include later module code.

```bash
composer install
php artisan route:list
php artisan test
```

## Lesson Scope

Safe cache keys, invalidation, and a named API rate limiter.

```bash
php artisan route:list
curl http://localhost:8000/catalog/cache-summary
```
