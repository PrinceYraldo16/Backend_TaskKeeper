<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;

// Public routes (no authentication required)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/login', [AuthController::class, 'login']);      // Support GET
Route::get('/register', [AuthController::class, 'register']); // Support GET

// Protected routes (authentication required)
Route::middleware('auth:sanctum')->group(function () {
    // Auth routes
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/logout', [AuthController::class, 'logout']);

    // Profile routes
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::put('/profile', [AuthController::class, 'updateProfile']);
    Route::get('/me', [AuthController::class, 'me']);
    //Route::get('/profile', [AuthController::class, 'updateProfile']); // Support GET


    // Token management
    Route::get('/tokens', [AuthController::class, 'getTokens']);
    Route::delete('/tokens/{tokenId}', [AuthController::class, 'revokeToken']);

    // User info
    Route::get('/user', function (Request $request) {
        return response()->json([
            'success' => true,
            'data' => $request->user(),
        ]);
    });
});

// Health check
Route::get('/health', function () {
    return response()->json([
        'status' => 'API is running',
        'timestamp' => now(),
    ]);
});

// Gestion des Taches
use App\Http\Controllers\Api\TaskController;


Route::middleware('auth:sanctum')
    ->group(function () {
        Route::apiResource(
            'tasks',
            TaskController::class
        );
    });


use App\Http\Controllers\Api\ProjectController;


Route::middleware('auth:sanctum')
    ->group(function () {
        Route::apiResource(
            'projects',
            ProjectController::class
        );
    });

use App\Http\Controllers\Api\DashboardController;


Route::middleware('auth:sanctum')
    ->group(function () {
        Route::get(
            '/dashboard',
            [DashboardController::class, 'index']
        );
    });