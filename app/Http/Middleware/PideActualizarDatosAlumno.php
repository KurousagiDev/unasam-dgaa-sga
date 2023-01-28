<?php

namespace App\Http\Middleware;

use Closure;

class PideActualizarDatosAlumno
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if (guard() == 'alumno') {
            if (!user()->actualizado) {
                return redirect(route('alumno.actualizar_datos.create', user()));
            }
        }
        return $next($request);
    }
}
