<?php

declare(strict_types=1);

$storagePath = dirname(__DIR__) . '/storage/products.json';
$storageDir = dirname($storagePath);

if (!is_dir($storageDir) && !mkdir($storageDir, 0775, true) && !is_dir($storageDir)) {
    throw new RuntimeException('Cannot create storage directory: ' . $storageDir);
}

$products = [
    [
        'id' => 1,
        'name' => 'Keyboard',
        'price' => 12000,
        'is_active' => true,
    ],
    [
        'id' => 2,
        'name' => 'Mouse',
        'price' => 7000,
        'is_active' => false,
    ],
];

$json = json_encode($products, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
$bytesWritten = file_put_contents($storagePath, $json . PHP_EOL, LOCK_EX);

if ($bytesWritten === false) {
    throw new RuntimeException('Cannot write products storage: ' . $storagePath);
}

$contents = file_get_contents($storagePath);

if ($contents === false) {
    throw new RuntimeException('Cannot read products storage: ' . $storagePath);
}

$loadedProducts = json_decode($contents, true, 512, JSON_THROW_ON_ERROR);

if (!is_array($loadedProducts)) {
    throw new RuntimeException('Products JSON must decode to an array.');
}

foreach ($loadedProducts as $product) {
    if (!is_array($product) || !isset($product['name']) || !is_string($product['name'])) {
        throw new RuntimeException('Every product must contain a string name.');
    }

    echo $product['name'] . PHP_EOL;
}
