<?php

namespace App\Http\Middleware;

use DB;
use Closure;

class CheckIfDniSubido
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
            return $next($request);
        }
        if (guard() == 'admin') {
            return $next($request);
        }//

        if (guard() == 'alumno') {
            if (user()->dnis()->count() < 1) {
                return redirect(route('alumno.edit', user()))->with('error', 'Necesitas actualizar tu DNI y otros datos antes de poder matricularte');;
            }
        }
        return $next($request);
    }
}
