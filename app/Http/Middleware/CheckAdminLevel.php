<?php

namespace App\Http\Middleware;

use Auth;
use Session;
use Closure;

class CheckAdminLevel
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \Closure $next
     * @param $nivel
     * @return mixed
     */
    public function handle($request, Closure $next, ...$nivel)
    {
        if (guard() == 'admin') {
            if (in_array(user()->Nivelito, $nivel)) {
                return $next($request);
            } else {
                abort(403);
            }
        }
        return $next($request);
    }
}
