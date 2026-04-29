<?php
use App\Http\Controllers\ProductAssetController;
use Illuminate\Support\Facades\Route;
Route::post('/products/{product}/asset', [ProductAssetController::class, 'store'])->middleware('auth');
