<?php
declare(strict_types=1);

class Product { public function __construct(protected string $name) {} public function name(): string { return $this->name; } }
final class PhysicalProduct extends Product { public function deliveryInstructions(): string { return $this->name . ': ship by courier'; } }
final class DigitalProduct extends Product { public function deliveryInstructions(): string { return $this->name . ': send download link'; } }

foreach ([new PhysicalProduct('Chair'), new DigitalProduct('E-book')] as $product) { echo $product->deliveryInstructions() . PHP_EOL; }
