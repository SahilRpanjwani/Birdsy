<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TweetController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\HashtagController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->group(function () {
    // Tweets
    Route::get('/tweets', [TweetController::class, 'index']);
    Route::post('/tweets', [TweetController::class, 'store']);
    Route::get('/tweets/{tweet}', [TweetController::class, 'show']);
    Route::delete('/tweets/{tweet}', [TweetController::class, 'destroy']);
    Route::post('/tweets/{tweet}/like', [TweetController::class, 'toggleLike']);
    Route::post('/tweets/{tweet}/retweet', [TweetController::class, 'toggleRetweet']);
    
    // Comments
    Route::post('/tweets/{tweet}/comments', [CommentController::class, 'store']);
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy']);
    
    // Hashtags
    Route::get('/hashtags/{name}', [HashtagController::class, 'show']);
});