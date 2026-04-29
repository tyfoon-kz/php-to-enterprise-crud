# Reference Solution: homework-10-04-sql-injection-whitelist

This branch contains the reference implementation for `homework-10-04-sql-injection-whitelist` from modules 09-11.

The solution is PostgreSQL-only: SQL files use `database/schema.sql`, `database/seed.sql`, `database/queries.sql`, `price_cents`, `psql`, PDO and `pdo_pgsql`. There is no MySQL variant.

## Database Checks

```bash
docker run --name product-crud-db \
  -e POSTGRES_DB=product_crud \
  -e POSTGRES_USER=app \
  -e POSTGRES_PASSWORD=secret \
  -p 5432:5432 \
  -d postgres:16-alpine

docker exec -i product-crud-db psql -U app -d product_crud < database/schema.sql
docker exec -i product-crud-db psql -U app -d product_crud < database/seed.sql
docker exec -i product-crud-db psql -U app -d product_crud < database/queries.sql
docker exec -i product-crud-db psql -U app -d product_crud -c '\dt'
docker exec -i product-crud-db psql -U app -d product_crud -c 'SELECT COUNT(*) AS products_count FROM products;'
```

## PHP Checks

```bash
composer install
find src bin tests -name '*.php' -print -exec php -l {} \\;
export DB_DSN='pgsql:host=127.0.0.1;port=5432;dbname=product_crud'
export DB_USER=app
export DB_PASSWORD=secret
php bin/db-check.php
vendor/bin/phpunit
composer quality
```

Integration tests use a separate database:

```bash
createdb product_crud_test
psql -d product_crud_test < database/schema.sql
export TEST_DB_DSN='pgsql:host=127.0.0.1;port=5432;dbname=product_crud_test'
export TEST_DB_USER=app
export TEST_DB_PASSWORD=secret
composer test:integration
```
