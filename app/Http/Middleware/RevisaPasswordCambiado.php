<?php

namespace App\Http\Middleware;

use Closure;

class RevisaPasswordCambiado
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

        if (guard() == 'docente') {
            // Revisar si el password no ha sido cambiado
            
            if (!user()->password_seguro){
                return redirect()->route('trabajador.password.inseguro', [user()->getId()]);
            }

            if (!user()->password_cambiado) {
                return redirect()->route('auth.password.reset_user_new', [user()->getId()]);
            }
        }
        return $next($request);
    }
}
