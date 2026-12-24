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


if (!function_exists('auth')) {
    /**
     * Returns the current guard name
     *
     * @return mixed
     */

    function auth($guard = null)
    {
        if (is_null($guard)) {
            return app(AuthFactory::class)->guard(guard());
        } else {
            return app(AuthFactory::class)->guard($guard);
        }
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
if (!function_exists('semestre_actual')) {
    /**
     * Get the notifications for current user
     *
     * @return mixed
     */
    function semestre_actual()
    {
        return config('settings.semestre');
    }
}
if (!function_exists('semestre_adelanto')) {
    /**
     * Get the notifications for current user
     *
     * @return mixed
     */
    function semestre_adelanto()
    {
        return config('settings.semestre_adelanto') ?: config('settings.semestre');
    }
}
if (!function_exists('existe_semestre_adelanto')) {
    /**
     * Get the notifications for current user
     *
     * @return mixed
     */
    function existe_semestre_adelanto()
    {
        return semestre_actual() !== semestre_adelanto();
    }
}

if (!function_exists('encode')) {
    /**
     * Get the notifications for current user
     *
     * @return mixed
     */
    function encode($v)
    {
        return ($v);
    }
}

if (!function_exists('decode')) {
    /**
     * Get the notifications for current user
     *
     * @return mixed
     */
    function decode($v)
    {
        return ($v);
    }
}

if (!function_exists('color_curso')) {
    /**
     * Color de fondo de la paleta de cursos, según índice.
     *
     * @param int $indice
     * @return string
     */
    function color_curso($indice)
    {
        return \App\Support\ColoresCurso::fondo($indice);
    }
}

if (!function_exists('color_curso_fuente')) {
    /**
     * Color de texto o borde de la paleta de cursos, según índice.
     *
     * @param int $indice
     * @return string
     */
    function color_curso_fuente($indice)
    {
        return \App\Support\ColoresCurso::fuente($indice);
    }
}