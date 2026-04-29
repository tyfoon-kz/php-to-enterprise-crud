<?php

declare(strict_types=1);

namespace App\Application;

final class ProductValidator
{
    /**
     * @param array<string, mixed> $data
     * @return array<string, string>
     */
    public function validate(array $data): array
    {
        $errors = [];

        $sku = trim((string) ($data['sku'] ?? ''));
        if ($sku === '') {
            $errors['sku'] = 'SKU is required.';
        } elseif (mb_strlen($sku) > 64) {
            $errors['sku'] = 'SKU must not be longer than 64 characters.';
        }

        if (trim((string) ($data['name'] ?? '')) === '') {
            $errors['name'] = 'Name is required.';
        }

        if (!isset($data['category_id']) || (int) $data['category_id'] <= 0) {
            $errors['category_id'] = 'Category is required.';
        }

        if (isset($data['price_cents']) && (int) $data['price_cents'] < 0) {
            $errors['price_cents'] = 'Price cannot be negative.';
        }

        if (isset($data['quantity']) && (int) $data['quantity'] < 0) {
            $errors['quantity'] = 'Quantity cannot be negative.';
        }

        return $errors;
    }
}
