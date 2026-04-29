<?php

$products = [
    ['id' => 1, 'name' => 'Keyboard', 'price' => 12000, 'is_active' => true],
    ['id' => 2, 'name' => 'Mouse', 'price' => 7500, 'is_active' => true],
    ['id' => 3, 'name' => 'Broken Monitor', 'price' => 45000, 'is_active' => false],
];

$totalActivePrice = 0;

echo 'Active products:' . PHP_EOL;
foreach ($products as $product) {
    if ($product['is_active'] !== true) {
        continue;
    }

    echo '- ' . $product['name'] . ': ' . $product['price'] . PHP_EOL;
    $totalActivePrice += $product['price'];
}

echo 'Active total: ' . $totalActivePrice . PHP_EOL;

$targetId = 2;
$foundProduct = null;
foreach ($products as $product) {
    if ($product['id'] === $targetId) {
        $foundProduct = $product;
        break;
    }
}

echo $foundProduct === null ? 'Product not found' . PHP_EOL : 'Found product: ' . $foundProduct['name'] . PHP_EOL;

$missingId = 999;
$missingProduct = null;
foreach ($products as $product) {
    if ($product['id'] === $missingId) {
        $missingProduct = $product;
        break;
    }
}

if ($missingProduct === null) {
    echo 'Product not found' . PHP_EOL;
}
