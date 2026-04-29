<?php
declare(strict_types=1);

namespace App\Domain;

final class Product
{
    public function __construct(private string $name, private string $sku, private Money $price) {}
    public function changePrice(Money $price): void { $this->price = $price; }
    public function price(): Money { return $this->price; }
    public function name(): string { return $this->name; }
    public function sku(): string { return $this->sku; }
}
