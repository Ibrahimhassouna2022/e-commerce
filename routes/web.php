<?php 

use App\Http\Controllers\Admin\AdminController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
// use App\Http\Middleware\CheckUserType; // Import the class

Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => [ 'localeSessionRedirect', 'localizationRedirect', 'localeViewPath' ]
], function() {
    Route::prefix('admin')->name('admin.')->middleware(['auth', 'check_user'])->group(function() {
        Route::get('/', [AdminController::class, 'index'])->name('index');
    });
}); // Ensure this is closed correctly



Route::view('not-allowed','not_allowed');



Route::view('/','welcome')->name('site.index');
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
