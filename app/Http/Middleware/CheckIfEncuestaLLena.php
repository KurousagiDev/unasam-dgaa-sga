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
            $cursos = user()->rendimientos()->where('Promedio', '>', '10')->pluck('Curso');
            $aprobados = Curso::where('Escuela', user()->Escuela)->where('Curricula', user()->Curricula)
                ->whereNotIn('Curso', $cursos)->sum('NumeroCreditos');
            dd($aprobados);
            if ($aprobados < 120) {
                return $next($request);
            }
            if (Encuesta::where('user', user()->getId())->get()->isEmpty()) {
                return redirect(route('encuesta.index'));
            }
        }
        return $next($request);
    }
}
