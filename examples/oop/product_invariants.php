<?php
declare(strict_types=1);

require __DIR__ . '/../../src/Domain/Product.php';
use App\Domain\Product;

$checks = [
    'valid product' => fn() => new Product('Desk lamp', 'LAMP-001', 12900),
    'empty name' => fn() => new Product('', 'LAMP-001', 12900),
    'empty sku' => fn() => new Product('Desk lamp', ' ', 12900),
    'negative price' => fn() => new Product('Desk lamp', 'LAMP-001', -1),
    'invalid discount' => function () { $p = new Product('Desk lamp', 'LAMP-001', 12900); $p->discount(95); return $p; },
    'valid discount' => function () { $p = new Product('Desk lamp', 'LAMP-001', 12900); $p->discount(10); return $p->price(); },
];

foreach ($checks as $name => $check) {
    try { $result = $check(); echo $name . ': ok ' . (is_int($result) ? $result : '') . PHP_EOL; }
    catch (Throwable $e) { echo $name . ': ' . $e->getMessage() . PHP_EOL; }
}
