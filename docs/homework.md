# Verification

This reference branch is intentionally scoped to one homework. It does not include later module code.

```bash
composer install
php artisan route:list
php artisan test
```

## Lesson Scope

Error handling, production debug settings, JSON/web rendering, and expected validation errors.

```bash
APP_DEBUG=false php artisan test --filter=ErrorHandlingTest
```
