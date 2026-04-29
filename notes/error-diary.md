# Error diary

## 1. Syntax error

Reproduction command:

```bash
php -l /tmp/broken-products.php
```

Temporary broken file content:

```php
<?php

echo 'missing semicolon'
```

Actual output:

```text
PHP Parse error:  syntax error, unexpected end of file, expecting "," or ";" in /tmp/broken-products.php on line 3
Errors parsing /tmp/broken-products.php
```

Type: PHP parse error.

File and line: `/tmp/broken-products.php:3`.

Minimal fix: add the missing semicolon after the `echo` statement.

## 2. Missing array key

Reproduction command:

```bash
php -r '$product = ["id" => 1, "name" => "Keyboard"]; echo $product["price"];'
```

Actual output:

```text
PHP Warning:  Undefined array key "price" in Command line code on line 1
```

Type: PHP warning.

File and line: `Command line code:1`.

Minimal fix: validate the payload shape before reading keys, or use an explicit default only when the domain allows it. In this repository `validateProductPayload()` rejects missing `price` before a product is saved.

## 3. Product id does not exist

Server command:

```bash
printf '[]' > storage/products.json
php -S localhost:8000 public/index.php
```

Reproduction command:

```bash
curl -i http://localhost:8000/products/999
```

Actual HTTP response:

```text
HTTP/1.1 404 Not Found
Content-Type: application/json; charset=utf-8

{
    "error": {
        "message": "Product not found."
    }
}
```

Type: HTTP client error, not a PHP syntax/runtime error.

Minimal fix: no code fix is needed for this scenario. The API should keep returning `404` with a JSON body when the id is absent.
