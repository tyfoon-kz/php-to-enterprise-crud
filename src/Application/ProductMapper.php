<?php

declare(strict_types=1);

namespace App\Application;

final class ProductMapper
{
    /**
     * @param array<string, mixed> $row
     */
    public function fromRow(array $row): ProductDto
    {
        return new ProductDto(
            isset($row['id']) ? (int) $row['id'] : null,
            (string) $row['sku'],
            (string) $row['name'],
            (int) $row['category_id'],
            (int) $row['unit_id'],
            (int) $row['price_cents'],
            (int) $row['quantity'],
            (bool) $row['is_active'],
            $row['description'] ?? null,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toRow(ProductDto $product): array
    {
        return [
            'id' => $product->id,
            'sku' => $product->sku,
            'name' => $product->name,
            'description' => $product->description,
            'category_id' => $product->categoryId,
            'unit_id' => $product->unitId,
            'price_cents' => $product->priceCents,
            'quantity' => $product->quantity,
            'is_active' => $product->isActive,
        ];
    }
}
