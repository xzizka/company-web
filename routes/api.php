<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
});

Route::prefix('v1')->group(function () {
    Route::get('/services', [\App\Http\Controllers\Api\ServiceController::class, 'index']);
    Route::get('/services/{slug}', [\App\Http\Controllers\Api\ServiceController::class, 'show']);
    Route::get('/blog', [\App\Http\Controllers\Api\BlogController::class, 'index']);
    Route::get('/blog/{slug}', [\App\Http\Controllers\Api\BlogController::class, 'show']);
    Route::get('/team', [\App\Http\Controllers\Api\TeamController::class, 'index']);
});
