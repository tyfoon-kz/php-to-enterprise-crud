<?php
declare(strict_types=1);

namespace App\Domain;

final class Category
{
    public function __construct(private string $name)
    {
    }

    public function displayName(): string
    {
        return $this->name;
    }
}
