<?php

namespace App\Http\Middleware\Departamento;

use Closure;

class RevisaCargaHabilitada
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
            if (!user()->puede_llenar_carga) {
                if ($request->wantsJson()) {
                    return response(['mensaje' => 'La programación de carga no está dentro de las fechas establecidas'], 403);
                }
                return abort(403, 'La programación de carga no está dentro de las fechas establecidas');
            }
        }
        return $next($request);
    }
}
