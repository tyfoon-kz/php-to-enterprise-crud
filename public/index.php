<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Domain\Category;
use App\Domain\Product;
use App\Domain\Unit;

echo (new Product('Desk lamp'))->displayName() . PHP_EOL;
echo (new Category('Lighting'))->displayName() . PHP_EOL;
echo (new Unit('pcs'))->code() . PHP_EOL;
