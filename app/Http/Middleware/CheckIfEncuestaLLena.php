<?php

namespace App\Http\Middleware;

use App\Alumno;
use App\CargaLectiva;
use App\Curricula;
use App\Lectura;
use App\Models\Alumno\Matricula;
use App\Models\Alumno\Respuesta;
use App\Models\Evaluacion\ActualizacionDatos;
use App\Models\Evaluacion\Emprendedor;
use App\Models\Evaluacion\EntregaDatosMoviles;
use App\Models\Evaluacion\FichaDocente;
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

            if (FichaDocente::where('usuario_id', user()->getId())->where('usuario_type', get_class(user()))->get()->isEmpty()) {
                return redirect(route('evaluaciones.ficha_docente.index'));
            }
            if (ActualizacionDatos::where('usuario_id', user()->getId())->where('usuario_type', get_class(user()))->get()->isEmpty()) {
                return redirect(route('evaluaciones.actualizacion_datos.create'));
            }
            if (Lectura::where('usuario_id', user()->getId())->where('anuncio_id', 14)->get()->isEmpty()) {
                return redirect(route('encuesta.index'));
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
            if (EntregaDatosMoviles::where('usuario_id', user()->getId())->where('usuario_type', get_class(user()))->get()->isEmpty()) {
                return redirect(route('evaluaciones.entrega_datos_moviles.create'));
            }
            }*/
            if (ActualizacionDatos::where('modificado', true)->where('usuario_id', user()->getId())->where('usuario_type', get_class(user()))->get()->isEmpty()) {
                return redirect(route('evaluaciones.actualizacion_datos.create'));
            }
            if (TecnologiaDigital::where('usuario_id', user()->getId())->where('usuario_type', get_class(user()))->get()->isEmpty()) {
                return redirect(route('evaluaciones.tecnologias.index'));
            }/*
            if (Lectura::where('usuario_id', user()->getId())->where('anuncio_id', 13)->get()->isEmpty()) {
                  return redirect(route('encuesta.index'));
            }*/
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
            if (ActualizacionDatos::where('usuario_id', user()->getId())->where('usuario_type', get_class(user()))->get()->isEmpty()) {
                return redirect(route('evaluaciones.actualizacion_datos.create'));
            }
        }
        return $next($request);
    }
}

