<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Message;
use App\Models\Conversation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MessageController extends Controller
{
    /**
     * Display the messages index page
     */
    public function index()
    {
        $user = auth()->user();

        $conversations = $user->conversations()
            ->with('latestMessage') // Only eager load real relationships
            ->withCount(['messages as unread_count' => function ($query) use ($user) {
                $query->where('sender_id', '!=', $user->id)
                    ->where('is_read', false);
            }])
            ->get()
            ->sortByDesc(function ($conversation) {
                return optional($conversation->latestMessage)->created_at;
            });

        return view('messages.index', [
            'conversations' => $conversations,
            'mutualFollowers' => $user->mutualFollowers(),
            'activeConversation' => null
        ]);
    }

    /**
     * Show a specific conversation
     */
    public function show(Conversation $conversation)
    {
        $user = Auth::user();

        // Verify participation
        $isParticipant = DB::table('conversation_user')
            ->where('conversation_id', $conversation->id)
            ->where('user_id', $user->id)
            ->exists();

        if (!$isParticipant) {
            abort(403, 'Unauthorized');
        }

        // Get other participant
        $otherUser = DB::table('conversation_user')
            ->join('users', 'conversation_user.user_id', '=', 'users.id')
            ->where('conversation_user.conversation_id', $conversation->id)
            ->where('conversation_user.user_id', '!=', $user->id)
            ->select('users.*')
            ->first();

        // Get all conversations
        $conversations = $user->conversations()
            ->with(['participants' => function ($query) use ($user) {
                $query->where('users.id', '!=', $user->id);
            }])
            ->with(['messages' => function ($query) {
                $query->orderBy('created_at', 'desc');
            }])
            ->get();

        // Get messages in the conversation
        $messages = $conversation->messages()
            ->orderBy('created_at', 'asc')
            ->get();

        // Mark unread messages as read
        $conversation->messages()
            ->where('sender_id', '!=', $user->id)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return view('messages.index', [
            'conversations' => $conversations,
            'activeConversation' => $conversation,
            'messages' => $messages,
            'mutualFollowers' => $user->mutualFollowers(),
            'otherUser' => $otherUser ? User::find($otherUser->id) : null
        ]);
    }

    /**
     * Create a new conversation with a user
     */
    public function create(User $user)
    {
        $currentUser = Auth::user();

        // Check for mutual followers
        if (!$currentUser->isFollowing($user) || !$user->isFollowing($currentUser)) {
            return redirect()->route('messages.index')
                ->with('error', 'You can only message users who follow you and you follow them.');
        }

        // Check if a conversation already exists
        $conversation = Conversation::whereHas('participants', function ($query) use ($currentUser) {
            $query->where('user_id', $currentUser->id);
        })->whereHas('participants', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })->first();

        if ($conversation) {
            return redirect()->route('messages.show', $conversation);
        }

        // Create new conversation and attach both users
        $conversation = Conversation::create();
        $conversation->participants()->attach([$currentUser->id, $user->id]);

        return redirect()->route('messages.show', $conversation);
    }

    /**
     * Send a message in a conversation
     */
    public function send(Request $request, Conversation $conversation)
    {
        $user = Auth::user();

        // Ensure the user is part of the conversation
        if (!$conversation->participants->contains('id', $user->id)) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'message' => 'required|string|max:1000'
        ]);

        // Create and save the message
        $message = $conversation->messages()->create([
            'sender_id' => $user->id,
            'content' => $request->message,
            'is_read' => false
        ]);

        // Return JSON for AJAX requests
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => [
                    'id' => $message->id,
                    'content' => $message->content,
                    'time' => $message->created_at->format('h:i A')
                ]
            ]);
        }

        return redirect()->route('messages.show', $conversation);
    }
}
