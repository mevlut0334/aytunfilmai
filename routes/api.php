<?php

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
});
