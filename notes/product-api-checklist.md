# Product API checklist

Start from a clean file and run the server:

```bash
printf '[]' > storage/products.json
php -S localhost:8000 public/index.php
```

All error responses use this shape:

```json
{
    "error": {
        "message": "..."
    }
}
```

## Scenarios

| # | Scenario | Command | Expected status | Expected JSON form |
| --- | --- | --- | --- | --- |
| 1 | List products | `curl -i http://localhost:8000/products` | `200` | `{"data":[]}` |
| 2 | Create product | `curl -i -X POST http://localhost:8000/products -H "Content-Type: application/json" -d '{"name":"Keyboard","price":12000,"is_active":true}'` | `201` | `{"data":{"id":1,"name":"Keyboard","price":12000,"is_active":true}}` |
| 3 | Get created product | `curl -i http://localhost:8000/products/1` | `200` | `{"data":{"id":1,...}}` |
| 4 | Update product | `curl -i -X PUT http://localhost:8000/products/1 -H "Content-Type: application/json" -d '{"name":"Mechanical Keyboard","price":20000,"is_active":true}'` | `200` | `{"data":{"id":1,"name":"Mechanical Keyboard",...}}` |
| 5 | Delete product | `curl -i -X DELETE http://localhost:8000/products/1` | `200` | `{"data":{"deleted":true}}` |
| 6 | Empty name | `curl -i -X POST http://localhost:8000/products -H "Content-Type: application/json" -d '{"name":"","price":12000,"is_active":true}'` | `422` | `{"error":{"message":"Validation failed.","fields":{"name":[...]}}}` |
| 7 | Missing name | `curl -i -X POST http://localhost:8000/products -H "Content-Type: application/json" -d '{"price":12000,"is_active":true}'` | `422` | `{"error":{"message":"Validation failed.","fields":{"name":[...]}}}` |
| 8 | Negative price | `curl -i -X POST http://localhost:8000/products -H "Content-Type: application/json" -d '{"name":"Keyboard","price":-1,"is_active":true}'` | `422` | `{"error":{"message":"Validation failed.","fields":{"price":[...]}}}` |
| 9 | Wrong `is_active` type | `curl -i -X POST http://localhost:8000/products -H "Content-Type: application/json" -d '{"name":"Keyboard","price":12000,"is_active":"yes"}'` | `422` | `{"error":{"message":"Validation failed.","fields":{"is_active":[...]}}}` |
| 10 | Invalid JSON | `curl -i -X POST http://localhost:8000/products -H "Content-Type: application/json" -d '{"name":'` | `400` | `{"error":{"message":"Invalid JSON.","detail":"Syntax error"}}` |
| 11 | Missing product id | `curl -i http://localhost:8000/products/999` | `404` | `{"error":{"message":"Product not found."}}` |
| 12 | Unknown route | `curl -i http://localhost:8000/unknown` | `404` | `{"error":{"message":"Route not found."}}` |
| 13 | Unsupported collection method | `curl -i -X PUT http://localhost:8000/products -H "Content-Type: application/json" -d '{"name":"Keyboard","price":12000,"is_active":true}'` | `405` | `{"error":{"message":"Method not allowed.","allowed_methods":["GET","POST"]}}` |
| 14 | Unsupported item method after scenario 2 | `curl -i -X POST http://localhost:8000/products/1 -H "Content-Type: application/json" -d '{"name":"Keyboard","price":12000,"is_active":true}'` | `405` | `{"error":{"message":"Method not allowed.","allowed_methods":["GET","PUT","DELETE"]}}` |

## Manual run result

The scenarios were run against the local PHP server. Successful CRUD scenarios returned `200` or `201`, validation problems returned `422`, broken JSON returned `400`, missing records and unknown routes returned `404`, and unsupported methods returned JSON instead of HTML.
