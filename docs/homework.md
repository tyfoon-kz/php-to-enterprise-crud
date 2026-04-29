# Homework 04-02 reference solution

## What to check

```bash
git status --short
find public src scripts notes docs -maxdepth 3 -type f | sort
find public src scripts -name '*.php' -print -exec php -l {} \;
php scripts/storage-smoke-test.php
php scripts/storage-smoke-test.php
cat storage/products.json
git diff --check
```

Both runs must finish successfully and leave `storage/products.json` with the initial JSON list `[]`.
