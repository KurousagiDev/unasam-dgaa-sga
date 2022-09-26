<?php

namespace App\Http\Middleware;

use App\Lectura;
use Evaluacion\Models\ActualizacionDatos;
use Evaluacion\Models\FichaDocente;
use Evaluacion\Models\RenovacionDatosMoviles;
use DB;
use App\Encuesta;
use Closure;
use Evaluacion\Models\ActualizacionPerfil;
use Evaluacion\Models\FeRetornoClases;
use Evaluacion\Models\SeguimientoEstudiante;
use Evaluacion\Models\SeguimientoIngresante;
use Evaluacion\Models\ServicioEducativoAlumno;
use Evaluacion\Models\ServicioEducativoDocente;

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
        if (guard() == 'docente') {

            if (Lectura::where('usuario_id', user()->getId())->where('anuncio_id', 30)->get()->isEmpty()) {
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
            if (user()->esDirectorEscuela() || user()->esDirectorDepartamento()) {
                if (Lectura::where('usuario_id', user()->getId())->where('anuncio_id', 24)->get()->isEmpty()) {
                    return redirect(route('encuesta.index'));
                }
            }
            return $next($request);
        }
        if (guard() == 'alumno') {

            if (ActualizacionPerfil::where('usuario_id', user()->getId())->where('usuario_type', get_class(user()))->get()->isEmpty()) {
                return redirect(route('evaluaciones.actualizacion_perfil.create'));
            }

            if (user()->encuestable) {
                if (user()->dnis()->count() === 0) {
                    return redirect(route('alumno.edit', user()->getId()));
                }
            }


            if (user()->Activo && !in_array(user()->proceso_ingreso, ['2021-2', '2022-1'])) {
                if (SeguimientoEstudiante::where('encuestado_id', user()->getId())->where('encuestado_type', get_class(user()))->get()->isEmpty()) {
                    return redirect('/evaluaciones/seguimiento/estudiantes');
                }

                /* if (Lectura::where('usuario_id', user()->getId())->where('anuncio_id', 30)->get()->isEmpty()) {
                    return redirect(route('encuesta.index'));
                }*/
            }
            
            if (user()->Activo && in_array(user()->proceso_ingreso, ['2021-2', '2022-1'])) {
                if (SeguimientoIngresante::where('encuestado_id', user()->getId())->where('encuestado_type', get_class(user()))->get()->isEmpty()) {
                    return redirect('/evaluaciones/seguimiento/ingresantes');
                }
            }
            /*
            if (FeRetornoClases::where('encuestado_id', user()->getId())->where('encuestado_type', get_class(user()))->get()->isEmpty()) {
                return redirect('/evaluaciones/fe_retorno_clases/create');
            }*/
        }
        return $next($request);
    }
}
