<?php

namespace App\Http\Middleware;

use Closure;

class MatriculaMiddleware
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
        if (user()->esConsultas()) {
            abort(403, 'No tiene permiso para entrar a este módulo');
        }
        if (user()->administrador()) {
            return $next($request);
        }

        return $next($request);
    }
}
