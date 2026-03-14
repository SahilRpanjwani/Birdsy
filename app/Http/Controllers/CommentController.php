<?php
namespace App\Http\Controllers;

use App\Models\Tweet;
use App\Models\Comment;
use Illuminate\Http\Request;
use App\Notifications\PostInteractionNotification; // Import notification

class CommentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); // Ensures only authenticated users can comment and delete comments
    }

    public function store(Request $request, Tweet $tweet)
    {
        $request->validate([
            'content' => 'required|max:280'
        ]);

        // Check if the user is authorized to comment on the tweet (if necessary)
        if (!auth()->user()->can('comment', $tweet)) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        try {
            $comment = $tweet->comments()->create([
                'content' => $request->content,
                'user_id' => auth()->id()
            ]);

            // Notify tweet owner (only if commenter is not the tweet owner)
            if ($tweet->user_id !== auth()->id()) {
                $tweetOwner = $tweet->user;
                $actor = auth()->user();
                $tweetOwner->notify(new PostInteractionNotification('commented on', $actor, $tweet->id));
            }

            return response()->json($comment->load('user'), 201);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Something went wrong, please try again later.'], 500);
        }
    }

    public function destroy(Comment $comment)
    {
        // Ensure the comment belongs to the authenticated user
        if ($comment->user_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        try {
            $comment->delete();
            return response()->json(['message' => 'Comment deleted']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Something went wrong, please try again later.'], 500);
        }
    }
}
