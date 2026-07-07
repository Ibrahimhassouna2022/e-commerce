<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SiteController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::view('not-allowed', 'not_allowed');

// Route::view('/', 'welcome')->name('site.index');
Route::get('/', [SiteController::class, 'index'])->name('site.index');

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');

require __DIR__.'/admin.php';
