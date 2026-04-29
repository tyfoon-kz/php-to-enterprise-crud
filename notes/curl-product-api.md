# Curl Product API scenarios

Start clean:

```bash
printf '[]' > storage/products.json
php -S localhost:8000 public/index.php
```

## 1. List products

```bash
curl -i http://localhost:8000/products
```

Expected status: `200`. The response contains `data` with the current product list.

## 2. Create a product

```bash
curl -i -X POST http://localhost:8000/products \
  -H "Content-Type: application/json" \
  -d '{"name":"Keyboard","price":12000,"is_active":true}'
```

Expected status: `201`. JSON body is required because the API reads `php://input` and decodes it.

## 3. Get the created product

```bash
curl -i http://localhost:8000/products/1
```

Expected status: `200`. The product is returned under `data`.

## 4. Update the product

```bash
curl -i -X PUT http://localhost:8000/products/1 \
  -H "Content-Type: application/json" \
  -d '{"name":"Mechanical Keyboard","price":20000,"is_active":true}'
```

Expected status: `200`. The saved product keeps id `1` and receives the new fields.

## 5. Delete the product

```bash
curl -i -X DELETE http://localhost:8000/products/1
```

Expected status: `200`. The response is `{"data":{"deleted":true}}`.

## 6. Get deleted product

```bash
curl -i http://localhost:8000/products/1
```

Expected status: `404`. A deleted product must not be returned as `null` with `200`.

## 7. Empty name

```bash
curl -i -X POST http://localhost:8000/products \
  -H "Content-Type: application/json" \
  -d '{"name":"","price":12000,"is_active":true}'
```

Expected status: `422`. The error body contains `error.message` and `error.fields.name`.

## 8. Negative price

```bash
curl -i -X POST http://localhost:8000/products \
  -H "Content-Type: application/json" \
  -d '{"name":"Keyboard","price":-1,"is_active":true}'
```

Expected status: `422`. The error body contains `error.fields.price`.

## 9. Invalid JSON

```bash
curl -i -X POST http://localhost:8000/products \
  -H "Content-Type: application/json" \
  -d '{"name":'
```

Expected status: `400`. Broken JSON is a bad request, not a server crash.

## 10. Unknown route

```bash
curl -i http://localhost:8000/not-products
```

Expected status: `404`. The response is JSON with `error.message`.

## 11. Unsupported method

```bash
curl -i -X POST http://localhost:8000/products \
  -H "Content-Type: application/json" \
  -d '{"name":"Mouse","price":7000,"is_active":true}'

curl -i -X PATCH http://localhost:8000/products/1 \
  -H "Content-Type: application/json" \
  -d '{"name":"Keyboard","price":12000,"is_active":true}'
```

Expected status for the second command: `405`. The item exists, but `PATCH` is not in the allowed method list for `/products/{id}`.
