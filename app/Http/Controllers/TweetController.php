<?php

namespace App\Http\Controllers;

use App\Models\Tweet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;


class TweetController extends Controller
{
    /**
     * Display a listing of the tweets.
     */
    public function index()
    {
        // Get all tweets with eager loading for user, likes, retweets, and comments
        $tweets = Tweet::with(['user', 'likes', 'retweets', 'comments'])
            ->withCount(['likes', 'retweets', 'comments'])
            ->latest()
            ->paginate(15);

        // Get trending topics (hashtags)
        $trendingTopics = $this->getTrendingTopics();

        return view('tweets.index', compact('tweets', 'trendingTopics'));
    }

    /**
     * Store a newly created tweet in storage.
     */
    public function store(Request $request)
{
    $validated = $request->validate([
        'content' => 'required|string|max:280',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
    ]);

    try {
        \DB::beginTransaction();

        $imagePath = null;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = Str::uuid() . '.' . $image->extension();
            $imagePath = $request->file('image')->store('tweet-images', 'public');
        }

        $tweet = Tweet::create([
            'user_id' => Auth::id(),
            'content' => $validated['content'],
            'image' => $imagePath, // Store the full path
        ]);

        $this->processHashtags($tweet);

        \DB::commit();

        return response()->json([
            'message' => 'Tweet posted successfully!',
            'tweet' => $tweet->load('user')
        ], 201);

    } catch (\Exception $e) {
        \DB::rollBack();
        if (isset($imagePath)) {
            Storage::delete($imagePath);
        }

        return response()->json([
            'message' => 'Error posting tweet.',
            'error' => $e->getMessage()
        ], 500);
    }
}


public function getImageUrlAttribute()
{
    return $this->image ? Storage::url($this->image) : null;
}

    /**
     * Like or unlike a tweet
     */
    public function toggleLike(Tweet $tweet)
    {
        $user = Auth::user();
        
        if ($tweet->likes()->where('user_id', $user->id)->exists()) {
            $tweet->likes()->where('user_id', $user->id)->delete();
            $action = 'unliked';
        } else {
            $tweet->likes()->create(['user_id' => $user->id]);
            $action = 'liked';
        }

        return response()->json([
            'message' => "Tweet {$action} successfully",
            'likesCount' => $tweet->likes()->count()
        ]);
    }

    /**
     * Retweet or un-retweet a tweet
     */
    public function toggleRetweet(Tweet $tweet)
    {
        $user = Auth::user();
        
        // Get the actual retweet instance, not just a query builder
        $existingRetweet = $tweet->retweets()->where('user_id', $user->id)->first();
    
        if ($existingRetweet) {
            $existingRetweet->delete();
            $action = 'un-retweeted';
        } else {
            $tweet->retweets()->create(['user_id' => $user->id]);
            $action = 'retweeted';
        }
    
        // Refresh tweet relationship to ensure correct count
        $updatedCount = $tweet->retweets()->count();
    
        return response()->json([
            'message' => "Tweet {$action} successfully",
            'retweetsCount' => $updatedCount
        ], 200);
    }
    

    /**
     * Remove the specified tweet from storage.
     */
    public function destroy(Tweet $tweet)
    {
        if ($tweet->user_id !== Auth::id()) {
            return response()->json([
                'message' => 'Unauthorized action.'
            ], 403);
        }

        try {
            \DB::beginTransaction();

            // Delete image if exists
            if ($tweet->image) {
                Storage::delete('public/' . $tweet->image);
            }

            // Delete associated records (likes, retweets, comments)
            $tweet->likes()->delete();
            $tweet->retweets()->delete();
            $tweet->comments()->delete();

            // Delete the tweet
            $tweet->delete();

            \DB::commit();

            return response()->json([
                'message' => 'Tweet deleted successfully.'
            ]);

        } catch (\Exception $e) {
            \DB::rollBack();
            return response()->json([
                'message' => 'Error deleting tweet.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get trending topics based on hashtags
     */
    private function getTrendingTopics()
    {
        return \DB::table('hashtags')
            ->select('name', \DB::raw('COUNT(*) as count'))
            ->join('hashtag_tweet', 'hashtags.id', '=', 'hashtag_tweet.hashtag_id')
            ->where('hashtag_tweet.created_at', '>=', now()->subDays(7))
            ->groupBy('name')
            ->orderByDesc('count')
            ->limit(5)
            ->get();
    }

    /**
     * Process hashtags in tweet content
     */
    private function processHashtags(Tweet $tweet)
    {
        preg_match_all('/#(\w+)/', $tweet->content, $matches);
        
        if (!empty($matches[1])) {
            foreach ($matches[1] as $hashtag) {
                $tag = \App\Models\Hashtag::firstOrCreate([
                    'name' => strtolower($hashtag)
                ]);
                
                $tweet->hashtags()->attach($tag->id);
            }
        }
    }
    /**
 * Display the specified tweet.
 */
public function show(Tweet $tweet)
{
    $tweet->load([
        'user',
        'comments.user',
        'hashtags',
        'likes',
        'retweets'
    ])->loadCount(['likes', 'retweets', 'comments']);

    // Get trending topics for the show view
    $trendingTopics = $this->getTrendingTopics();

    return view('tweets.show', compact('tweet', 'trendingTopics')); // Pass trendingTopics to the view
}
/**
 * Display timeline of tweets from followed users
 */
public function timeline()
{
    $following = Auth::user()->following()->pluck('users.id');
    
    $tweets = Tweet::whereIn('user_id', $following)
        ->orWhere('user_id', Auth::id())
        ->with(['user', 'likes', 'retweets', 'comments'])
        ->withCount(['likes', 'retweets', 'comments'])
        ->latest()
        ->paginate(15);

    $trendingTopics = $this->getTrendingTopics();
    
    return view('tweets.timeline', compact('tweets', 'trendingTopics'));
}

/**
 * Store a new comment for the tweet
 */
public function storeComment(Request $request, Tweet $tweet)
{
    $validated = $request->validate([
        'content' => 'required|string|max:280',
    ]);

    $comment = $tweet->comments()->create([
        'user_id' => Auth::id(),
        'content' => $validated['content'],
    ]);

    return response()->json([
        'message' => 'Comment added successfully',
        'comment' => $comment->load('user')
    ]);
}

}