# Verification

This reference branch is intentionally scoped to one homework. It does not include later module code.

```bash
composer install
php artisan route:list
php artisan test
```

## Lesson Scope

Storage upload and logging diagnostics. File validation is mandatory; paths are created through the public disk, not string concatenation.

```bash
php artisan storage:link
php artisan route:list
```
