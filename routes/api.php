<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\PostController;
use GuzzleHttp\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::prefix('v1')->group(function (){

    // Routes for public users
    Route::get('/posts', [PostController::class, 'index']);
    Route::get('/posts/{id}', [PostController::class, 'showPost']);
    Route::get('/posts/{id}/comments', [CommentController::class, 'index']);
    Route::get('/all', [AuthController::class, 'all']); // Get all users (for testing purposes)

     // Auth
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);



    Route::middleware('auth:sanctum')->group(function () {
         // Routes for admin to manage comments
        Route::get('/comments/all', [CommentController::class, 'showall']);
        Route::patch('/comments/{id}/approve', [CommentController::class, 'approve']);

        // Routes for authenticated users
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::apiResource('posts', PostController::class)->except(['index','show']);
        Route::apiResource('categories', CategoryController::class);
        Route::apiResource('comments', CommentController::class);


    });
});
