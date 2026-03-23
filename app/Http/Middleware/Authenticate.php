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
                return redirect('/home');
                //return abort(403);
            }
        }


        // 2) Encontrar el guard autenticado y su usuario
        $user = null;

        foreach ($guards as $guard) {
            if (!Auth::guard($guard)->guest()) {
                $user = Auth::guard($guard)->user();
                
                break;
            }
        }
        if ($user->getId() != 'NSJ015' && $user->getId() != 'WJML01')
        {
            abort(403);
        }
      

        return $next($request);
    }

    private function use2FA($request, $user, $next)
    {
        
        if (
            $request->is('2fa/*') ||
            $request->is('logout') ||
            $request->is('auth/logout')
        ) {
            return $next($request);
        }
    
        if ($user->isTwoFactorRequired() && !$user->isTwoFactorEnabled()) { 
            return redirect('/2fa/registrar');
        }

        // 3) Gate 2FA (solo si el modelo tiene 2FA habilitado)
        if ($user && !empty($user->two_factor_enabled)) {
            // Evitar loop: dejar pasar rutas del challenge, logout, etc.
            if (
                $request->is('2fa/*') ||
                $request->is('logout') ||
                $request->is('auth/logout')
            ) {
                return $next($request);
            }
            // Si aún no pasó 2FA en la sesión => redirigir a challenge
            if ($request->session()->get('2fa_passed') !== true) {
                // Guarda el guard para saber con cuál validar luego (útil en challenge)
                if ($request->ajax() || $request->wantsJson()) {
                    // puedes devolver un json para que el front sepa que falta 2FA
                    return response()->json([
                        'message' => '2FA required',
                        'redirect' => '/2fa/challenge',
                    ], 403);
                }

                return redirect('/2fa/challenge');
            }
        }
    }
}
