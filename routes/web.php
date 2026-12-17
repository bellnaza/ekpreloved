<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

/*
 | Pages below are planned (docs/FRONTEND.md §3) and show a friendly
 | "coming soon" screen until each one is built.
 */
$soon = fn (string $title) => fn () => view('pages.coming-soon', ['title' => $title]);

Route::get('/shop', $soon('Shop'))->name('shop.index');
Route::get('/shop/{category:slug}', $soon('Category'))->name('shop.category');
Route::get('/item/{product:slug}', $soon('Item'))->name('product.show');
Route::get('/sell', $soon('Sell with EK'))->name('sell');
Route::get('/cart', $soon('Cart'))->name('cart');
Route::get('/wishlist', $soon('Saved items'))->name('wishlist');
Route::get('/account', $soon('My account'))->name('account');
Route::get('/page/{slug}', $soon('Information'))->name('page.show');
