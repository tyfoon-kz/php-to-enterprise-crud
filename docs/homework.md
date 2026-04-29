# Homework 05-03 reference solution

## What to check

```bash
git status --short
find public src scripts notes docs -maxdepth 3 -type f | sort
find public src scripts -name '*.php' -print -exec php -l {} \;
printf '[]' > storage/products.json
php -S localhost:8000 public/index.php
git diff --check
```

Run the commands from `notes/curl-product-api.md` in another terminal.
