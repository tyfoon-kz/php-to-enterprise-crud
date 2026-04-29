# Product API responses

Server command:

```bash
php -S localhost:8000 public/index.php
```

## GET /products

```bash
curl -i http://localhost:8000/products
```

Expected successful response:

```text
HTTP/1.1 200 OK
Content-Type: application/json; charset=utf-8

{
    "data": []
}
```

## POST /products

```bash
curl -i -X POST http://localhost:8000/products \
  -H "Content-Type: application/json" \
  -d '{"name":"Keyboard","price":12000,"is_active":true}'
```

Expected successful response:

```text
HTTP/1.1 201 Created
Content-Type: application/json; charset=utf-8

{
    "data": {
        "id": 1,
        "name": "Keyboard",
        "price": 12000,
        "is_active": true
    }
}
```

## GET /products/1

```bash
curl -i http://localhost:8000/products/1
```

Expected successful response: `200 OK` with the created product under `data`.

## PUT /products/1

```bash
curl -i -X PUT http://localhost:8000/products/1 \
  -H "Content-Type: application/json" \
  -d '{"name":"Mechanical Keyboard","price":20000,"is_active":true}'
```

Expected successful response: `200 OK` with the updated product under `data`.

## DELETE /products/1

```bash
curl -i -X DELETE http://localhost:8000/products/1
```

Expected successful response:

```json
{
    "data": {
        "deleted": true
    }
}
```
