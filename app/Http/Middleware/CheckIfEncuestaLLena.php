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
use App\Models\Evaluacion\RenovacionDatosMoviles;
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
            if (Lectura::where('usuario_id', user()->getId())->where('anuncio_id', 16)->get()->isEmpty()) {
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

            if (RenovacionDatosMoviles::where('usuario_id', user()->getId())->where('usuario_type', get_class(user()))->get()->isEmpty()) {
                return redirect(route('evaluaciones.renovacion_datos_moviles.create'));
            }

            if (ActualizacionDatos::where('usuario_id', user()->getId())->where('usuario_type', get_class(user()))->get()->isEmpty()) {
                return redirect(route('evaluaciones.actualizacion_datos.create'));
            }
        }
        return $next($request);
    }
}

