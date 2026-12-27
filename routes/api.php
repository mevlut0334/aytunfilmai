<?php

use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\HomeController;
use App\Http\Controllers\Api\LanguageController;
use App\Http\Controllers\Api\SeriesController;
use App\Http\Controllers\Api\SlideController;
use App\Http\Controllers\Api\UiTranslationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('v1')->middleware('app.resolve')->group(function () {
    Route::get('/ping', function (Request $request) {
        $app = $request->attributes->get('app');

        return response()->json([
            'name' => $app->name,
            'slug' => $app->slug,
        ]);
    });

    Route::get('/languages', [LanguageController::class, 'index']);

    Route::middleware('api.language')->group(function () {
        Route::get('/translations', [UiTranslationController::class, 'index']);
        Route::get('/home', [HomeController::class, 'index']);
        Route::get('/slides', [SlideController::class, 'index']);
        Route::get('/categories', [CategoryController::class, 'index']);
        Route::get('/series', [SeriesController::class, 'index']);
        Route::get('/series/{id}', [SeriesController::class, 'show'])->whereNumber('id');
    });
});
