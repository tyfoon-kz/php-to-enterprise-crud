# Verification

This reference branch is intentionally scoped to one homework. It does not include later module code.

```bash
composer install
php artisan route:list
php artisan test
```

## Lesson Scope

Database sessions, CSRF form protection, and beginner auth notes. This branch keeps the app minimal and does not include policies, cache, queues, storage, or Filament.

Manual smoke:

```bash
php artisan migrate
curl -c /tmp/nsi.cookie -b /tmp/nsi.cookie -X POST http://localhost:8000/session/name -d 'name=Ada'
curl -b /tmp/nsi.cookie http://localhost:8000/session/current
```
