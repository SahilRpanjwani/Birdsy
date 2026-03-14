<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

class PostInteractionNotification extends Notification
{
    protected $action;
    protected $actor;
    protected $tweetId;

    public function __construct($action, $actor, $tweetId)
    {
        $this->action = $action;
        $this->actor = $actor;
        $this->tweetId = $tweetId;
    }

    // Send notification to database
    public function via($notifiable)
    {
        return ['database'];
    }

    // What data is stored
    public function toDatabase($notifiable)
    {
        return [
            'message' => "{$this->actor->name} {$this->action} your tweet.",
            'actor_id' => $this->actor->id,
            'tweet_id' => $this->tweetId,
        ];
    }
}
