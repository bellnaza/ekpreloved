<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

// Shop
Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
Route::get('/shop/{category:slug}', [ShopController::class, 'category'])->name('shop.category');
Route::get('/item/{product:slug}', [ProductController::class, 'show'])->name('product.show');

// Cart (guests allowed)
Route::get('/cart', [CartController::class, 'index'])->name('cart');
Route::post('/cart/{product:slug}', [CartController::class, 'add'])->middleware('throttle:30,1')->name('cart.add');
Route::delete('/cart/{product:slug}', [CartController::class, 'remove'])->name('cart.remove');

// Logged-in customers
Route::middleware('auth')->group(function (): void {
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist');
    Route::post('/wishlist/{product:slug}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
});

/*
 | Planned pages (docs/FRONTEND.md §3) show a friendly "coming soon"
 | screen until each one is built.
 */
$soon = fn (string $title) => fn () => view('pages.coming-soon', ['title' => $title]);

Route::get('/checkout', $soon('Checkout'))->name('checkout');
Route::get('/sell', $soon('Sell with EK'))->name('sell');
Route::get('/account', $soon('My account'))->middleware('auth')->name('account');
Route::get('/page/{slug}', $soon('Information'))->name('page.show');
