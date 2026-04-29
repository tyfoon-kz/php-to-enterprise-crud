# Database Check

The reference solution is PostgreSQL-only.

Expected table list after applying `database/schema.sql`:

```text
categories
product_supplier
products
stock_movements
suppliers
units
```

Expected product count after applying `database/seed.sql`:

```text
products_count
--------------
5
```

The money column is `products.price_cents INTEGER NOT NULL CHECK (price_cents >= 0)`.
The stock column is `products.quantity INTEGER NOT NULL DEFAULT 0 CHECK (quantity >= 0)`.
