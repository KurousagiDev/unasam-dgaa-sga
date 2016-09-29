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
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
      //  dd($request->route()->getName());

        foreach (user()->roles as $rol) {
            if ($rol->hasAccess($request->route()->getName())) {
                return $next($request);
                break;
            }
        }
        abort(403);
    }
}
