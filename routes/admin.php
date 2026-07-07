<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => [ 'localeSessionRedirect', 'localizationRedirect', 'localeViewPath' ]
], function() {
    Route::prefix('admin')->name('admin.')->middleware(['auth', 'check_user'])->group(function() {
        Route::get('/', [AdminController::class, 'index'])->name('index');

        // Categories
        Route::get('categories/trash', [CategoryController::class, 'trash'])->name('categories.trash');
        Route::resource('categories', CategoryController::class);
        Route::get('categories/trash/{id}/restore', [CategoryController::class, 'restore'])->name('categories.restore');
        Route::delete('categories/trash/{id}/delete', [CategoryController::class, 'delete'])->name('categories.delete');

        // Products
        Route::get('products/trash', [ProductController::class, 'trash'])->name('products.trash');
        Route::resource('products', ProductController::class);
        Route::get('products/trash/{id}/restore', [ProductController::class, 'restore'])->name('products.restore');
        Route::delete('products/trash/{id}/delete', [ProductController::class, 'delete'])->name('products.delete');
        
        // Dashboard Admin
        Route::get('/', [AdminController::class, 'index'])->name('index');
    });
});
