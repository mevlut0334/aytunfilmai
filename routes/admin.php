<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DeveloperApplicationController;
use App\Http\Controllers\Admin\SuperAdminController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth', 'approved', 'role:super_admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/basvurular', [DeveloperApplicationController::class, 'index'])->name('applications');
        Route::post('/basvurular/{user}/onayla', [DeveloperApplicationController::class, 'approve'])->name('applications.approve');
        Route::post('/basvurular/{user}/reddet', [DeveloperApplicationController::class, 'reject'])->name('applications.reject');
        Route::get('/gelistiriciler', [DeveloperApplicationController::class, 'developers'])->name('developers');

        Route::get('/super-adminler', [SuperAdminController::class, 'index'])->name('super-admins');
        Route::post('/super-adminler', [SuperAdminController::class, 'store'])->name('super-admins.store');
        Route::delete('/super-adminler/{user}', [SuperAdminController::class, 'destroy'])->name('super-admins.destroy');
    });
