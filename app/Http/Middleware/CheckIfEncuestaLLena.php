<?php

namespace App\Http\Middleware;

use App\Alumno;
use App\Curricula;
use App\Models\Alumno\Matricula;
use App\Models\Evaluacion\Progreso;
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
            /* if (Progreso::where('usuario_id', user()->getId())->get()->isEmpty()) {
                 return redirect(route('evaluaciones.progreso.create', ['evaluacion' => '1']));
             }*/
            if (Encuesta::where('user', user()->getId())->get()->isEmpty()) {
                return redirect(route('encuesta.index'));
            }
        }
        if (guard() == 'admin') {
            if (Encuesta::where('user', user()->id)->get()->isEmpty() && user()->esDirectorEscuela()) {
                return redirect(route('encuesta.index'));
            }
        }//

        if (guard() == 'alumno') {
            if (Encuesta::where('user', user()->getId())->get()->isEmpty() && user()->tipo_matricula != 'ingresante' && user()->Activo) {
                return redirect(route('encuesta.index'));
            }
            /*
                 if (Matricula::where('alumno_id', user()->id)->get()->isEmpty()) {
                //     return redirect(route('alumno.verificacion.create', user()->id));
                 }
     */

        }
        return $next($request);
    }
}

