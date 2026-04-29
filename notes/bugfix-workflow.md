# Bugfix workflow

## Bug report

Title: invalid JSON in `POST /products` must return a JSON `400`, not a PHP fatal response.

Affected endpoint: `public/index.php`, request body parsing.

## Reproduce

Server:

```bash
printf '[]' > storage/products.json
php -S localhost:8000 public/index.php
```

Request:

```bash
curl -i -X POST http://localhost:8000/products \
  -H "Content-Type: application/json" \
  -d '{"name":'
```

## Expected

Status: `400 Bad Request`.

Body:

```json
{
    "error": {
        "message": "Invalid JSON.",
        "detail": "Syntax error"
    }
}
```

## Actual before fix

Before the fix, `json_decode(..., JSON_THROW_ON_ERROR)` was not caught at the HTTP boundary. A malformed JSON body could escape as an unhandled exception and produce a `500` response or a PHP fatal error page depending on runtime settings.

## Cause

The bug lives at the request parsing / HTTP adapter level. Domain validation cannot run because the request body is not valid JSON. `JsonException` must be caught before the generic server error handler.

## Fix

`public/index.php` now:

- reads `php://input` in `readJsonBody()`;
- decodes with `JSON_THROW_ON_ERROR`;
- catches `JsonException`;
- returns `{"error":{"message":"Invalid JSON.","detail":"Syntax error"}}` with status `400`.

This is a minimal fix: CRUD functions in `src/products.php` did not need to change.

## Re-check

Invalid JSON:

```bash
curl -i -X POST http://localhost:8000/products \
  -H "Content-Type: application/json" \
  -d '{"name":'
```

Expected after fix: `400` JSON response.

Neighbor validation scenario:

```bash
curl -i -X POST http://localhost:8000/products \
  -H "Content-Type: application/json" \
  -d '{"name":"","price":12000,"is_active":true}'
```

Expected after fix: `422` JSON response with `error.fields.name`.

Neighbor success scenario:

```bash
curl -i -X POST http://localhost:8000/products \
  -H "Content-Type: application/json" \
  -d '{"name":"Keyboard","price":12000,"is_active":true}'
```

Expected after fix: `201` JSON response with the created product.

Neighbor not found scenario:

```bash
curl -i http://localhost:8000/products/999
```

Expected after fix: `404` JSON response.

Unknown route scenario:

```bash
curl -i http://localhost:8000/unknown
```

Expected after fix: `404` JSON response, not HTML.

## Cleanup

No temporary `var_dump`, debug `echo`, or extra `error_log` calls remain in the working code.
