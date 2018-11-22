<?php

namespace App\Http\Middleware;

use App\Alumno;
use App\CargaLectiva;
use App\Curricula;
use App\Models\Alumno\Matricula;
use App\Models\Evaluacion\Progreso;
use App\Rendimiento;
use DB;
use App\Encuesta;
use Closure;

class CheckIfEncuestaLlena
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
        //dd('docente');
        if (guard() == 'docente') {
            if (user()->evaluaciones()->where('evaluacion_id',2)->get()->isEmpty()) {
                return redirect(route('evaluaciones.progreso.create', ['evaluacion'=>2]));
            }
        }
        if (guard() == 'admin') {
            return $next($request);
            if (Encuesta::where('user', user()->id)->get()->isEmpty() && user()->esDirectorEscuela()) {
                return redirect(route('encuesta.index'));
            }
        }

        if (guard() == 'alumno') {
            if (user()->evaluaciones()->where('evaluacion_id',2)->get()->isEmpty()) {
                return redirect(route('evaluaciones.progreso.create', ['evaluacion'=>2]));
            }
        }
        return $next($request);
    }
}

