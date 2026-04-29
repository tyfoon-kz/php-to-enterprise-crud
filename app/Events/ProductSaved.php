<?php
namespace App\Events;
class ProductSaved { public function __construct(public int $productId) {} }
