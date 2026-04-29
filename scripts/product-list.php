<?php

$products = ['Keyboard', 'Mouse', 'Monitor'];

echo 'First product: ' . $products[0] . PHP_EOL;

$products[] = 'USB Cable';
$products[1] = 'Wireless Mouse';
unset($products[2]);
$products = array_values($products);

echo 'Final product list:' . PHP_EOL;
foreach ($products as $index => $product) {
    echo $index . ': ' . $product . PHP_EOL;
}

echo 'Product count: ' . count($products) . PHP_EOL;
