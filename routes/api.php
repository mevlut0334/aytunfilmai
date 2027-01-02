<?php

use App\Http\Controllers\Api\AdMobSsvController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\EpisodeController;
use App\Http\Controllers\Api\HomeController;
use App\Http\Controllers\Api\LanguageController;
use App\Http\Controllers\Api\PointController;
use App\Http\Controllers\Api\SeriesController;
use App\Http\Controllers\Api\SlideController;
use App\Http\Controllers\Api\SubscriptionController;
use App\Http\Controllers\Api\UiTranslationController;
use App\Http\Controllers\Api\ViewerAuthController;
use App\Http\Controllers\Api\ViewerController;
use App\Http\Controllers\Api\ViewerListController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Google'ın ödül bildirimi X-App-Slug göndermez; güvenliği imza kontrolü sağlar.
Route::get('/v1/admob/ssv', [AdMobSsvController::class, 'handle']);

Route::prefix('v1')->middleware('app.resolve')->group(function () {
    Route::get('/ping', function (Request $request) {
        $app = $request->attributes->get('app');

        return response()->json([
            'name' => $app->name,
            'slug' => $app->slug,
        ]);
    });

    Route::get('/languages', [LanguageController::class, 'index']);

    Route::post('/viewer/guest', [ViewerController::class, 'guest'])->middleware('throttle:30,1');

    Route::middleware(['auth:sanctum', 'viewer'])->group(function () {
        Route::get('/viewer/me', [ViewerController::class, 'me']);
        Route::put('/viewer/language', [ViewerController::class, 'updateLanguage']);
        Route::get('/viewer/points', [PointController::class, 'index']);

        Route::post('/viewer/register', [ViewerAuthController::class, 'register'])->middleware('throttle:10,1');
        Route::post('/viewer/login', [ViewerAuthController::class, 'login'])->middleware('throttle:10,1');
        Route::post('/viewer/logout', [ViewerAuthController::class, 'logout']);
        Route::delete('/viewer/account', [ViewerAuthController::class, 'destroy']);

        // Satın alma doğrulama ve geri yükleme.
        Route::post('/subscription', [SubscriptionController::class, 'store'])->middleware('throttle:20,1');

        Route::post('/episodes/{id}/open', [EpisodeController::class, 'open'])->whereNumber('id');

        Route::get('/list', [ViewerListController::class, 'index'])->middleware('api.language');
        Route::get('/list/{seriesId}', [ViewerListController::class, 'show'])->whereNumber('seriesId');
        Route::post('/list/{seriesId}', [ViewerListController::class, 'store'])->whereNumber('seriesId');
        Route::delete('/list/{seriesId}', [ViewerListController::class, 'destroy'])->whereNumber('seriesId');
    });

    Route::middleware('api.language')->group(function () {
        Route::get('/translations', [UiTranslationController::class, 'index']);
        Route::get('/home', [HomeController::class, 'index']);
        Route::get('/slides', [SlideController::class, 'index']);
        Route::get('/categories', [CategoryController::class, 'index']);
        Route::get('/series', [SeriesController::class, 'index']);
        Route::get('/series/{id}', [SeriesController::class, 'show'])->whereNumber('id');
    });
});
