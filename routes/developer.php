<?php

use App\Http\Controllers\Developer\AppController;
use App\Http\Controllers\Developer\CreditController;
use App\Http\Controllers\Developer\DashboardController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth', 'approved', 'role:developer'])
    ->prefix('gelistirici')
    ->name('developer.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/uygulamalarim', [AppController::class, 'index'])->name('apps');
        Route::get('/bakiye', [CreditController::class, 'index'])->name('credits');
    });
