<?php

namespace App\Services;

class SequentialProductCodeGenerator implements ProductCodeGenerator
{
    public function next(): string
    {
        return 'PRD-'.now()->format('YmdHis');
    }
}
