# Homework 05-04 reference solution

## What to check

```bash
git status --short
find public src scripts notes docs postman -maxdepth 3 -type f | sort
find public src scripts -name '*.php' -print -exec php -l {} \;
php -r 'json_decode(file_get_contents("postman/product-api-beginner.postman_collection.json"), true, 512, JSON_THROW_ON_ERROR); json_decode(file_get_contents("postman/local-php.postman_environment.json"), true, 512, JSON_THROW_ON_ERROR); echo "postman json ok\n";'
printf '[]' > storage/products.json
php -S localhost:8000 public/index.php
git diff --check
```

Import `postman/product-api-beginner.postman_collection.json` and `postman/local-php.postman_environment.json`. Use the `Local PHP` environment.
