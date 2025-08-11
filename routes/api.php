<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\API\BookController;
use App\Http\Controllers\OrderController;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::apiResource('products', ProductController::class);
    Route::apiResource('posts', PostController::class);

    Route::get('users/all', [UserController::class, 'allUsersWithoutPagination']);
    Route::apiResource('users', UserController::class);


    Route::middleware('admin-middleware')->group(function () {
        Route::get('dashboard', function () {
            return response()->json([
                'success' => true,
                'message' => 'Welcome to the dashboard'
            ]);
        });
    });
});


Route::apiResource('books', BookController::class);
Route::apiResource('orders', OrderController::class)->only(['index', 'store']);


