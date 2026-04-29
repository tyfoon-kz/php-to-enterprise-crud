<?php
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) { return; }
    $path = __DIR__ . '/../src/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
    if (is_file($path)) { require $path; }
});
use App\Domain\Money; use App\Domain\Product; use App\Domain\ProductDescription; use App\Domain\ProductSku; $product = new Product(new ProductSku('LAMP-001'), 'Desk lamp', new ProductDescription('Adjustable lamp for an office desk'), new Money(12900)); echo $product->sku()->value() . ': ' . $product->description()->value() . PHP_EOL;