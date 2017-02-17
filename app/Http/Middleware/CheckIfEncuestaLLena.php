<?php

namespace App\Http\Middleware;

use App\Curso;
use DB;
use App\Encuesta;
use Closure;

class CheckIfEncuestaLlena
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
        if (guard() == 'docente') {
            return $next($request);
            if (Encuesta::where('user', user()->Trabajador)->get()->isEmpty()) {
                return redirect(route('encuesta.index'));
            }
        }
        if (guard() == 'admin') {
            return $next($request);
            if (Encuesta::where('user', user()->id)->get()->isEmpty()) {
                return redirect(route('encuesta.index'));
            }
        }//

        if (guard() == 'alumno') {

            if (Encuesta::where('user', user()->getId())->get()->isEmpty()) {
                return redirect(route('encuesta.index'));
            }

            $suma = DB::connection('sqlsrv')->select("SELECT SUM(NumeroCreditos) AS suma FROM Curso C INNER JOIN Rendimiento R ON C.Curso = R.Curso AND C.Escuela = R.Escuela AND C.Curricula = R.Curricula
        WHERE R.Alumno = ? AND R.Escuela = ? AND R.TipoAprobado = ? AND R.Promedio > ?", [
                user()->alumno, user()->Escuela, 'M', 10
            ])[0]->suma;
            if ($suma >= 100) {
                if (Encuesta::where('user', user()->getId())->get()->isEmpty()) {
                    return redirect(route('encuesta.index'));
                }
            }
        }
        return $next($request);
    }
}
