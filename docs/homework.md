# Homework 05-01 reference solution

## What to check

```bash
git status --short
find public src scripts notes docs -maxdepth 3 -type f | sort
find public src scripts -name '*.php' -print -exec php -l {} \;
printf '[]' > storage/products.json
php -S localhost:8000 public/index.php
curl -i http://localhost:8000/products/999
git diff --check
```

`notes/error-diary.md` records three different diagnostic signals: parse error, PHP warning, and HTTP `404`.
