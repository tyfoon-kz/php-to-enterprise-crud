# Homework 04-05 reference solution

## What to check

```bash
git status --short
find public src scripts notes docs -maxdepth 3 -type f | sort
find public src scripts -name '*.php' -print -exec php -l {} \;
printf '[]' > storage/products.json
php -S localhost:8000 public/index.php
```

In another terminal:

```bash
curl -i http://localhost:8000/products
curl -i -X POST http://localhost:8000/products -H "Content-Type: application/json" -d '{"name":"Keyboard","price":12000,"is_active":true}'
curl -i http://localhost:8000/products/1
curl -i -X PUT http://localhost:8000/products/1 -H "Content-Type: application/json" -d '{"name":"Mechanical Keyboard","price":20000,"is_active":true}'
curl -i -X DELETE http://localhost:8000/products/1
git diff --check
```
