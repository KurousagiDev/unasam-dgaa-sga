<?php

namespace App\Http\Middleware\Escuela;

use Closure;

class RevisaMatriculaHabilitada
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
            return abort(403);
        }
        if (!user()->administrador()) {
            if (!user()->escuelas->contains('id', '16')) {
                return abort(403, 'Matrícula fuera de fecha.');
            }
        }
        return $next($request);
    }
}
