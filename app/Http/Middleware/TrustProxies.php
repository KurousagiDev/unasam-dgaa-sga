<?php

namespace App\Http\Middleware;

use Closure;
use Symfony\Component\HttpFoundation\Request;

class TrustProxies
{
    public function handle($request, Closure $next)
    {
        Request::setTrustedProxies(
            ['192.168.2.238'],
            Request::HEADER_CLIENT_IP
            | Request::HEADER_CLIENT_HOST
            | Request::HEADER_CLIENT_PROTO
            | Request::HEADER_CLIENT_PORT
        );

        return $next($request);
    }
}
