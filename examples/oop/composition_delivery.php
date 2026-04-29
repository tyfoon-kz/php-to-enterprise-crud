<?php
declare(strict_types=1);

interface DeliveryPolicy { public function instructions(string $productName): string; }
final class CourierDelivery implements DeliveryPolicy { public function instructions(string $productName): string { return $productName . ': ship by courier'; } }
final class ElectronicDelivery implements DeliveryPolicy { public function instructions(string $productName): string { return $productName . ': send download link'; } }
final class PickupOnlyDelivery implements DeliveryPolicy { public function instructions(string $productName): string { return $productName . ': pickup only'; } }
final class Product { public function __construct(private string $name, private DeliveryPolicy $deliveryPolicy) {} public function deliveryInstructions(): string { return $this->deliveryPolicy->instructions($this->name); } }

foreach ([new Product('Chair', new CourierDelivery()), new Product('E-book', new ElectronicDelivery()), new Product('Warehouse item', new PickupOnlyDelivery())] as $product) { echo $product->deliveryInstructions() . PHP_EOL; }
