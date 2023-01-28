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

        if (user()->administrador()) {
            return $next($request);
        }
        if (user()->esConsultas()) {
            return abort(403);
        }
        $alumno = $request->route('alumno');

        if (!isset($alumno)) {
            return abort(403);
        }
        $procesos = $alumno->escuela->procesos()->wherePivot('permitido', '1')->wherePivot('semestre_id', config('settings.semestre'))
            ->wherePivot('proceso_id', config('settings.proceso_matricula_id'))->count();

        if (guard() == 'alumno') {
            if (config('settings.matricula') == 0) {
                if ($request->wantsJson()) {
                    return response([
                        'message' => 'La matrícula en esta escuela no está en las fechas permitidas para alumnos.'
                    ], 403);
                }
                return abort(403, 'La matrícula en esta escuela no está en las fechas permitidas para alumnos. Error 0x01');
            }
            if ($procesos > 0) {
                return $next($request);
            }
            return abort(403, 'La matrícula en esta escuela no está en las fechas permitidas para alumnos. Error 0x02');
        }
        if (guard() == 'admin') {
            if (config('settings.matricula') == 0) {
                return abort(403, 'La matrícula en esta escuela no está en las fechas permitidas. Error 0x03');
            }
            if (!user()->puede_matricular) {
                if ($request->wantsJson()) {
                    return response(['mensaje' => 'La matrícula en esta escuela no está en las fechas permitidas. Error 0x05'], 403);
                }
            }
            return $next($request);
        }
        return abort(403, 'La matrícula en esta escuela no está en las fechas permitidas. Error 0x04');
    }
}
