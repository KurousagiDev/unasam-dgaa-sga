<?php

namespace App\Http\Middleware;

use Closure;

class CheckPermissions
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \Closure $next
     * @param $permiso El nombre del permiso a revisar
     * @return mixed
     */
    public function handle($request, Closure $next, $permiso)
    {
        foreach (user()->roles as $rol) {
            if ($rol->hasAccess($permiso)) {
                return $next($request);
            }
        }
        abort(403);
    }
}
