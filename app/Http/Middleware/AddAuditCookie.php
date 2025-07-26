<?php

namespace App\Http\Middleware;

use Closure;
use Faker\Provider\Uuid;

class AddAuditCookie
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        return $next($request);
        $response = new \Illuminate\Http\Response('laravel_device_new');

        if(get_class($next($request)) === 'Symfony\Component\HttpFoundation\BinaryFileResponse'){
            return $next($request);
        }
        if (!!$request->cookie('laravel_device_new')) {
            return $next($request);
        }
        $response = $next($request);

        return $response->withCookie(cookie()->forever('laravel_device_new', Uuid::uuid()));
    }
}
