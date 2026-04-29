<?php
use App\Models\Product;
use Illuminate\Support\Facades\Route;
Route::middleware('auth')->group(function () { Route::post('/products', fn () => Product::create(request()->validate(['name' => ['required','string','max:255']])))->can('create', Product::class); });
