<?php

namespace App\Http\Middleware\Calidad;

use Closure;

class EsSistemaCalidad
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
        if (!user()->esSistemaCalidad()) {
            return abort(403);
        }

        return $next($request);
    }

    public function before($request, Closure $next)
    {
        if (user()->administrador()) {
            return $next($request);
        }

        return abort(403);
    }
}
