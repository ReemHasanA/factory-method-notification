<?php

namespace Type;

use Notification;

class Push implements Notification 
{
    protected $token;
    protected $message;
    public function __construct($user, $message)
    {
        $this->token = $user->token;
        $this->message = $message;
    }

    public function to()
    {
        $token = $this->token;
        return $token;
    }

    public function notify()
    {
        // handle push notification
    }
}
