<?php

use App\Http\Controllers\WebAuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', [WebAuthController::class, 'show'])->name('login');
Route::get('/login', [WebAuthController::class, 'show']);
Route::post('/login', [WebAuthController::class, 'login'])->middleware('throttle:10,1');
Route::post('/auth/google', [WebAuthController::class, 'google'])->middleware('throttle:10,1')
    ->name('auth.google');
Route::post('/logout', [WebAuthController::class, 'logout'])->name('logout');
Route::get('/dashboard', [WebAuthController::class, 'dashboard'])
    ->middleware('auth')
    ->name('dashboard');
