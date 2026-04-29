# Homework 04-04 reference solution

## What to check

```bash
git status --short
find public src scripts notes docs -maxdepth 3 -type f | sort
find public src scripts -name '*.php' -print -exec php -l {} \;
php scripts/crud-smoke-test.php
cat storage/products.json
git diff --check
```

`src/products.php` keeps storage functions separate from array CRUD functions. `findProductById` returns `null` for a missing product, and `deleteProduct` returns a reindexed list.
