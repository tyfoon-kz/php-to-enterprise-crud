# Homework 04-03 reference solution

## What to check

```bash
git status --short
find public src scripts notes docs -maxdepth 3 -type f | sort
find public src scripts -name '*.php' -print -exec php -l {} \;
php scripts/json-products.php
cat storage/products.json
git diff --check
```

To reproduce the documented JSON failure:

```bash
printf '{broken json' > storage/products.json
php -r '$contents = file_get_contents("storage/products.json"); json_decode($contents, true, 512, JSON_THROW_ON_ERROR);'
php scripts/json-products.php
```
