<?php

use Illuminate\Contracts\Auth\Factory as AuthFactory;
use Illuminate\Support\Facades\Session;

if (!function_exists('user')) {
    /**
     * Get the current user
     *
     * @return mixed
     */
    function user()
    {
        return app(AuthFactory::class)->guard(Session::get('guard'))->user();
    }
}

if (!function_exists('guard')) {
    /**
     * Returns the current guard name
     *
     * @return mixed
     */
    function guard()
    {
        return Session::get('guard');
    }
}

if (!function_exists('notifications')) {
    /**
     * Get the notifications for current user
     *
     * @return mixed
     */
    function notifications($size)
    {
        return Notifynder::entity(get_class(user()))->getNotRead(user()->getId(), $size);
    }
}
function utf8_encode($t)
{
    return $t;
}

function utf8_decode($t)
{
    return $t;
}