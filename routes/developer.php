<?php

use App\Http\Controllers\Developer\AppController;
use App\Http\Controllers\Developer\ContentRequestController;
use App\Http\Controllers\Developer\ContentRequestImageController;
use App\Http\Controllers\Developer\CreditController;
use App\Http\Controllers\Developer\DashboardController;
use App\Http\Controllers\Developer\EpisodeController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth', 'approved', 'role:developer'])
    ->prefix('gelistirici')
    ->name('developer.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/uygulamalarim', [AppController::class, 'index'])->name('apps');
        Route::post('/uygulamalarim/{app}/direkt-yayin', [AppController::class, 'toggleDirectPublish'])->name('apps.direct-publish');
        Route::post('/uygulamalarim/{app}/otonom', [AppController::class, 'updateAutonomous'])->name('apps.autonomous');
        Route::get('/bakiye', [CreditController::class, 'index'])->name('credits');

        Route::get('/taleplerim', [ContentRequestController::class, 'index'])->name('requests.index');
        Route::get('/taleplerim/yeni', [ContentRequestController::class, 'create'])->name('requests.create');
        Route::post('/taleplerim', [ContentRequestController::class, 'store'])->name('requests.store');
        Route::get('/talep-gorselleri/{image}', [ContentRequestImageController::class, 'show'])->name('requests.images.show');

        Route::get('/taleplerim/{contentRequest}/bolumler', [EpisodeController::class, 'index'])->name('requests.episodes');
        Route::post('/bolumler/{episode}/onayla', [EpisodeController::class, 'approve'])->name('episodes.approve');
        Route::post('/bolumler/{episode}/revizyon', [EpisodeController::class, 'requestRevision'])->name('episodes.revision');
    });
