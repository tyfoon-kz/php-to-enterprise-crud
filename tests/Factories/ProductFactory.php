<?php

declare(strict_types=1);

namespace Tests\Factories;

final class ProductFactory
{
    /**
     * @param array<string, mixed> $overrides
     * @return array<string, mixed>
     */
    public static function make(array $overrides = []): array
    {
        return array_replace([
            'sku' => 'TEST-' . bin2hex(random_bytes(4)),
            'name' => 'Integration test product',
            'description' => null,
            'category_id' => 1,
            'unit_id' => 1,
            'price_cents' => 5000,
            'quantity' => 7,
            'is_active' => true,
        ], $overrides);
    }
}
