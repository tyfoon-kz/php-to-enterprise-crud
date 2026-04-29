<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Domain\Category;
use App\Domain\Product;
use App\Domain\Unit;

$product = new Product('Desk lamp');
$category = new Category('Lighting');
$unit = new Unit('pcs');
echo $product->name() . ' / ' . $category->name() . ' / ' . $unit->code() . PHP_EOL;
