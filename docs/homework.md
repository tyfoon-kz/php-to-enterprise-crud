# Verification

```bash
php -l scripts/product-list.php
php scripts/product-list.php
find scripts src examples -name '*.php' -print -exec php -l {} \;
git diff --check
```
