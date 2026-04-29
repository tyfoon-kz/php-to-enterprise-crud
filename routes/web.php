<?php
use Illuminate\Support\Facades\Route;
Route::post('/admin-only-action', function () { abort_if(! request()->user()?->is_admin, 403); return ['ok' => true]; })->middleware('auth');
