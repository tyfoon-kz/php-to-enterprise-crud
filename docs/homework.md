# Verification

This reference branch is intentionally scoped to one homework. It does not include later module code.

```bash
composer install
php artisan route:list
php artisan test
```

## Lesson Scope

Authorization policies and gates. Sanctum is documented as optional and is not installed because the homework can be solved with Laravel session auth and policies.

```bash
php artisan test --filter=ProductPolicyTest
```
