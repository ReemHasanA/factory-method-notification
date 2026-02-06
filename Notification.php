<?php

interface Notification
{
    public function to();
    public function notify();
}