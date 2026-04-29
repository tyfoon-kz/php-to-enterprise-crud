<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/products.php';

function jsonResponse(array $payload, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
}

function methodNotAllowed(array $allowedMethods): void
{
    header('Allow: ' . implode(', ', $allowedMethods));
    jsonResponse(['error' => ['message' => 'Method not allowed.', 'allowed_methods' => $allowedMethods]], 405);
}

function readJsonBody(): array
{
    $rawBody = file_get_contents('php://input');

    if ($rawBody === false) {
        throw new RuntimeException('Cannot read request body.');
    }

    if (trim($rawBody) === '') {
        return [];
    }

    $decoded = json_decode($rawBody, true, 512, JSON_THROW_ON_ERROR);

    if (!is_array($decoded)) {
        throw new InvalidArgumentException('JSON body must be an object.');
    }

    return $decoded;
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$path = is_string($path) ? rtrim($path, '/') : '/';
$path = $path === '' ? '/' : $path;
$storagePath = productsStoragePath();

try {
    $products = loadProducts($storagePath);

    if ($path === '/products') {
        if ($method === 'GET') {
            jsonResponse(['data' => array_values($products)]);
            return;
        }

        if ($method === 'POST') {
            $createdProducts = createProduct($products, readJsonBody());
            saveProducts($storagePath, $createdProducts);
            $createdProduct = findProductById($createdProducts, getNextProductId($products));
            jsonResponse(['data' => $createdProduct], 201);
            return;
        }

        methodNotAllowed(['GET', 'POST']);
        return;
    }

    if (preg_match('#^/products/(\d+)$#', $path, $matches) === 1) {
        $id = (int) $matches[1];
        $product = findProductById($products, $id);

        if ($product === null) {
            jsonResponse(['error' => ['message' => 'Product not found.']], 404);
            return;
        }

        if ($method === 'GET') {
            jsonResponse(['data' => $product]);
            return;
        }

        if ($method === 'PUT') {
            $updatedProducts = updateProduct($products, $id, readJsonBody());
            saveProducts($storagePath, $updatedProducts);
            jsonResponse(['data' => findProductById($updatedProducts, $id)]);
            return;
        }

        if ($method === 'DELETE') {
            saveProducts($storagePath, deleteProduct($products, $id));
            jsonResponse(['data' => ['deleted' => true]]);
            return;
        }

        methodNotAllowed(['GET', 'PUT', 'DELETE']);
        return;
    }

    jsonResponse(['error' => ['message' => 'Route not found.']], 404);
} catch (JsonException $exception) {
    jsonResponse(['error' => ['message' => 'Invalid JSON.', 'detail' => $exception->getMessage()]], 400);
} catch (InvalidArgumentException $exception) {
    $decodedErrors = json_decode($exception->getMessage(), true);
    $errors = is_array($decodedErrors) ? $decodedErrors : ['payload' => [$exception->getMessage()]];

    jsonResponse(['error' => ['message' => 'Validation failed.', 'fields' => $errors]], 422);
} catch (Throwable $exception) {
    jsonResponse(['error' => ['message' => 'Internal server error.']], 500);
}
