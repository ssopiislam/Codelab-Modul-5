
<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\MemberController;
use Illuminate\Support\Facades\Route;

// Public: Register dan Login
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);

    // Protected: Me dan Logout
    Route::middleware('auth:api')->group(function () {
        Route::get('me', [AuthController::class, 'me']);
        Route::post('logout', [AuthController::class, 'logout']);
    });
});

// Public: Book Catalog
Route::apiResource('books', BookController::class)
    ->only(['index', 'show']);

// Protected: Semua pengguna yang sudah login
Route::middleware('auth:api')->group(function () {

    // Admin Only
    Route::middleware('role:admin')->group(function () {
        Route::apiResource('books', BookController::class)
            ->except(['index', 'show']);

        Route::apiResource('members', MemberController::class);
    });

    // User dan Admin
    Route::prefix('members')->group(function () {
        Route::post('{member}/borrow-book', [MemberController::class, 'borrowBook']);
        Route::patch('{member}/return-book/{book}', [MemberController::class, 'returnBook']);
    });
});
