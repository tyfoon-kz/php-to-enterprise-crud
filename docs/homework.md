# Homework 05-02 reference solution

## What to check

```bash
git status --short
php -m | grep -i xdebug || true
find public src scripts notes docs -maxdepth 3 -type f | sort
find public src scripts -name '*.php' -print -exec php -l {} \;
php scripts/find-product-trace.php
git diff --check
```

Xdebug was not available in the current CLI environment, so `notes/xdebug-walkthrough.md` documents the required fallback trace.
