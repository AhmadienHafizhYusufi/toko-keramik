<?php

use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\StorefrontController;
use App\Http\Middleware\EnsureUserHasLocation;
use Illuminate\Support\Facades\Route;

// Storefront (Publik)
Route::get('/', [StorefrontController::class, 'index'])->name('home');
Route::get('/produk/{product:slug}', [StorefrontController::class, 'show'])->name('products.show');

// Autentikasi (Google OAuth + Demo Lokal)
Route::get('/login', [GoogleAuthController::class, 'showLogin'])->name('login');
Route::get('/auth/google', [GoogleAuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');
Route::post('/auth/demo', [GoogleAuthController::class, 'demoLogin'])->name('auth.demo');
Route::post('/logout', [GoogleAuthController::class, 'logout'])->name('logout');

// Area Pengguna (Wajib Login)
Route::middleware('auth')->group(function () {
    Route::get('/lokasi', [LocationController::class, 'edit'])->name('location.edit');
    Route::post('/lokasi', [LocationController::class, 'update'])->name('location.update');

    Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
    Route::delete('/keranjang/{cartItem}', [CartController::class, 'destroy'])->name('cart.destroy');

    // Wajib sudah mengisi lokasi sebelum bisa beli / checkout
    Route::middleware(EnsureUserHasLocation::class)->group(function () {
        Route::post('/keranjang', [CartController::class, 'store'])->name('cart.store');
        Route::patch('/keranjang/{cartItem}', [CartController::class, 'update'])->name('cart.update');
        Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout.index');
        Route::post('/checkout', [OrderController::class, 'placeOrder'])->name('checkout.store');
    });

    Route::get('/pesanan', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/pesanan/{order:order_number}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/pesanan/{order:order_number}/simulasi-bayar', [OrderController::class, 'simulatePay'])->name('orders.simulate_pay');
});
