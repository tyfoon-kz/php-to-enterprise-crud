<?php

declare(strict_types=1);

function productsStoragePath(): string
{
    return dirname(__DIR__) . '/storage/products.json';
}

function ensureProductsStorageExists(string $path): void
{
    $directory = dirname($path);

    if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
        throw new RuntimeException('Cannot create storage directory: ' . $directory);
    }

    if (is_file($path)) {
        return;
    }

    $bytesWritten = file_put_contents($path, '[]', LOCK_EX);

    if ($bytesWritten === false) {
        throw new RuntimeException('Cannot create products storage: ' . $path);
    }
}

function loadProducts(string $path): array
{
    ensureProductsStorageExists($path);

    $contents = file_get_contents($path);

    if ($contents === false) {
        throw new RuntimeException('Cannot read products storage: ' . $path);
    }

    $products = json_decode($contents, true, 512, JSON_THROW_ON_ERROR);

    if (!is_array($products)) {
        throw new RuntimeException('Products storage must contain a JSON array.');
    }

    return $products;
}

function saveProducts(string $path, array $products): void
{
    $json = json_encode(array_values($products), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    $bytesWritten = file_put_contents($path, $json . PHP_EOL, LOCK_EX);

    if ($bytesWritten === false) {
        throw new RuntimeException('Cannot write products storage: ' . $path);
    }
}

function getNextProductId(array $products): int
{
    $maxId = 0;

    foreach ($products as $product) {
        if (is_array($product) && isset($product['id']) && is_int($product['id'])) {
            $maxId = max($maxId, $product['id']);
        }
    }

    return $maxId + 1;
}

function findProductById(array $products, int $id): ?array
{
    foreach ($products as $product) {
        if (is_array($product) && ($product['id'] ?? null) === $id) {
            return $product;
        }
    }

    return null;
}

function validateProductPayload(array $payload): array
{
    $errors = [];

    $name = $payload['name'] ?? null;
    if (!is_string($name) || trim($name) === '') {
        $errors['name'][] = 'Name is required and must be a non-empty string.';
    }

    $price = $payload['price'] ?? null;
    if (!is_int($price) && !is_float($price)) {
        $errors['price'][] = 'Price is required and must be a number.';
    } elseif ($price <= 0) {
        $errors['price'][] = 'Price must be greater than zero.';
    }

    $isActive = $payload['is_active'] ?? null;
    if (!is_bool($isActive)) {
        $errors['is_active'][] = 'is_active is required and must be boolean.';
    }

    if ($errors !== []) {
        throw new InvalidArgumentException(json_encode($errors, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR));
    }

    return [
        'name' => trim($name),
        'price' => $price,
        'is_active' => $isActive,
    ];
}

function createProduct(array $products, array $payload): array
{
    $validated = validateProductPayload($payload);
    $validated['id'] = getNextProductId($products);

    $products[] = [
        'id' => $validated['id'],
        'name' => $validated['name'],
        'price' => $validated['price'],
        'is_active' => $validated['is_active'],
    ];

    return $products;
}

function updateProduct(array $products, int $id, array $payload): array
{
    $validated = validateProductPayload($payload);

    foreach ($products as $index => $product) {
        if (is_array($product) && ($product['id'] ?? null) === $id) {
            $products[$index] = [
                'id' => $id,
                'name' => $validated['name'],
                'price' => $validated['price'],
                'is_active' => $validated['is_active'],
            ];

            return array_values($products);
        }
    }

    return $products;
}

function deleteProduct(array $products, int $id): array
{
    $filtered = [];

    foreach ($products as $product) {
        if (is_array($product) && ($product['id'] ?? null) !== $id) {
            $filtered[] = $product;
        }
    }

    return $filtered;
}
