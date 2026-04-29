<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/products.php';

$products = [
    ['id' => 1, 'name' => 'Keyboard', 'price' => 12000, 'is_active' => true],
    ['id' => 2, 'name' => 'Mouse', 'price' => 7000, 'is_active' => true],
];

$id = 2;
$iteration = 0;

foreach ($products as $product) {
    $iteration++;
    echo 'iteration=' . $iteration . PHP_EOL;
    echo 'id=' . $id . PHP_EOL;
    echo 'product=' . json_encode($product, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR) . PHP_EOL;

    if (($product['id'] ?? null) === $id) {
        echo 'matched=true' . PHP_EOL;
        break;
    }

    echo 'matched=false' . PHP_EOL;
}

echo 'return=' . json_encode(findProductById($products, $id), JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR) . PHP_EOL;
