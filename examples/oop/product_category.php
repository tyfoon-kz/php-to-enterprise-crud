<?php
declare(strict_types=1);

final class Category
{
    public function __construct(private int $id, private string $name) {}
    public function id(): int { return $this->id; }
    public function name(): string { return $this->name; }
}

final class Product
{
    private ?Category $category = null;
    public function __construct(private string $name, private string $sku, private int $price) {}
    public function assignCategory(Category $category): void { $this->category = $category; }
    public function belongsTo(Category $category): bool { return $this->category?->id() === $category->id(); }
    public function name(): string { return $this->name; }
    public function sku(): string { return $this->sku; }
    public function price(): int { return $this->price; }
}

$lighting = new Category(1, 'Lighting');
$furniture = new Category(2, 'Furniture');
$lamp = new Product('Desk lamp', 'LAMP-001', 12900);
$chair = new Product('Office chair', 'CHAIR-001', 45900);

$lamp->assignCategory($lighting);
$chair->assignCategory($lighting);
var_dump($lamp->belongsTo($lighting));
var_dump($chair->belongsTo($lighting));
$chair->assignCategory($furniture);
var_dump($chair->belongsTo($lighting));
var_dump($chair->belongsTo($furniture));
