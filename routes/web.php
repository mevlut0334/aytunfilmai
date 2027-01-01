<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/giris', [LoginController::class, 'create'])->name('login');
    Route::post('/giris', [LoginController::class, 'store'])->middleware('throttle:5,1');

    Route::get('/kayit', [RegisterController::class, 'create'])->name('register');
    Route::post('/kayit', [RegisterController::class, 'store'])->middleware('throttle:5,1');
});

Route::post('/cikis', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::view('/kullanim-kosullari', 'legal.terms')->name('terms');
Route::view('/gizlilik-politikasi', 'legal.privacy')->name('privacy');
Route::view('/iletisim', 'legal.contact')->name('contact');
Route::view('/hesap-silme', 'legal.delete-account')->name('delete-account');
