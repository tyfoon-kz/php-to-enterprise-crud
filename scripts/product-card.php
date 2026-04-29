<?php

const CURRENCY = 'KZT';

$productName = 'Mechanical Keyboard';
$productPrice = 12000;
$stockQuantity = 5;
$isActive = true;

echo "Product: {$productName}" . PHP_EOL;
echo "Price: {$productPrice} " . CURRENCY . PHP_EOL;
echo "Stock: {$stockQuantity}" . PHP_EOL;
echo 'Active: ' . ($isActive ? 'yes' : 'no') . PHP_EOL;

$stockQuantity = $stockQuantity - 1;

echo "Stock after purchase: {$stockQuantity}" . PHP_EOL;
