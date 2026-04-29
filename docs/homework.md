# Verification

```bash
php -l scripts/products-array.php
php scripts/products-array.php
find scripts src examples -name '*.php' -print -exec php -l {} \;
git diff --check
```
