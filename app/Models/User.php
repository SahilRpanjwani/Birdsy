<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Facades\Cache;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'avatar',
        'role' // Add this
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var list<string>
     */
    protected $appends = [
        'unread_messages_count'
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Relationships
     */

    // Followers (users who follow this user)
// For followers() relationship
public function followers()
{
    return $this->belongsToMany(User::class, 'follows', 'following_id', 'follower_id')
                ->select('users.*'); // Explicitly select all columns from users table
}

// For following() relationship
public function following()
{
    return $this->belongsToMany(User::class, 'follows', 'follower_id', 'following_id')
                ->select('users.*'); // Explicitly select all columns from users table
}

    public function isFollowing(User $user): bool
    {
        return $this->following()->where('following_id', $user->id)->exists();
    }

    public function isFollowedBy(User $user): bool
    {
        return $this->followers()->where('follower_id', $user->id)->exists();
    }

    /**
     * Get mutual followers (users who follow each other)
     */
    public function mutualFollowers()
    {
        return $this->following()->whereHas('followers', function ($query) {
            $query->where('follower_id', $this->id);
        })->get();
    }

    // Tweets created by this user
    public function tweets()
    {
        return $this->hasMany(Tweet::class);
    }

    // Likes by this user
    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    // Retweets by this user
    public function retweets()
    {
        return $this->hasMany(Retweet::class);
    }

    // Comments by this user
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    // Notifications for this user
    public function notifications()
    {
        return $this->morphMany(DatabaseNotification::class, 'notifiable')->latest();
    }

    /**
     * Conversations this user is participating in
     */
// app/Models/User.php
// app/Models/User.php
public function conversations()
{
    return $this->belongsToMany(Conversation::class, 'conversation_user')
               ->withPivot(['created_at', 'updated_at'])
               ->withTimestamps();
}

    /**
     * Get unread messages count (optimized version)
     */
    public function getUnreadMessagesCountAttribute()
    {
        if (!array_key_exists('unread_messages_count', $this->relations)) {
            $count = Message::whereIn('conversation_id', function($query) {
                    $query->select('conversation_id')
                        ->from('conversation_user')
                        ->where('user_id', $this->id);
                })
                ->where('sender_id', '!=', $this->id)
                ->where('is_read', false)
                ->count();
                
            $this->setRelation('unread_messages_count', $count);
        }
        
        return $this->getRelation('unread_messages_count');
    }

    /**
     * Check if conversation exists with another user
     */
    public function hasConversationWith($userId)
    {
        return $this->conversations()
            ->whereHas('participants', function($query) use ($userId) {
                $query->where('users.id', $userId);
            })
            ->exists();
    }

    /**
     * Get conversation with another user
     */
    public function getConversationWith($userId)
    {
        return $this->conversations()
            ->whereHas('participants', function($query) use ($userId) {
                $query->where('users.id', $userId);
            })
            ->first();
    }


    /**
     * Check if the user is currently online
     */
    public function isOnline(): bool
    {
        return Cache::get('user-online-' . $this->id) === true;
    }

    // Conversation.php
public function latestMessage()
{
    return $this->hasOne(Message::class)->latestOfMany();
}

public function getOtherParticipantAttribute()
{
    return $this->participants->where('id', '!=', auth()->id())->first();
}
// Add these methods to your User model:

/**
 * Check if user is an admin
 */
    // Role checking methods
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isRegularUser(): bool
    {
        return $this->role === 'user';
    }

    // Scopes for easy querying
    public function scopeAdmins($query)
    {
        return $query->where('role', 'admin');
    }

    public function scopeRegularUsers($query)
    {
        return $query->where('role', 'user');
    }

}