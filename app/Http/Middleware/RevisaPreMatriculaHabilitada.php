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
                if (config('settings.prematricula') == 0) {
                    abort(403, 'Periodo de prematrícula no está dentro de las fechas establecidas');
                }
            }

            if (config('settings.validacion_matricula') == 0) {
                abort(403, 'Periodo de prematrícula no está dentro de las fechas establecidas');
            }
        }
        return $next($request);
    }
}
