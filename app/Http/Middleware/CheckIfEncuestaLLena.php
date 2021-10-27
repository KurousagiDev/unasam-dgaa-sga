<?php

namespace App\Http\Middleware;

use App\Lectura;
use Evaluacion\Models\ActualizacionDatos;
use Evaluacion\Models\FichaDocente;
use Evaluacion\Models\RenovacionDatosMoviles;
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
            if (Lectura::where('usuario_id', user()->getId())->where('anuncio_id', 17)->get()->isEmpty()) {
                return redirect(route('encuesta.index'));
            }
            if (RenovacionDatosMoviles::where('usuario_id', user()->getId())->where('usuario_type', get_class(user()))->get()->isEmpty()) {
                return redirect(route('evaluaciones.renovacion_datos_moviles.create'));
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
            if(user()->pronabec == 1){
                if (Lectura::where('usuario_id', user()->getId())->where('anuncio_id', 18)->get()->isEmpty()) {
                    return redirect(route('encuesta.index'));
                }
            }
            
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
