<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\DatabaseMessage;

class RetweetNotification extends Notification
{
    protected $retweeter;
    protected $tweet;

    public function __construct($retweeter, $tweet)
    {
        $this->retweeter = $retweeter;
        $this->tweet = $tweet;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'message' => "{$this->retweeter->name} retweeted your tweet!",
            'tweet_id' => $this->tweet->id
        ];
    }
}
