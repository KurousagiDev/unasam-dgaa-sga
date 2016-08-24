<?php

namespace App\Http\Middleware;

use App\Curso;
use App\Docente;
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
        if (guard() == 'docente') {
            return $next($request);
            if (Encuesta::where('user', user()->Trabajador)->get()->isEmpty()) {
                return redirect(route('encuesta.index'));
            }
        }
        if (guard() == 'admin') {
            return $next($request);
            if (Encuesta::where('user', user()->id)->get()->isEmpty()) {
                return redirect(route('encuesta.index'));
            }
        }
        if (guard() == 'alumno') {
            if (in_array(user()->escuela->facultad->id, [11])) {
                if (Encuesta::where('user', user()->getId())->get()->isEmpty()) {
                    return redirect(route('encuesta.index'));
                }
            }
        }
        return $next($request);
    }
}
