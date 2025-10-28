<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\TransactionController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:api');

Route::apiResource('/books', BookController::class);
Route::apiResource('/genres', GenreController::class);
Route::apiResource('/authors', AuthorController::class);

// Route::apiResource('/transactions', [TransactionController::class, 'transactions']);

// Route::middleware(['role:customer'])->group(function () {
//     Route::apiResource('/transactions', TransactionController::class)->only(['index', 'store', 'show']);
//     Route::apiResource('/books', BookController::class)->only(['store', 'update', 'show']);
//     Route::apiResource('/genres', GenreController::class)->only(['store', 'update', 'show']);
//     Route::apiResource('/authors', AuthorController::class)->only(['store', 'update', 'show']);
// });

// Route::middleware(['role:admin'])->group(function () {
//     Route::apiResource('/books', BookController::class)->only(['index', 'destroy']);
//     Route::apiResource('/genres', GenreController::class)->only(['index', 'destroy']);
//     Route::apiResource('/authors', AuthorController::class)->only(['index', 'destroy']);
//     Route::apiResource('/transactions', TransactionController::class)->only(['update', 'destroy']);
// });
