<?php

namespace App\Http\Middleware\Escuela;

use Closure;

class RevisaHorarioHabilitado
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
            if (!user()->puede_llenar_horarios) {
                if ($request->wantsJson()) {
                    return response(['mensaje' => 'La programación de horarios no está dentro de las fechas establecidas - A partir del 05/09/2019 12:00pm'], 403);
                }
                return abort(403, 'La programación de horarios no está dentro de las fechas establecidas - A partir del 05/09/2019 12:00pm');            }
            // if(!user()->escuelas->contains('id', '16'))
            //    return response(['mensaje' => 'La programación de horarios no está dentro de las fechas establecidas'],403);
        }
        return $next($request);
    }
}
