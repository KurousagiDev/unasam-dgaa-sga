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

            if (Lectura::where('usuario_id', user()->getId())->where('anuncio_id', 60)->get()->isEmpty()) {
                return redirect(route('encuesta.index'));
            }
            return $next($request);
        }
        if (guard() == 'admin') {
            return $next($request);
        }
        if (guard() == 'alumno') {
            $ciclo = DB::connection('sqlsrv')
                ->table('sga.orden_merito')
                ->where('semestre', '2026-2')
                ->where('alumno_id', user()->getId())
                ->value('ciclo_actual_con_matriculados');

            if (in_array((int) $ciclo, [8, 9, 10])
                && Lectura::where('usuario_id', user()->getId())->where('anuncio_id', 67)->get()->isEmpty()) {
                return redirect(route('encuesta.index'));
            }
        }
        return $next($request);
    }
}
