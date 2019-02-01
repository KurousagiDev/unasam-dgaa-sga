<?php

namespace App\Http\Middleware;

use Closure;

class RevisaPreMatriculaHabilitada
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
        if (user()->esConsultas()) {
            return abort(403);
        }
        if (!user()->administrador()) {
            if (guard() == 'alumno') {
                if (!in_array(user()->Escuela, ['01','03','04','05','06', '07', '08', '25', '02', '35', '12','14', '13', '15', '09', '16', '11', '10', '36'])) {
                    abort(403, 'El ciclo de nivelación no ha sido confirmado por su consejo de facultad');
                }
            }
        }
        return $next($request);
    }
}
