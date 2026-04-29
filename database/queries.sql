-- Basic checks.
SELECT COUNT(*) AS products_count FROM products;

SELECT id, sku, name, price_cents, quantity
FROM products
ORDER BY id ASC;

-- SELECT / WHERE / ORDER / LIMIT.
SELECT id, sku, name, price_cents, quantity
FROM products
WHERE is_active = TRUE
ORDER BY id ASC;

SELECT id, sku, name, price_cents
FROM products
WHERE price_cents > 1000000
ORDER BY price_cents DESC;

SELECT id, sku, name, quantity
FROM products
WHERE quantity = 0
ORDER BY name ASC;

SELECT id, sku, name
FROM products
ORDER BY name ASC
LIMIT 10;

SELECT id, sku, name
FROM products
WHERE name ILIKE '%кабель%'
ORDER BY name ASC;

-- Safe INSERT / UPDATE / DELETE practice.
SELECT id, name FROM categories WHERE name = 'Складские аксессуары';

UPDATE products
SET price_cents = ROUND(price_cents * 1.05)::INTEGER,
    updated_at = CURRENT_TIMESTAMP
WHERE category_id = (SELECT id FROM categories WHERE name = 'Складские аксессуары');

SELECT id, sku, is_active FROM products WHERE sku = 'BOX-PLASTIC';

UPDATE products
SET is_active = FALSE,
    updated_at = CURRENT_TIMESTAMP
WHERE sku = 'BOX-PLASTIC';

SELECT id, sku FROM products WHERE sku = 'TEST-DELETE';

DELETE FROM products
WHERE sku = 'TEST-DELETE';

INSERT INTO products (sku, name, description, category_id, unit_id, price_cents, quantity, is_active)
SELECT 'TEST-DELETE', 'Тестовый товар для удаления', NULL, c.id, u.id, 10000, 1, TRUE
FROM categories AS c
CROSS JOIN units AS u
WHERE c.name = 'Складские аксессуары'
  AND u.code = 'pcs';

-- JOIN queries.
SELECT p.id AS product_id, p.sku, p.name AS product_name, c.name AS category_name
FROM products AS p
JOIN categories AS c ON c.id = p.category_id
ORDER BY p.id ASC;

SELECT p.id AS product_id, p.sku, p.name AS product_name, c.name AS category_name, u.code AS unit_code
FROM products AS p
JOIN categories AS c ON c.id = p.category_id
JOIN units AS u ON u.id = p.unit_id
ORDER BY p.id ASC;

SELECT p.sku, p.name AS product_name, s.name AS supplier_name, ps.supplier_sku
FROM products AS p
JOIN product_supplier AS ps ON ps.product_id = p.id
JOIN suppliers AS s ON s.id = ps.supplier_id
WHERE p.sku = 'CAB-USB-C-1M'
ORDER BY s.name ASC;

SELECT c.id AS category_id, c.name AS category_name, COUNT(p.id) AS products_count
FROM categories AS c
LEFT JOIN products AS p ON p.category_id = c.id
GROUP BY c.id, c.name
ORDER BY c.name ASC;

SELECT p.id AS product_id, p.sku, p.name AS product_name
FROM products AS p
LEFT JOIN product_supplier AS ps ON ps.product_id = p.id
WHERE ps.product_id IS NULL
ORDER BY p.id ASC;

-- Aggregate report queries.
SELECT COUNT(*) AS active_products_count
FROM products
WHERE is_active = TRUE;

SELECT COALESCE(SUM(price_cents * quantity), 0) AS stock_value_cents
FROM products
WHERE is_active = TRUE;

SELECT c.id AS category_id, c.name AS category_name, COUNT(p.id) AS products_count
FROM categories AS c
LEFT JOIN products AS p ON p.category_id = c.id
GROUP BY c.id, c.name
ORDER BY c.name ASC;

SELECT c.id AS category_id, c.name AS category_name, COALESCE(ROUND(AVG(p.price_cents)), 0)::INTEGER AS average_price_cents
FROM categories AS c
LEFT JOIN products AS p ON p.category_id = c.id
GROUP BY c.id, c.name
ORDER BY c.name ASC;

SELECT c.id AS category_id, c.name AS category_name, COUNT(p.id) AS products_count
FROM categories AS c
LEFT JOIN products AS p ON p.category_id = c.id
GROUP BY c.id, c.name
HAVING COUNT(p.id) > 3
ORDER BY c.name ASC;

-- Successful receive transaction.
BEGIN;
UPDATE products
SET quantity = quantity + 5,
    updated_at = CURRENT_TIMESTAMP
WHERE sku = 'CAB-USB-C-1M';

INSERT INTO stock_movements (product_id, quantity_delta, reason)
SELECT id, 5, 'Reference receive transaction'
FROM products
WHERE sku = 'CAB-USB-C-1M';
COMMIT;

-- Successful write-off transaction: UPDATE 0 would mean the caller must ROLLBACK.
BEGIN;
UPDATE products
SET quantity = quantity - 2,
    updated_at = CURRENT_TIMESTAMP
WHERE sku = 'CAB-USB-C-1M'
  AND quantity >= 2;

INSERT INTO stock_movements (product_id, quantity_delta, reason)
SELECT id, -2, 'Reference write-off transaction'
FROM products
WHERE sku = 'CAB-USB-C-1M';
COMMIT;

-- Manual rollback scenario for a reviewer.
BEGIN;
UPDATE products
SET quantity = quantity - 999999,
    updated_at = CURRENT_TIMESTAMP
WHERE sku = 'CAB-HDMI-2M'
  AND quantity >= 999999;
ROLLBACK;
