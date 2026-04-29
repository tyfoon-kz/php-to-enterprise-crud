# Homework 04-07 reference solution

## What to check

```bash
git status --short
find public src scripts notes docs -maxdepth 3 -type f | sort
find public src scripts -name '*.php' -print -exec php -l {} \;
php -S localhost:8000 -t public
git diff --check
```

In another terminal, run the four `curl` commands from `notes/request-input-map.md`.
