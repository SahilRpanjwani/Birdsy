<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\TweetController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\HashtagController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ExploreController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\LikeController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use App\Http\Controllers\RetweetController;
use App\Http\Controllers\MessageController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Home & Dashboard Routes
Route::get('/', [TweetController::class, 'index'])->name('tweets.index');
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Authentication Routes
Auth::routes(['verify' => true]);

// Email Verification Routes
Route::middleware('auth')->group(function () {
    Route::get('/email/verify', function () {
        return view('auth.verify-email');
    })->name('verification.notice');

    Route::get('/email/verify/{id}/{hash}', [VerifyEmailController::class, '__invoke'])
        ->middleware('signed')->name('verification.verify');

    Route::post('/email/verification-notification', function (Request $request) {
        $request->user()->sendEmailVerificationNotification();
        return back()->with('message', 'Verification link sent!');
    })->middleware('throttle:6,1')->name('verification.send');
});

// Authenticated Routes
Route::middleware(['auth'])->group(function () {
    
    // Dashboard Route
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Tweet Routes
    Route::get('/tweets', [TweetController::class, 'index'])->name('tweets.index');
    Route::post('/tweets', [TweetController::class, 'store'])->name('tweets.store');
    Route::get('/tweets/{tweet}', [TweetController::class, 'show'])->name('tweets.show');
    Route::delete('/tweets/{tweet}', [TweetController::class, 'destroy'])->name('tweets.destroy');
    Route::get('/timeline', [TweetController::class, 'timeline'])->name('tweets.timeline');

    // Like & Retweet Routes
    Route::post('/tweets/{tweet}/like', [LikeController::class, 'toggle'])->middleware('auth')->name('tweets.like');
    Route::post('/tweets/{tweet}/retweet', [RetweetController::class, 'toggle'])->middleware('auth');
    //Route::post('/tweets/{tweet}/retweet', [TweetController::class, 'retweet'])->name('tweets.retweet');

    

    // Comment Routes
    Route::post('/tweets/{tweet}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::post('/tweets/{tweet}/comment', [TweetController::class, 'storeComment'])->name('tweets.storeComment');

    // Follow & Unfollow Routes
Route::middleware('auth')->group(function () {
    Route::post('/users/{userId}/follow', 'App\Http\Controllers\FollowController@follow')->name('users.follow');
    Route::post('/users/{userId}/unfollow', 'App\Http\Controllers\FollowController@unfollow')->name('users.unfollow');
});

    // Notifications Routes
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::patch('/notifications/{id}/mark-as-read', [NotificationController::class, 'markAsRead'])->name('notifications.markAsRead');

    // Hashtag Route
    Route::get('/hashtags/{hashtag}', [HashtagController::class, 'show'])->name('hashtags.show');

    // Explore Route
    Route::get('/explore', [ExploreController::class, 'index'])->name('explore');

    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Admin Route
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');

    //profile
    Route::get('/profile/{username}', [ProfileController::class, 'show'])->name('profile.show');
});


Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/new/{user}', [MessageController::class, 'create'])->name('messages.create');
Route::get('/messages/{conversation}', [MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{conversation}/send', [MessageController::class, 'send'])->name('messages.send');



Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::post('/users/{user}/role', [AdminController::class, 'updateUserRole']);
    Route::delete('/users/{user}', [AdminController::class, 'deleteUser']);
    Route::get('/dashboard', [AdminController::class, 'index']);
});
