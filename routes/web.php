<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\ListingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ListingController::class, 'index'])->name('home');
Route::get('/listings', [ListingController::class, 'index'])->name('listings.index');
Route::pattern('feed', 'products|services');
Route::get('/{feed}', [ListingController::class, 'index'])->name('feed');
Route::get('/categories/{category}/{feed?}', [ListingController::class, 'index'])->name('category');
Route::get('/cities/{city}/{feed?}', [ListingController::class, 'index'])->name('city');
Route::get('/cities/{city}/categories/{category}/{feed?}', [ListingController::class, 'index'])->name('city.category');
Route::middleware('guest')->group(function () {
    foreach (['register', 'login'] as $mode) {
        Route::view('/'.$mode, 'account', ['mode' => $mode])->name($mode);
        Route::post('/'.$mode, [AccountController::class, $mode])->middleware('throttle:10,1');
    }
});
Route::post('/logout', [AccountController::class, 'logout'])->middleware('auth')->name('logout');
Route::view('/listings/create', 'create')->middleware('auth')->name('listings.create');
Route::post('/listings', [ListingController::class, 'store'])->middleware('auth')->name('listings.store');
Route::get('/listings/{listing}/{slug?}', [ListingController::class, 'show'])->whereNumber('listing')->name('listings.show');
