<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ChocolateController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('throttle:60,1')->group(function () {
    Route::get('/estado', function () {
        return response()->json([
            'ok' => true,
            'fecha' => now()->toISOString(),
        ], 200);
    });

    Route::prefix('v1')->group(function () {
        Route::get('/estado', function () {
            return response()->json([
                'ok' => true,
                'fecha' => now()->toISOString(),
            ], 200);
        });

        Route::post('/login', [AuthController::class, 'login']);

        Route::middleware('auth:sanctum')->group(function () {
            Route::post('/logout', [AuthController::class, 'logout']);
            Route::get('/me', [AuthController::class, 'me']);

            Route::apiResource('users', UserController::class);
            Route::apiResource('chocolates', ChocolateController::class);
        });
    });
});
