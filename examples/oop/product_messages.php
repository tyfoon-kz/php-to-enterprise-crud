<?php
declare(strict_types=1);

final class Product
{
    private string $name;
    private string $sku;
    private int $price;

    public function __construct(string $name, string $sku, int $price)
    {
        $this->name = $name;
        $this->sku = $sku;
        $this->price = $price;
    }

    public function rename(string $name): void
    {
        $this->name = $name;
    }

    public function changePrice(int $price): void
    {
        $this->price = $price;
    }

    public function name(): string { return $this->name; }
    public function sku(): string { return $this->sku; }
    public function price(): int { return $this->price; }
}

$product = new Product('Desk lamp', 'LAMP-001', 12900);

// Message: product, tell me your current name.
echo $product->name() . PHP_EOL;
// Message: product, rename yourself using your own rules.
$product->rename('Adjustable desk lamp');
// Message: product, change your internal price.
$product->changePrice(14900);
// Messages: product, report your state without exposing properties.
echo $product->sku() . ' ' . $product->name() . ' ' . $product->price() . PHP_EOL;
