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

use App\Http\Controllers\ProductController;

Route::resource('products', ProductController::class)->only([
    'index',
    'show',
    'store',
    'update',
    'destroy',
])->whereNumber('product');
