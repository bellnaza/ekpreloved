<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderStatusController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SellController;
use App\Http\Controllers\Seller;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\WishlistController;
use App\Livewire\Checkout;
use App\Livewire\Seller\ListingForm;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

// Shop
Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
Route::get('/shop/{category:slug}', [ShopController::class, 'category'])->name('shop.category');
Route::get('/item/{product:slug}', [ProductController::class, 'show'])->name('product.show');

// Cart & checkout (guests allowed)
Route::get('/cart', [CartController::class, 'index'])->name('cart');
Route::post('/cart/{product:slug}', [CartController::class, 'add'])->middleware('throttle:30,1')->name('cart.add');
Route::delete('/cart/{product:slug}', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/checkout', Checkout::class)->name('checkout');

// Payment. Links to a specific order are signed, so guests can use them
// but nobody can guess someone else's order.
Route::middleware('signed')->group(function (): void {
    Route::get('/checkout/pay/{order}', [PaymentController::class, 'pay'])->name('payment.pay');
    Route::get('/payment/securepay/cancel/{order}', [PaymentController::class, 'cancel'])->name('payment.securepay.cancel');
    Route::get('/order/{order}', OrderStatusController::class)->name('order.status');
});
// SecurePay posts to these from its own servers / the bank page (CSRF-exempt in bootstrap/app.php)
Route::post('/payment/securepay/callback', [PaymentController::class, 'callback'])->middleware('throttle:60,1')->name('payment.securepay.callback');
Route::match(['get', 'post'], '/payment/securepay/return', [PaymentController::class, 'return'])->name('payment.securepay.return');
if (app()->isLocal()) {
    Route::post('/payment/simulate/{order}', [PaymentController::class, 'simulate'])->name('payment.simulate');
}

// Logged-in customers
Route::middleware('auth')->group(function (): void {
    Route::get('/account/saved', [WishlistController::class, 'index'])->name('wishlist');
    Route::post('/wishlist/{product:slug}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');

    Route::prefix('account')->name('account')->controller(AccountController::class)->group(function (): void {
        Route::get('/', 'index');
        Route::get('/orders', 'orders')->name('.orders');
        Route::get('/orders/{order}', 'showOrder')->name('.orders.show');
        Route::post('/parcels/{sellerOrder}/received', 'received')->name('.parcels.received');
        Route::post('/parcels/{sellerOrder}/problem', 'dispute')->name('.parcels.dispute');
        Route::get('/addresses', 'addresses')->name('.addresses');
        Route::post('/addresses', 'storeAddress')->name('.addresses.store');
        Route::delete('/addresses/{address}', 'destroyAddress')->name('.addresses.destroy');
        Route::get('/profile', 'profile')->name('.profile');
    });
});

// Information pages & contact
Route::get('/page/{slug}', [PageController::class, 'show'])->name('page.show');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'sendContact'])->middleware('throttle:5,10')->name('contact.send');

// Selling
Route::get('/sell', [SellController::class, 'landing'])->name('sell');
Route::middleware('auth')->group(function (): void {
    Route::get('/sell/apply', [SellController::class, 'apply'])->name('sell.apply');
    Route::post('/sell/apply', [SellController::class, 'store'])->middleware('throttle:5,60')->name('sell.store');
});

Route::middleware(['auth', 'seller'])->prefix('seller')->name('seller.')->group(function (): void {
    Route::get('/', Seller\DashboardController::class)->name('dashboard');
    Route::get('/listings', [Seller\ListingController::class, 'index'])->name('listings');
    Route::get('/listings/new', ListingForm::class)->name('listings.create');
    Route::get('/listings/{product:slug}/edit', ListingForm::class)->name('listings.edit');
    Route::post('/listings/{product:slug}/withdraw', [Seller\ListingController::class, 'withdraw'])->name('listings.withdraw');
    Route::get('/sales', [Seller\SalesController::class, 'index'])->name('sales');
    Route::post('/sales/{sellerOrder}/ship', [Seller\SalesController::class, 'ship'])->name('sales.ship');
    Route::get('/earnings', [Seller\EarningsController::class, 'index'])->name('earnings');
    Route::post('/earnings/payout', [Seller\EarningsController::class, 'payout'])->middleware('throttle:5,60')->name('earnings.payout');
});
