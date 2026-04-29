# PSR standards and style

    Branch: `homework-08-04-psr-standards`

    ## What is included

    This branch contains a reference solution for the matching course homework. The solution is intentionally small and framework-free unless Composer is the subject of the lesson.

    ## Local checks

    ```bash
    composer dump-autoload
find src public -name "*.php" -print0 | xargs -0 -n1 php -l
php public/index.php
    ```

    ## Review notes

    Manual review: not required beyond normal mentor review.
