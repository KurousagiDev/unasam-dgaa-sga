<?php

namespace App\Http\Middleware;

use Closure;
use Uuid;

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
        //dd('A');
        $response = new \Illuminate\Http\Response('Hello World');
        
        if(!!$request->cookie('laravel_device')){
            return $next($request);
        }
        (cookie()->forever('laravel_device', 'Uuid::generate()->string'));
        return $next($request);
    }
}
