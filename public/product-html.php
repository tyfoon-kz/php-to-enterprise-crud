<?php

$product = [
    'name' => 'Keyboard',
    'price' => 12000,
    'currency' => 'KZT',
];

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

header('Content-Type: text/html; charset=utf-8');

echo '<!doctype html>';
echo '<html lang="en"><head><meta charset="utf-8"><title>Product</title></head><body>';
echo '<h1>' . e($product['name']) . '</h1>';
echo '<p>Price: ' . e((string) $product['price']) . ' ' . e($product['currency']) . '</p>';
echo '</body></html>';
