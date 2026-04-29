<?php

declare(strict_types=1);

$storagePath = dirname(__DIR__) . '/storage/products.json';
$storageDir = dirname($storagePath);

if (!is_dir($storageDir) && !mkdir($storageDir, 0775, true) && !is_dir($storageDir)) {
    throw new RuntimeException('Cannot create storage directory: ' . $storageDir);
}

if (!is_file($storagePath)) {
    $bytesWritten = file_put_contents($storagePath, '[]', LOCK_EX);

    if ($bytesWritten === false) {
        throw new RuntimeException('Cannot create products storage: ' . $storagePath);
    }
}

$bytesWritten = file_put_contents($storagePath, '[]', LOCK_EX);

if ($bytesWritten === false) {
    throw new RuntimeException('Cannot write products storage: ' . $storagePath);
}

$contents = file_get_contents($storagePath);

if ($contents === false) {
    throw new RuntimeException('Cannot read products storage: ' . $storagePath);
}

echo 'storage path: ' . $storagePath . PHP_EOL;
echo 'content length: ' . strlen($contents) . PHP_EOL;
echo 'content: ' . $contents . PHP_EOL;
