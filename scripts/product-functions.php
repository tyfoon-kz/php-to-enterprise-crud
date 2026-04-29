<?php

function normalizeProductName(string $name): string
{
    return trim($name);
}

function isValidProductPrice(int $price): bool
{
    return $price > 0;
}

function findProductById(array $products, int $id): ?array
{
    foreach ($products as $product) {
        if ($product['id'] === $id) {
            return $product;
        }
    }

    return null;
}

function getActiveProducts(array $products): array
{
    $activeProducts = [];

    foreach ($products as $product) {
        if ($product['is_active'] === true) {
            $activeProducts[] = $product;
        }
    }

    return $activeProducts;
}

function calculateTotalPrice(array $products): int
{
    $total = 0;

    foreach ($products as $product) {
        $total += $product['price'];
    }

    return $total;
}

$products = [
    ['id' => 1, 'name' => normalizeProductName(' Keyboard '), 'price' => 12000, 'is_active' => true],
    ['id' => 2, 'name' => normalizeProductName('Mouse'), 'price' => 7500, 'is_active' => true],
    ['id' => 3, 'name' => normalizeProductName('Archived Monitor'), 'price' => 45000, 'is_active' => false],
];

$foundProduct = findProductById($products, 2);
$activeProducts = getActiveProducts($products);

echo 'Found product: ' . ($foundProduct['name'] ?? 'not found') . PHP_EOL;
echo 'Active products:' . PHP_EOL;
foreach ($activeProducts as $product) {
    if (isValidProductPrice($product['price'])) {
        echo '- ' . $product['name'] . PHP_EOL;
    }
}
echo 'Active total: ' . calculateTotalPrice($activeProducts) . PHP_EOL;
