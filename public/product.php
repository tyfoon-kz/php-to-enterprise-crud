<?php

$product = [
    'name' => 'Keyboard',
    'price' => 12000,
    'currency' => 'KZT',
];

header('Content-Type: application/json; charset=utf-8');

echo json_encode($product, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . PHP_EOL;
