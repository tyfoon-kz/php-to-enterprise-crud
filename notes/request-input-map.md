# Request input map

Server command:

```bash
php -S localhost:8000 -t public
```

## Manual includes

`include` loads another PHP file and emits a warning if the file cannot be loaded. `require` is for mandatory files: if the file is missing, execution stops. `require_once` is the safe choice for shared function files because it loads the file only once and avoids redeclaring functions.

The endpoint uses:

```php
require_once __DIR__ . '/../src/request-debug.php';
```

`__DIR__` makes the path relative to `public/request-map.php`, not to the directory where `php -S` or `php` was started.

## HTTP input locations

Query string parameters are in `$_GET`. Form fields with `application/x-www-form-urlencoded` or `multipart/form-data` are in `$_POST`. Raw JSON stays in `php://input`; PHP does not automatically decode JSON into `$_POST`. File uploads are represented in `$_FILES`.

## Checked scenarios

Query:

```bash
curl -i 'http://localhost:8000/request-map.php?q=keyboard'
```

Observed: method is `GET`, path is `/request-map.php`, query contains `q=keyboard`, form and files are empty, raw body is empty.

Form body:

```bash
curl -i -X POST http://localhost:8000/request-map.php \
  -H 'Content-Type: application/x-www-form-urlencoded' \
  -d 'name=Keyboard&price=12000'
```

Observed: method is `POST`, form contains `name` and `price`, raw body shows the original URL-encoded body.

JSON body:

```bash
curl -i -X POST http://localhost:8000/request-map.php \
  -H 'Content-Type: application/json' \
  -d '{"name":"Keyboard","price":12000}'
```

Observed: `$_POST` is empty and `raw_body` contains the JSON text. JSON body does not appear in `$_POST` because PHP only fills `$_POST` for supported form content types.

File upload:

```bash
curl -i -X POST http://localhost:8000/request-map.php \
  -F 'photo=@storage/products.json'
```

Observed: files contains `photo` with the uploaded filename, size, and upload error code `0`.
