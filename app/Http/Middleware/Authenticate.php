<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class Authenticate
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
            foreach ($guards as $guard) {
                Auth::guard($guard)->logout();
            }
            if ($request->ajax() || $request->wantsJson()) {
                return response('Unauthorized.', 401);
            } else {
                return redirect('/comunicado');
                //return abort(403);
            }
        }

        if ($this->notAnAllowedUser(user())){
            abort(401, 'Se están realizando tareas de mantenimiento. Por favor, intente nuevamente en unos minutos.');
        }
        
        return $next($request);
    }

    private function notAnAllowedUser($user)    
    {
        return false;
        $allowedUsers = [
            '49'
        ];
        return !in_array(user()->getId(), $allowedUsers);
    }
}
