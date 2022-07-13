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

        if(get_class($next($request)) === 'Symfony\Component\HttpFoundation\BinaryFileResponse'){
            return $next($request);
        }
        if (!!$request->cookie('laravel_device')) {
        }
        $response = $next($request);

        $response->headers->set('Access-Control-Allow-Origin', '*');
        $response->headers->set('Access-Control-Allow-Methods', 'POST, GET, OPTIONS, PUT, DELETE');
        $response->headers->set('Access-Control-Allow-Headers', 'Content-Type, Accept, Authorization, X-Requested-With, Application');
        return $response->withCookie(cookie()->forever('laravel_device', Uuid::uuid()));
    }
}
