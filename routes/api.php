<?php

use App\Http\Controllers\Api\V1\Auth\LoginController;
use App\Http\Controllers\Api\V1\Auth\LogoutController;
use App\Http\Controllers\Api\V1\Auth\RefreshController;
use App\Http\Controllers\Api\V1\Users\UserController;
use App\Http\Controllers\Api\V1\Users\UserPasswordController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {

    Route::apiResource('users', UserController::class);

    Route::prefix('auth')->group(function () {

        Route::post('refresh', RefreshController::class);

        Route::post('login', LoginController::class);
    });
});

Route::prefix('v1')->middleware('auth:sanctum')->group(function () {

    Route::put('users/{user}/password', UserPasswordController::class);

    Route::delete('users/{user}', [UserController::class, 'destroy']);

    Route::prefix('auth')->group(function () {

        Route::post('logout', [LogoutController::class, 'logout'])
            ->name('logout');

        Route::post('logout-all', [LogoutController::class, 'logoutAll'])
            ->name('logout-all');
    });

    Route::get('me', fn(\Illuminate\Http\Request $request) => response()->json([
        'data' => ['id' => $request->user()->id],
    ]));
});
