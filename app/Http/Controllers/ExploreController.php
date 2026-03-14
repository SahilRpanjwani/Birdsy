<?php

namespace App\Http\Controllers;

use App\Models\Tweet;
use App\Models\User;
use App\Models\Hashtag;
use App\Models\Category;
use Illuminate\Http\Request;

class ExploreController extends Controller
{
    public function index()
    {
        return view('explore', [
            'trendingTopics' => Hashtag::withCount('tweets')
                ->orderByDesc('tweets_count')
                ->limit(10)
                ->get(),
                
// Suggested Users Query - Update the pluck method
'suggestedUsers' => User::where('id', '!=', auth()->id()) // Exclude the logged-in user
    ->whereNotIn('id', auth()->user()->following()->pluck('users.id')) // Specify 'users.id' to avoid ambiguity
    ->inRandomOrder()
    ->limit(5)
    ->get(),



                
            'exploreTweets' => Tweet::with(['user', 'likes', 'retweets', 'comments'])
                ->withCount(['likes', 'retweets', 'comments'])
                ->where('created_at', '>', now()->subDays(7))
                ->orderByDesc('likes_count')
                ->paginate(15)
        ]);
    }
}