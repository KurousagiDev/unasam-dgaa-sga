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
           // abort(403, 'Se están procesando las notas del semestre 2018-2. La matrícula del semestre 2019-0 comenzará en breve...');
        }
        return $next($request);
    }
}
