<?php

namespace App\Http\Middleware;

use Closure;

class RevisaPreMatriculaHabilitada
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
        if (user()->esConsultas()) {
            return abort(403);
        }
        if (!user()->administrador()) {
            if (guard() == 'alumno') {

                if (in_array(user()->getId(), ['092.1604.368', '112.1604.433', '102.1604.441', '121.1803.572'])) {
                    return $next($request);
                }
                if (!in_array(user()->Escuela, ['01', '03'])) {
                    abort(403, 'La matricula ha terminado');
                }
                if (config('settings.matricula') == 0) {
                    abort(403, 'Periodo de matrícula finalizado');
                }
                //   '092.1604.368', '061.1016.101', '112.1604.433', '121.1803.572', '102.1604.441'
                /*asdasd
                if (in_array(user()->getId(), ['181.2806.058', '181.2806.043', '181.2806.056', '181.2806.070', '181.2806.068', '181.2806.053', '181.2806.031', '181.2806.069', '181.2806.042',
                    '181.2806.008', '181.2806.028', '171.2806.038', '171.2806.042', '181.2806.067', '181.2806.048', '181.2904.029', '181.2904.019', '181.2904.002', '181.2904.010'])) {
                    return $next($request);
                }

                if (!in_array(user()->Escuela, ['01', '03', '04', '05', '06', '07', '08', '25', '02', '35', '12', '14', '13', '15', '09', '16', '11', '10', '36'])) {
                    abort(403, 'El ciclo de nivelación no ha sido confirmado por su consejo de facultad');
                }
                 */

            }
            if (config('settings.validacion_matricula') == 0) {
                abort(403, 'Periodo de matrícula finalizado');
            }
        }
        return $next($request);
    }
}
