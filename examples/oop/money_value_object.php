<?php
declare(strict_types=1);

require __DIR__ . '/../../src/Domain/Money.php';
require __DIR__ . '/../../src/Domain/Product.php';
use App\Domain\Money;
use App\Domain\Product;

$base = new Money(1000, 'KZT');
$delivery = new Money(500, 'KZT');
$total = $base->add($delivery);
echo $total->amount() . ' ' . $total->currency() . PHP_EOL;
$product = new Product('Desk lamp', 'LAMP-001', $total);
echo $product->price()->amount() . PHP_EOL;
try { $base->add(new Money(10, 'USD')); } catch (Throwable $e) { echo $e->getMessage() . PHP_EOL; }
