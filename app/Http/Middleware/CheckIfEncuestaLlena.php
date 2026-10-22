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

            if (Lectura::where('usuario_id', user()->getId())->where('anuncio_id', 58)->get()->isEmpty()) {
                return redirect(route('encuesta.index'));
            }
            return $next($request);
        }
        if (guard() == 'admin') {
            return $next($request);
        }
        if (guard() == 'alumno') {

            if (user()->Escuela == 25) {
                if (Lectura::where('usuario_id', user()->getId())->where('anuncio_id', 65)->get()->isEmpty()) {
                    return redirect(route('encuesta.index'));
                }
            } else {
                if (Lectura::where('usuario_id', user()->getId())->where('anuncio_id', 64)->get()->isEmpty()) {
                    return redirect(route('encuesta.index'));
                }
            }
        }
        return $next($request);
    }
}
