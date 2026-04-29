<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/products.php';

$path = productsStoragePath();
$products = [];

saveProducts($path, $products);
var_dump(['step' => 'initial', 'products' => loadProducts($path)]);

$products = createProduct($products, [
    'name' => 'Keyboard',
    'price' => 12000,
    'is_active' => true,
]);
saveProducts($path, $products);
var_dump(['step' => 'created', 'products' => loadProducts($path)]);

$found = findProductById($products, 1);
var_dump(['step' => 'found', 'product' => $found]);

$products = updateProduct($products, 1, [
    'name' => 'Mechanical Keyboard',
    'price' => 20000,
    'is_active' => true,
]);
saveProducts($path, $products);
var_dump(['step' => 'updated', 'products' => loadProducts($path)]);

$products = deleteProduct($products, 1);
saveProducts($path, $products);
var_dump(['step' => 'deleted', 'products' => loadProducts($path)]);
var_dump(['step' => 'missing', 'product' => findProductById($products, 1)]);
