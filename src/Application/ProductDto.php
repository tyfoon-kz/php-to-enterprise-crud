<?php

declare(strict_types=1);

namespace App\Application;

final readonly class ProductDto
{
    public function __construct(
        public ?int $id,
        public string $sku,
        public string $name,
        public int $categoryId,
        public int $unitId,
        public int $priceCents,
        public int $quantity,
        public bool $isActive = true,
        public ?string $description = null,
    ) {
    }
}
