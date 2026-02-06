<?php

namespace Type;

use Exception;
use Notification;

class Email implements Notification 
{
    protected $email;
    protected $message;
    public function __construct($user, $message)
    {
        $this->email = $user->email;
        $this->message = $message;
    }

    public function to()
    {
        $email = $this->email;
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return new Exception("not valid email");
        }
        return $email;
    }

    public function notify()
    {
        mail($this->to(), "email notification", $this->message);
    }
}
