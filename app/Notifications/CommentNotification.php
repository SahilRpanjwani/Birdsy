<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\DatabaseMessage;

class CommentNotification extends Notification
{
    protected $commenter;
    protected $tweet;

    public function __construct($commenter, $tweet)
    {
        $this->commenter = $commenter;
        $this->tweet = $tweet;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'message' => "{$this->commenter->name} commented on your tweet!",
            'tweet_id' => $this->tweet->id
        ];
    }
}
