<?php

// app/Notifications/LikeNotification.php
namespace App\Notifications;

use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\DatabaseMessage;

class LikeNotification extends Notification
{
    protected $liker;
    protected $tweet;

    public function __construct($liker, $tweet)
    {
        $this->liker = $liker;
        $this->tweet = $tweet;
    }

    public function via($notifiable)
    {
        return ['database']; // Save in DB
    }

    public function toDatabase($notifiable)
    {
        return [
            'message' => "{$this->liker->name} liked your tweet!",
            'tweet_id' => $this->tweet->id
        ];
    }
}
