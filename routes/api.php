<?php

use App\Http\Controllers\Api\V1\Users\UserController;
use App\Http\Controllers\Api\V1\Users\UserPasswordController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {

    Route::apiResource('users', UserController::class);
})
    ->middleware('auth:sanctum')->group(function () {

        Route::put('users/{user}/password', UserPasswordController::class);

        Route::delete('users/{user}', [UserController::class, 'destroy']);
    });

// Test route to get authenticated user info
Route::prefix('v1')->middleware('auth:sanctum')->group(function () {
    Route::get('me', fn(\Illuminate\Http\Request $request) => response()->json([
        'data' => ['id' => $request->user()->id],
    ]));
});
