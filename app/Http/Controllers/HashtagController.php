<?php

namespace App\Http\Controllers;

use App\Models\Hashtag;

class HashtagController extends Controller
{
    public function show($name)
    {
        $hashtag = Hashtag::where('name', $name)->firstOrFail();
        $tweets = $hashtag->tweets()->latest()->paginate(10);
        
        return response()->json([
            'hashtag' => $hashtag,
            'tweets' => $tweets
        ]);
    }
}