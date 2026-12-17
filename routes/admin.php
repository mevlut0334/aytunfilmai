<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DeveloperApplicationController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth', 'approved', 'role:super_admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/basvurular', [DeveloperApplicationController::class, 'index'])->name('applications');
        Route::post('/basvurular/{user}/onayla', [DeveloperApplicationController::class, 'approve'])->name('applications.approve');
        Route::post('/basvurular/{user}/reddet', [DeveloperApplicationController::class, 'reject'])->name('applications.reject');
    });
