# Homework 04-01 reference solution

## What to check

```bash
git status --short
find public src scripts notes docs -maxdepth 3 -type f | sort
find public src scripts -name '*.php' -print -exec php -l {} \;
php scripts/paths.php
(cd scripts && php paths.php)
git diff --check
```

The solution demonstrates why `__DIR__` is stable and why `getcwd()` depends on the command start directory.
