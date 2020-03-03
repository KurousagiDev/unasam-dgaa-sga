<?php

namespace App\Http\Middleware;

use Closure;

class RevisaPreMatriculaHabilitada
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
            if (guard() == 'alumno') {
                if (config('settings.matricula') == 0) {
                    abort(403, 'Periodo de prematrícula finalizado');
                }
            }

            if (config('settings.validacion_matricula') == 0) {
                abort(403, 'Periodo de prematrícula finalizado');
            }
        }
        return $next($request);
    }
}
