<?php
declare(strict_types=1);

namespace App\Domain;

final class Unit
{
    public function __construct(private string $code)
    {
    }

    public function code(): string
    {
        return $this->code;
    }
}
