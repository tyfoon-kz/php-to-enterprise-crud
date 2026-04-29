<?php

use App\Http\Middleware\AddRequestId;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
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

Route::match(['get', 'post'], '/debug/request-data', function (Request $request) {
    return response()->json([
        'method' => $request->method(),
        'path' => $request->path(),
        'query_page' => $request->query('page'),
        'input_name' => $request->input('name'),
        'accept' => $request->header('Accept'),
        'content_type' => $request->header('Content-Type'),
    ]);
})->name('debug.request-data');

Route::post('/debug/upload', function (Request $request) {
    $validated = $request->validate([
        'title' => ['required', 'string', 'max:120'],
        'image' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
    ]);

    $path = $request->file('image')->store('uploads', 'public');

    return response()->json(['title' => $validated['title'], 'path' => $path], 201);
})->name('debug.upload');

Route::post('/debug/products', function (Request $request) {
    $validated = $request->validate(['name' => ['required', 'string', 'max:120']]);

    return redirect()->route('debug.request-data')->with('status', 'Draft product '.$validated['name'].' accepted.');
})->name('debug.products.store');

Route::get('/debug/facades', function () {
    Log::info('Facades demo endpoint called.');
    Storage::disk('local')->put('debug/facades.txt', 'facades demo');
    $cached = Cache::remember('debug.facades.value', now()->addMinutes(5), fn () => 'cached-demo');

    return response()->json([
        'per_page' => config('products.per_page'),
        'cached' => $cached,
        'stored' => Storage::disk('local')->exists('debug/facades.txt'),
    ]);
})->name('debug.facades');

Route::get('/demo/products/create', function () {
    return view('products.create');
})->name('demo.products.create');

Route::post('/demo/products', function (Request $request) {
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:120'],
        'sku' => ['required', 'string', 'max:40'],
    ]);

    session(['product_draft' => $validated]);

    return redirect()->route('demo.products.create')->with('status', 'Product draft saved.');
})->name('demo.products.store');
