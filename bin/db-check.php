<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Infrastructure\Database\ConnectionFactory;
use App\Infrastructure\Persistence\ProductQueries;
use App\Infrastructure\Persistence\PdoProductRepository;

$pdo = ConnectionFactory::fromEnvironment()->connect();

$one = $pdo->query('SELECT 1 AS ok')->fetch();
$count = $pdo->query('SELECT COUNT(*) AS products_count FROM products')->fetch();

echo 'Database connection: OK=' . $one['ok'] . PHP_EOL;
echo 'Products count: ' . $count['products_count'] . PHP_EOL;

$queries = new ProductQueries();
$repository = new PdoProductRepository($pdo);

echo 'Cable search results: ' . count($queries->searchByName($pdo, 'кабель')) . PHP_EOL;
echo 'Repository active products: ' . count($repository->all()) . PHP_EOL;
