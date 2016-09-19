<?php

namespace App\Http\Middleware;
use Route;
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
        // dd(Route::getRoutes()->getNamesKeys());
        dd($request->route());
      //  $permiso = $request->route()->getNames();
      //  dd($permiso);
        foreach (user()->roles as $rol) {
            if ($rol->hasAccess('ficha.index')) {
                return $next($request);
                break;
            }
        }
        abort(403);
    }
}
