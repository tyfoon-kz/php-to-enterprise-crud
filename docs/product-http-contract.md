# Product HTTP contract

| Operation | Method | Path | Success | Possible errors | Idempotent | Explanation |
| --- | --- | --- | --- | --- | --- | --- |
| List products | `GET` | `/products` | `200 OK` | `400 Bad Request` for invalid filters | Yes | Reading the same collection does not change server state. |
| Get product | `GET` | `/products/{id}` | `200 OK` | `404 Not Found` | Yes | Repeating the read returns the same resource state unless someone else changes it. |
| Create product | `POST` | `/products` | `201 Created` | `400 Bad Request`, `422 Unprocessable Entity` | No | Repeating the request can create multiple products. |
| Replace product | `PUT` | `/products/{id}` | `200 OK` | `404 Not Found`, `422 Unprocessable Entity` | Yes | Repeating the same full representation leaves the resource in the same final state. |
| Update product fields | `PATCH` | `/products/{id}` | `200 OK` | `404 Not Found`, `422 Unprocessable Entity` | Usually no | A merge patch can be idempotent, but operations such as incrementing stock are not. The contract treats partial update as non-idempotent unless the patch format is constrained. |
| Delete product | `DELETE` | `/products/{id}` | `204 No Content` | `404 Not Found`, `409 Conflict` | Yes | After the first successful delete, the final state is still that the product is absent. |

Client validation errors use `4xx`; they are not returned as `200 OK`. `GET` endpoints never create, update or delete products.
