<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath'],
], function () {

    Route::view('not-allowed', 'not_allowed');

    // Site Routes
    Route::get('/', [SiteController::class, 'index'])->name('site.index');
    Route::get('/about', [SiteController::class, 'about'])->name('site.about');
    Route::get('/shop', [SiteController::class, 'shop'])->name('site.shop');
    Route::get('/contact', [SiteController::class, 'contact'])->name('site.contact');
    Route::get('/search', [SiteController::class, 'search'])->name('site.search');
    Route::get('/category/{id}', [SiteController::class, 'category'])->name('site.category');
    Route::get('/product/{id}', [SiteController::class, 'product'])->name('site.product');
    Route::post('/product/{id}/review', [SiteController::class, 'product_review'])->name('site.review');
    Route::post('/product/{id}/add-to-cart', [SiteController::class, 'add_to_cart'])->name('site.add-to-cart');

    // Notifications
    Route::get('/send-notification', [SiteController::class, 'send_notification']);
    Route::get('/user-notification', [SiteController::class, 'user_notification']);
    Route::get('/read-notification/{id}', [SiteController::class, 'read_notification'])->name('rn');

    // Cart & Checkout Routes
    Route::get('/cart', [CartController::class, 'cart'])->name('site.cart');
    Route::post('/update-cart', [CartController::class, 'update_cart'])->name('site.update_cart');
    Route::get('/cart/{id}/remove', [CartController::class, 'remove_cart'])->name('site.remove');
    Route::get('/checkout', [CartController::class, 'checkout'])->name('site.checkout');
    Route::get('/payment', [CartController::class, 'payment'])->name('site.payment');
    Route::get('/payment/success', [CartController::class, 'payment_success'])->name('site.payment_success');
    Route::get('/payment/fail', [CartController::class, 'payment_fail'])->name('site.payment_fail');

    Auth::routes();

    Route::get('/home', [HomeController::class, 'index'])->name('home');
});

require __DIR__.'/admin.php';
