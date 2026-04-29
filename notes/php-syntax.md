# PHP syntax error notes

## Missing semicolon

Command:

```bash
php -l scripts/broken-missing-semicolon.php
```

Error:

```text
PHP Parse error: syntax error, unexpected token "echo", expecting "," or ";" in scripts/broken-missing-semicolon.php on line 4
```

Cause and fix: I forgot `;` after an `echo` statement. PHP could not know where the statement ended, so I added the semicolon.

## Unclosed string

Command:

```bash
php -l scripts/broken-unclosed-string.php
```

Error:

```text
PHP Parse error: syntax error, unexpected end of file, expecting variable or "${" or "{$" in scripts/broken-unclosed-string.php on line 5
```

Cause and fix: I opened a double-quoted string and did not close it. I added the closing quote before the semicolon.

Final check:

```bash
php -l scripts/about-me.php
php scripts/about-me.php
```
