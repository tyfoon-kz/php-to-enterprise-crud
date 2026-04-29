# Verification

```bash
php -l public/index.php
php -S localhost:8000 public/index.php
curl -i "http://localhost:8000/products?limit=5&page=2"
git diff --check
```
