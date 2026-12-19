<?php

use App\Http\Controllers\Admin\AppController;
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

        Route::get('/uygulamalar', [AppController::class, 'index'])->name('apps.index');
        Route::get('/uygulamalar/ekle', [AppController::class, 'create'])->name('apps.create');
        Route::post('/uygulamalar', [AppController::class, 'store'])->name('apps.store');
        Route::get('/uygulamalar/{app}/duzenle', [AppController::class, 'edit'])->name('apps.edit');
        Route::put('/uygulamalar/{app}', [AppController::class, 'update'])->name('apps.update');

        Route::get('/super-adminler', [SuperAdminController::class, 'index'])->name('super-admins');
        Route::post('/super-adminler', [SuperAdminController::class, 'store'])->name('super-admins.store');
        Route::delete('/super-adminler/{user}', [SuperAdminController::class, 'destroy'])->name('super-admins.destroy');
    });
