<?php

use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\OwnerOrderController;
use App\Http\Controllers\OrderController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/categories/{category}/books', [BookController::class, 'booksByCategory']);

    Route::post('/orders', [OrderController::class, 'store']);
    Route::get('/orders', [OrderController::class, 'index']);

    Route::get('/search', [BookController::class, 'search']);

    Route::get('/books/{book}', [BookController::class, 'show']);

    // للمالك فقط
    Route::middleware('owner')->group(function () {
        Route::post('/books', [BookController::class, 'store']);

        Route::get('/admin/orders', [OwnerOrderController::class, 'index']);
        Route::patch('/admin/orders/{order}/status', [OwnerOrderController::class, 'updateStatus']);
        Route::patch('/admin/orders/{order}/payment-status', [OwnerOrderController::class, 'updatePaymentStatus']);
    });
});
