<?php

namespace App\Http\Middleware;

use Closure;

class EsPersonalBienestar
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \Closure $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if (user()->administrador()) {
            return $next($request);
        }
        if (user()->roles->contains('id', '1')) {
            return $next($request);
        }
        if (user()->roles->contains('id', '106')) {
            return $next($request);
        }

        return abort(403);
    }
}
