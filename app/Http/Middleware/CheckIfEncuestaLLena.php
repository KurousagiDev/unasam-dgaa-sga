<?php

namespace App\Http\Middleware;

use App\Alumno;
use App\CargaLectiva;
use App\Curricula;
use App\Lectura;
use App\Models\Alumno\Matricula;
use App\Models\Alumno\Respuesta;
use App\Models\Evaluacion\Emprendedor;
use App\Models\Evaluacion\NecesidadCapacitacion;
use App\Models\Evaluacion\Progreso;
use App\Models\Evaluacion\TecnologiaDigital;
use App\Models\Tutoria\Ficha;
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

            if (NecesidadCapacitacion::where('usuario_id', user()->getId())->where('usuario_type', get_class(user()))->get()->isEmpty()) {
                return redirect(route('evaluaciones.necesidades_capacitacion.index'));
            }
/*
            if (user()->cursoprogramado(config('settings.semestre'))->count() > 0) {
                if (Lectura::where('usuario_id', user()->getId())->where('anuncio_id', 11)->get()->isEmpty()) {
                    return redirect(route('encuesta.index'));
                }
            }*/
            return $next($request);
        }
        if (guard() == 'admin') {
            return $next($request);
            if (Encuesta::where('user', user()->id)->get()->isEmpty() && user()->esDirectorEscuela()) {
                return redirect(route('encuesta.index'));
            }
        }
        if (guard() == 'alumno') {
            /*
            $respuestas = Respuesta::where('alumno_id', user()->getId())->where('semestre', '2019-2')->count();
            if ($respuestas < 1 && user()->escuela->id == 9) {
                return redirect(route('alumno.sondeo.create', user()->getId()));
            }
*/
            /*  $respuestas = Respuesta::where('alumno_id', user()->getId())->where('semestre', '2019-1')->count();
              if ($respuestas < 1 && user()->escuela->id == 9) {
                  return redirect(route('alumno.sondeo.create', user()->getId()));
              }
            */

            /*if(user()->dnis()->where('revisado', false)->orWhere('validado', true)->count() > 0){
                return $next($request);
            }
            return redirect(route('alumno.edit', user()->getId()));*/
           /* if (Lectura::where('usuario_id', user()->getId())->where('anuncio_id', 11)->get()->isEmpty()) {
                return redirect(route('encuesta.index'));
            }
           */
            if (TecnologiaDigital::where('usuario_id', user()->getId())->where('actualizado', true)->where('usuario_type', get_class(user()))->get()->isEmpty()) {
                return redirect(route('evaluaciones.tecnologias.index'));
            }
        }
        return $next($request);
    }
}

