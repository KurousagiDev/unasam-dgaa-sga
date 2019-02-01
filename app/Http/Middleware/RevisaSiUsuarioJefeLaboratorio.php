<?php

namespace App\Http\Middleware;

use Closure;

class RevisaSiUsuarioJefeLaboratorio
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
        if (guard() != 'admin') {
            abort(403, 'No tiene permiso para acceder a este módulo');
        }
        if (user()->administrador()) {
            return $next($request);
        }
        if (user()->esJefeLaboratorio() || user()->esCoordinadorNivelacion()) {
            return $next($request);
        }
        abort(403, 'No tiene permiso para acceder a este módulo');
    }
}
