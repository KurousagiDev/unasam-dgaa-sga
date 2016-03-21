<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \Closure $next
     * @param  array|null $guards
     * @return mixed
     */
    public function handle($request, Closure $next, ...$guards)
    {
        $counter = 0;
        foreach ($guards as $guard) {
            if (Auth::guard($guard)->guest()) {
                $counter++;
            }
        }
        if ($counter == count($guards)) {
            if (Auth::guard($guard)->check()) {
                return redirect('/');
            }
        }


        return $next($request);
    }
}
