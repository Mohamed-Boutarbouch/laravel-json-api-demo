<?php

use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowRecordController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('api')->group(function () {
    // All routes are prefixed /api automatically by Laravel's api.php loading.
    // The EnsureJsonApiHeaders middleware is applied to the entire 'api' group
    // via bootstrap/app.php (see Part 1 above).

    Route::apiResource('categories', CategoryController::class);
    Route::apiResource('authors', AuthorController::class);
    Route::apiResource('users', UserController::class);
    Route::apiResource('borrow-records', BorrowRecordController::class);
    Route::apiResource('reviews', ReviewController::class);

    // ->names('api.books') is required — BookResource::toLinks() calls
    // route('api.books.show', $book) and will throw RouteNotFoundException without it.
    Route::apiResource('books', BookController::class)->names('api.books');
});
