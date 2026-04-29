<?php

use App\Http\Middleware\AddRequestId;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'app' => config('app.name'),
    ]);
})->middleware(AddRequestId::class)->name('health');

Route::get('/products', function () {
    return response()->json(['data' => [], 'message' => 'Product list placeholder.']);
})->name('products.index');

Route::get('/products/{product}', function (int $product) {
    return response()->json(['data' => ['id' => $product, 'name' => 'Product placeholder']]);
})->whereNumber('product')->name('products.show');

Route::post('/products', function () {
    return response()->json(['data' => ['name' => 'Product placeholder']], 201);
})->name('products.store');

Route::patch('/products/{product}', function (int $product) {
    return response()->json(['data' => ['id' => $product, 'updated' => true]]);
})->whereNumber('product')->name('products.update');

Route::delete('/products/{product}', function (int $product) {
    return response()->noContent();
})->whereNumber('product')->name('products.destroy');
