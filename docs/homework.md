# Homework 04-06 reference solution

## What to check

```bash
git status --short
find public src scripts notes docs -maxdepth 3 -type f | sort
find public src scripts -name '*.php' -print -exec php -l {} \;
printf '[]' > storage/products.json
php -S localhost:8000 public/index.php
git diff --check
```

Use `notes/product-api-checklist.md` as the manual regression checklist for success and error scenarios.
