<?php

namespace App\Services;

class ProductNameNormalizer
{
    public function normalize(string $name): string
    {
        return trim(preg_replace('/\s+/', ' ', $name) ?? $name);
    }
}
