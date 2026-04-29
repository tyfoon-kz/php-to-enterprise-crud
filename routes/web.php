<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
Route::view('/session/name', 'session-name');
Route::post('/session/name', function (Request $request) { $validated = $request->validate(['name' => ['required', 'string', 'max:80']]); $request->session()->put('demo_name', $validated['name']); return back()->with('status', 'stored'); });
Route::get('/session/current', fn (Request $request) => ['name' => $request->session()->get('demo_name')]);
