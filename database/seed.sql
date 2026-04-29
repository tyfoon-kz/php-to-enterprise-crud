INSERT INTO categories (name) VALUES
    ('Кабели'),
    ('Ноутбуки'),
    ('Складские аксессуары'),
    ('Архив без товаров');

INSERT INTO units (code, name) VALUES
    ('pcs', 'Штука'),
    ('m', 'Метр');

INSERT INTO suppliers (name, contact_email) VALUES
    ('Almaty Cable Supply', 'sales@cable.example'),
    ('Enterprise Hardware KZ', NULL);

INSERT INTO products (sku, name, description, category_id, unit_id, price_cents, quantity, is_active) VALUES
    ('CAB-USB-C-1M', 'USB-C кабель 1м', 'Кабель для зарядки и передачи данных', 1, 2, 450000, 25, TRUE),
    ('CAB-HDMI-2M', 'HDMI кабель 2м', NULL, 1, 2, 690000, 0, TRUE),
    ('NB-THINK-14', 'ThinkPad 14', 'Рабочий ноутбук для офиса', 2, 1, 145000000, 4, TRUE),
    ('BOX-PLASTIC', 'Пластиковый контейнер', NULL, 3, 1, 1200000, 15, TRUE),
    ('TEST-DELETE', 'Тестовый товар для удаления', NULL, 3, 1, 10000, 1, TRUE);

INSERT INTO product_supplier (product_id, supplier_id, supplier_sku) VALUES
    (1, 1, 'ACS-USB-C-1'),
    (2, 1, 'ACS-HDMI-2'),
    (3, 2, 'EHW-THINK-14');
