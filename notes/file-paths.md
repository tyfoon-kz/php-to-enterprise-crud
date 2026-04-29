# File paths experiment

## Commands

From the repository root:

```bash
php scripts/paths.php
```

Observed output:

```text
__DIR__: /Users/sultan/PhpstormProjects/courses/php-to-enterprise-crud/ref-worktrees/modules-04-05/scripts
getcwd(): /Users/sultan/PhpstormProjects/courses/php-to-enterprise-crud/ref-worktrees/modules-04-05
storage path: /Users/sultan/PhpstormProjects/courses/php-to-enterprise-crud/ref-worktrees/modules-04-05/storage/products.json
products.json exists: no
```

From the `scripts` directory:

```bash
cd scripts
php paths.php
```

Observed output:

```text
__DIR__: /Users/sultan/PhpstormProjects/courses/php-to-enterprise-crud/ref-worktrees/modules-04-05/scripts
getcwd(): /Users/sultan/PhpstormProjects/courses/php-to-enterprise-crud/ref-worktrees/modules-04-05/scripts
storage path: /Users/sultan/PhpstormProjects/courses/php-to-enterprise-crud/ref-worktrees/modules-04-05/storage/products.json
products.json exists: no
```

## Conclusion

`getcwd()` changes because it reports the directory where the command was started. `__DIR__` is the directory of the current PHP file, so it stays stable for `scripts/paths.php`.

The storage path is built from `dirname(__DIR__)`, not from the current working directory. That means `storage/products.json` resolves to the same project file even when the script is launched from another directory.
