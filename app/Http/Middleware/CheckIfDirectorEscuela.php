<?php

namespace App\Http\Middleware;

use Closure;

class CheckIfDirectorEscuela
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
        if (guard() != 'admin') {
            abort(403);
        }
        /*
         * TODO
         *
         * Normamlizar permisos
         */
        if (user()->administrador() || user()->roles->contains('codigo', 'consultas') || user()->roles->contains('codigo', 'coordinador') || user()->roles->contains('codigo', 'silabus')) {
            return $next($request);
        }
        if (user()->esDirectorEscuela()) {
            return $next($request);
        }

        abort(403);
    }
}
