<?php

namespace App\Http\Middleware;

use Closure;

class EsAdministradorSistema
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
        if (!user()->roles->contains('id', '100')) {
            return abort(403);
        }
        return $next($request);
    }
}
