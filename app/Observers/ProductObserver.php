<?php
namespace App\Observers;
use App\Models\Product;
use Illuminate\Support\Facades\Cache;
class ProductObserver { public function saved(Product $product): void { Cache::forget('catalog:summary:v1'); } public function deleted(Product $product): void { Cache::forget('catalog:summary:v1'); } }
