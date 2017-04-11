<?php

namespace App\Http\Middleware;

use App\Alumno;
use App\Curricula;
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
            dd('docente');
          //  return $next($request);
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
         //   return $next($request);

            /*
            $suma = DB::connection('sqlsrv')->select("SELECT SUM(CASE WHEN C.TipoCurso ='O' THEN C.NumeroCreditos END) AS 'obligatorios',
SUM(CASE WHEN C.TipoCurso ='E' THEN C.NumeroCreditos END) AS 'electivos' FROM Curso C
                        INNER JOIN Rendimiento R ON C.Curso = R.Curso AND C.Escuela = R.Escuela AND C.Curricula = R.Curricula
                        WHERE R.Alumno = ? AND R.Escuela = ? AND (R.TipoAprobado = ? OR R.TipoAprobado = ?) AND R.Promedio > ?", [
                user()->alumno, user()->Escuela, 'M','E', 10
            ])[0];

            $alumno = Alumno::where('alumno', user()->getId())->first();
            $curricula = Curricula::where('Escuela', $alumno->Escuela)->where('Curricula', $alumno->Curricula)->first();
            if ($suma->obligatorios >= $curricula->CreditosMinimosObligatorios && $suma->electivos >= $curricula->CreditosMinimosElectivos) {
                if (Encuesta::where('user', user()->getId())->get()->isEmpty()) {
                    return redirect(route('encuesta.index'));
                }
            }*/
            if (Encuesta::where('user', user()->getId())->get()->isEmpty()) {
                return redirect(route('encuesta.index'));
            }
        }
        return $next($request);
    }
}
