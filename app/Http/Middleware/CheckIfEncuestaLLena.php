<?php

namespace App\Http\Middleware;

use App\Alumno;
use App\CargaLectiva;
use App\Curricula;
use App\Lectura;
use App\Models\Alumno\Matricula;
use App\Models\Evaluacion\Emprendedor;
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
            if (Lectura::where('usuario_id', user()->getId())->where('anuncio_id', 3)->get()->isEmpty()) {
                return redirect(route('encuesta.index'));
            }
        }
        if (guard() == 'admin') {
            return $next($request);
            if (Encuesta::where('user', user()->id)->get()->isEmpty() && user()->esDirectorEscuela()) {
                return redirect(route('encuesta.index'));
            }
        }
        if (guard() == 'alumno') {
            if (Lectura::where('usuario_id', user()->getId())->where('anuncio_id', 3)->get()->isEmpty()) {
                return redirect(route('encuesta.index'));
            }
        }
        return $next($request);
    }
}

