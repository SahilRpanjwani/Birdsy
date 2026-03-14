<?php

namespace App\Http\Controllers;

use App\Models\Tweet;
use App\Models\Retweet;
use Illuminate\Http\Request;
use App\Notifications\PostInteractionNotification;

class RetweetController extends Controller
{
    public function __construct()
    {
        // Add auth middleware to ensure user is logged in
        $this->middleware('auth');
    }

    public function toggle(Tweet $tweet)
    {
        $existing_retweet = $tweet->retweets()->where('user_id', auth()->id())->first();
        
        if ($existing_retweet) {
            $existing_retweet->delete();
            $isRetweeted = false;
            $message = 'Retweet removed';
        } else {
            // Create Retweet
            $tweet->retweets()->create(['user_id' => auth()->id()]);
            
            // Notify tweet owner (except if it's your own tweet)
            if ($tweet->user_id !== auth()->id()) {
                $tweetOwner = $tweet->user;
                $actor = auth()->user();
                $tweetOwner->notify(new PostInteractionNotification('retweeted', $actor, $tweet->id));
            }
            
            $isRetweeted = true;
            $message = 'Tweet retweeted successfully';
        }
        
        return response()->json([
            'success' => true,
            'message' => $message,
            'retweetsCount' => $tweet->retweets()->count(),
            'isRetweeted' => $isRetweeted
        ], 200);
    }
}