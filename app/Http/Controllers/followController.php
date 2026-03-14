<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
//use App\Models\Follow;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class FollowController extends Controller
{
    // Follow a user
    public function follow($userId)
    {
        $user = User::findOrFail($userId);
    
        // Prevent following yourself
        if ($user->id === Auth::id()) {
            return response()->json(['message' => 'You cannot follow yourself.'], 403);
        }
    
        // Get current user
        $currentUser = Auth::user();
    
        // Check if already following
        $exists = $currentUser->following()->where('following_id', $user->id)->exists();
    
        if (!$exists) {
            $currentUser->following()->attach($user->id);
        }
    
        // Check if the followed user is also following back
        $isFollowedBack = $user->following()->where('following_id', $currentUser->id)->exists();
    
        return response()->json([
            'success' => true,
            'isFollowing' => true, // Always true because follow was successful
            'isFollowedBack' => $isFollowedBack
        ]);
    }
    
    // Unfollow a user
    public function unfollow($userId)
    {
        $user = User::findOrFail($userId);
        $currentUser = Auth::user();
        
        // Unfollow the user
        $currentUser->following()->detach($user->id);
        
        // Check if the unfollowed user is still following the current user
        $isFollowedBack = $user->following()->where('following_id', $currentUser->id)->exists();

        return response()->json([
            'success' => true,
            'isFollowing' => false,
            'isFollowedBack' => $isFollowedBack
        ]);
    }
    
    // Check if the user is following another user (for frontend UI)
    public function isFollowing(User $user)
    {
        $isFollowing = \DB::table('follows')
            ->where('follower_id', Auth::id())
            ->where('following_id', $user->id)
            ->exists();
    
        $isFollowedBack = \DB::table('follows')
            ->where('follower_id', $user->id)
            ->where('following_id', Auth::id())
            ->exists();
    
        return response()->json([
            'isFollowing' => $isFollowing,
            'isFollowedBack' => $isFollowedBack
        ]);
    }
    
}
