<?php
    declare(strict_types=1);

    enum ProductStatus: string { case Draft='draft'; case Active='active'; case Archived='archived'; }
    enum UserRole: string { case Admin='admin'; case Manager='manager'; }
    enum StockOperationType: string { case Receive='receive'; case WriteOff='write_off'; }
    trait HasAuditLabel { public function auditLabel(): string { return static::class . '#' . $this->id; } }
    final readonly class ProductSku { public function __construct(public string $value) {} public function equals(self $other): bool { return $this->value === $other->value; } public function __toString(): string { return $this->value; } }
    final readonly class Money { private function __construct(public int $cents, public string $currency) {} public static function fromCents(int $cents, string $currency='KZT'): self { return new self($cents, $currency); } public function add(self $other): self { return new self($this->cents + $other->cents, $this->currency); } public function equals(self $other): bool { return $this->cents === $other->cents && $this->currency === $other->currency; } }
    final readonly class CreateProductDto { public function __construct(public string $name, public ProductSku $sku, public Money $price) {} }
    class BaseProduct { public const TYPE='base'; public static function typeBySelf(): string { return self::TYPE; } public static function typeByStatic(): string { return static::TYPE; } }
    final class Product extends BaseProduct { use HasAuditLabel; public const TYPE='product'; private static int $createdForDemoOnly = 0; public int $id; public function __construct(int $id, private string $name, private ProductSku $sku, private Money $price, private ProductStatus $status) { $this->id=$id; self::$createdForDemoOnly++; } public static function create(int $id, CreateProductDto $dto): self { return new self($id, $dto->name, $dto->sku, $dto->price, ProductStatus::Draft); } public static function createdForDemoOnly(): int { return self::$createdForDemoOnly; } public function __invoke(): string { return $this->name; } }
    $dto = new CreateProductDto('Desk lamp', new ProductSku('LAMP-001'), Money::fromCents(12900)); $product = Product::create(1, $dto); echo $product() . PHP_EOL; echo Product::typeBySelf() . '/' . Product::typeByStatic() . PHP_EOL; echo $product->auditLabel() . PHP_EOL; var_dump((new ProductSku('A'))->equals(new ProductSku('A'))); var_dump((new ProductSku('A')) === (new ProductSku('A'))); echo ProductStatus::Draft->value . ' ' . UserRole::Admin->value . ' ' . StockOperationType::Receive->value . PHP_EOL;
