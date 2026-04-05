<?php

namespace App\Http\Middleware;

use DB;
use Closure;
use App\Lectura;
use App\Encuesta;
use Evaluacion\Models\FichaDocente;
use Evaluacion\Models\FeRetornoClases;
use Evaluacion\Models\OpinionSgaAlumno;
use Evaluacion\Models\OpinionSgaDocente;
use Evaluacion\Models\ActualizacionDatos;
use Evaluacion\Models\ActualizacionPerfil;
use Evaluacion\Models\SeguimientoEstudiante;
use Evaluacion\Models\SeguimientoIngresante;
use Evaluacion\Models\RenovacionDatosMoviles;
use Evaluacion\Models\ServicioEducativoAlumno;
use Evaluacion\Models\ServicioEducativoDocente;

class CheckIfEncuestaLlena {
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
            
            if (Lectura::where('usuario_id', user()->getId())->where('anuncio_id', 55)->get()->isEmpty()) {
                return redirect(route('encuesta.index'));
            }


            /* 
            $opinion = OpinionSgaDocente::where('trabajador_id', user()->getId())->first();
            if (!$opinion) {
                return redirect(route('evaluaciones.opinionsga.docentes.create'));
            }
            
            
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
             /*if (Lectura::where('usuario_id', user()->getId())->where('anuncio_id', 61)->get()->isEmpty()) {
                return redirect(route('encuesta.index'));
            }  

           
            if (user()->rendimientos(config('settings.semestre'))->count() > 0) {
                if (user()->fichas->where('semestre', config('settings.semestre'))->count() == 0){
                    return redirect(route('alumno.ficha.create', user()));
                }
            }
                */
            /** Evaluación académica */
         /*
            $cursos = user()->rendimientos('2024-1')->get();
            $cursos_con_encuesta = $cursos->whereLoose('Encuesta', 1);
            if ($cursos_con_encuesta->count() != $cursos->count()) {
               return redirect(route('alumno.encuesta.index', user()->getId()));
            }
*/
/*
            if (Lectura::where('usuario_id', user()->getId())->where('anuncio_id', 55)->get()->isEmpty()) {
                return redirect(route('encuesta.index'));
            }    
            if (Lectura::where('usuario_id', user()->getId())->where('anuncio_id', 56)->get()->isEmpty()) {
                return redirect(route('encuesta2.index'));
            }    
            
            $opinion = OpinionSgaAlumno::where('alumno_id', user()->getId())->first();
            if (!$opinion) {
                return redirect(route('evaluaciones.opinionsga.alumnos.create'));
            }*/

        }
        return $next($request);
    }
}
