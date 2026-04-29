<?php

declare(strict_types=1);

$storagePath = dirname(__DIR__) . '/storage/products.json';

echo '__DIR__: ' . __DIR__ . PHP_EOL;
echo 'getcwd(): ' . getcwd() . PHP_EOL;
echo 'storage path: ' . $storagePath . PHP_EOL;
echo 'products.json exists: ' . (is_file($storagePath) ? 'yes' : 'no') . PHP_EOL;
