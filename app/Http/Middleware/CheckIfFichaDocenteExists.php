<?php

namespace App\Http\Middleware;

use App\Docente;
use Closure;

class CheckIfFichaDocenteExists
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
            if (config('settings')->pedir_ficha) {
                if (Docente::where('trabajador', user()->Trabajador)->where('semestre', config('settings')->semestre)->get()->isEmpty()) {
                    return redirect(route('trabajador.docente.create', user()->Trabajador));
                }
            }
        }
        if (guard() == 'admin') {
            if (!user()->administrador() && !user()->esCoordinadorNivelacion()) {
                //abort(403, 'No puede acceder a este módulo');
            }
        }
        return $next($request);
    }
}
