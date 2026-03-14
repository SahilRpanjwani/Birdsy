<?php
// app/Models/Conversation.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    use HasFactory;

    protected $fillable = [];

    public function participants()
    {
        return $this->belongsToMany(User::class, 'conversation_user')
                   ->withPivot(['created_at', 'updated_at'])
                   ->withTimestamps();
    }

    public function messages()
    {
        return $this->hasMany(Message::class)->latest();
    }

// This is NOT a relationship, it's an accessor
public function getOtherParticipantAttribute()
{
    return $this->participants->where('id', '!=', auth()->id())->first();
}



// Add this to easily access the latest message
public function latestMessage()
{
    return $this->hasOne(Message::class)->latestOfMany();
}
}