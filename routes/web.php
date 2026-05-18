<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [CartController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    // Cart routes
    Route::get('/cart', [CartController::class, 'showCart'])->name('cart.items');
    Route::get('/cart/history', [CartController::class, 'history'])->name('cart.history');
    Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
    Route::get('/cart/thank-you', [CartController::class, 'thankYou'])->name('cart.thankyou');
    Route::patch('/cart/{cartItem}/archive', [CartController::class, 'archive'])->name('cart.archive');
    Route::patch('/cart/{cartItem}/restore', [CartController::class, 'restore'])->name('cart.restore');
    Route::get('/cart/{cartItem}/edit', [CartController::class, 'edit'])->name('cart.edit');
    Route::patch('/cart/{cartItem}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{cartItem}', [CartController::class, 'destroy'])->name('cart.destroy');

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
