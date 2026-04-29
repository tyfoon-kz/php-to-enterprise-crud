# JSON error notes

## Normal run

```bash
php scripts/json-products.php
```

Output:

```text
Keyboard
Mouse
```

After the normal run, `storage/products.json` contains a readable JSON array with two products.

## Broken JSON experiment

Command used to corrupt the file manually:

```bash
printf '{broken json' > storage/products.json
php -r '$contents = file_get_contents("storage/products.json"); json_decode($contents, true, 512, JSON_THROW_ON_ERROR);'
```

Actual error text:

```text
PHP Fatal error:  Uncaught JsonException: Syntax error
```

The exact stack trace includes the `json_decode` call that tried to parse `storage/products.json`.

## Why stopping is better than an empty array

A broken JSON file means the stored data is unknown, not empty. Continuing with `[]` would hide data corruption and could overwrite the real product list on the next save. The safer behavior is to stop, show a clear `JsonException`, and fix or restore the storage file.
