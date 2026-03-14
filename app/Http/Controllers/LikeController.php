<?php

namespace App\Http\Controllers;

use App\Models\Tweet;
use App\Models\Like;
use Illuminate\Http\Request;
use App\Notifications\PostInteractionNotification;

class LikeController extends Controller
{
    public function __construct()
    {
        // Add auth middleware to ensure user is logged in
        $this->middleware('auth');
    }

    public function toggle(Tweet $tweet)
    {
        // Always use auth()->id() after ensuring auth middleware is applied
        $user_id = auth()->id();
        
        $existing_like = $tweet->likes()->where('user_id', $user_id)->first();
        
        if ($existing_like) {
            $existing_like->delete();
            $message = 'Tweet unliked';
            $isLiked = false;
        } else {
            // Create Like
            $tweet->likes()->create(['user_id' => $user_id]);
            
            // Notify tweet owner (only if it's not the user's own tweet)
            if ($tweet->user_id !== $user_id) {
                $tweetOwner = $tweet->user;
                $actor = auth()->user();
                $tweetOwner->notify(new PostInteractionNotification('liked', $actor, $tweet->id));
            }
            
            $message = 'Tweet liked';
            $isLiked = true;
        }
        
        // Return JSON with the format expected by your JavaScript
        return response()->json([
            'success' => true,
            'message' => $message,
            'likesCount' => $tweet->likes()->count(),
            'isLiked' => $isLiked
        ]);
    }
}