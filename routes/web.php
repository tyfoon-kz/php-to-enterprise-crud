<?php
use App\Models\Product;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
Route::middleware('throttle:products-api')->get('/catalog/cache-summary', fn () => Cache::remember('catalog:summary:v1', now()->addMinutes(10), fn () => ['active_products' => Product::where('is_active', true)->count(), 'total_products' => Product::count()]));
