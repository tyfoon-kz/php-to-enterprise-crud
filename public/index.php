<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Ramsey\Uuid\Uuid;

echo 'Product import run id: ' . Uuid::uuid4()->toString() . PHP_EOL;
