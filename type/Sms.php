<?php

namespace Type;

use Exception;
use Notification;

class Sms implements Notification 
{
    protected $phone;
    protected $message;
    public function __construct($user, $message)
    {
        $this->phone = $user->phone;
        $this->message = $message;
    }

    public function to()
    {
        $phone = $this->phone;

        $pattern = "[0-9]{7,15}";
        if (!preg_match($phone, $pattern)) {
            return new Exception("not valid phone");
        }
        return $phone;
    }

    public function notify()
    {
        // handle sms message
    }
}
