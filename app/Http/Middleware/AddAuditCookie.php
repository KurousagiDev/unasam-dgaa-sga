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
        $response = new \Illuminate\Http\Response('laravel_device');
        
        if(!!$request->cookie('laravel_device')){
            return $next($request);
        }
        
        return $next($request)->withCookie(cookie()->forever('laravel_device', Uuid::uuid()));
    }
}
