<?php

use App\Http\Controllers\Api\DebugProductController;
use Illuminate\Support\Facades\Route;

Route::post('/debug/products', DebugProductController::class)->name('api.debug.products.store');
