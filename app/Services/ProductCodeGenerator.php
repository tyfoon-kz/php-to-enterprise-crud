<?php

namespace App\Services;

interface ProductCodeGenerator
{
    public function next(): string;
}
