<?php
declare(strict_types=1);

namespace App\Domain;

use InvalidArgumentException;

final class Product
{
    private string $name;
    private string $sku;
    private int $price;

    public function __construct(string $name, string $sku, int $price)
    {
        $this->rename($name);
        $this->changeSku($sku);
        $this->changePrice($price);
    }

    public function rename(string $name): void
    {
        $name = trim($name);
        if ($name === '') { throw new InvalidArgumentException('Product name must not be empty.'); }
        $this->name = $name;
    }

    private function changeSku(string $sku): void
    {
        $sku = trim($sku);
        if ($sku === '') { throw new InvalidArgumentException('Product SKU must not be empty.'); }
        $this->sku = $sku;
    }

    public function changePrice(int $price): void
    {
        if ($price < 0) { throw new InvalidArgumentException('Product price must not be negative.'); }
        $this->price = $price;
    }

    public function discount(int $percent): void
    {
        if ($percent < 1 || $percent > 90) { throw new InvalidArgumentException('Discount percent must be between 1 and 90.'); }
        $this->price = (int) round($this->price * (100 - $percent) / 100);
    }

    public function name(): string { return $this->name; }
    public function sku(): string { return $this->sku; }
    public function price(): int { return $this->price; }
}
