<?php

use App\Http\Middleware\AddRequestId;
use Illuminate\Http\Request;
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

Route::get('/debug/request', function (Request $request) {
    return response()->json([
        'method' => $request->method(),
        'path' => $request->path(),
        'user_agent' => $request->userAgent(),
    ]);
})->name('debug.request');
