<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;

Route::get('/', function () {
    return view('auth.login');
});

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ShortUrlController;
use App\Http\Controllers\InviteController;

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');
Route::middleware('auth')->group(function () {
    Route::post('/short-urls', [ShortUrlController::class, 'store'])->name('short_url.store');
    Route::post('/invites', [InviteController::class, 'store'])->name('invite.store');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Put the redirect route at the very bottom
Route::get('/{short_code}', [ShortUrlController::class, 'redirect'])->name('short_url.redirect');
