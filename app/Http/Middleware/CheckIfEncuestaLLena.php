<?php

namespace App\Http\Middleware;

use App\Alumno;
use App\Models\Alumno\Matricula;
use App\Models\Evaluacion\Progreso;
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
        //dd('docente');
        if (guard() == 'docente') {
            /* if (Progreso::where('usuario_id', user()->getId())->get()->isEmpty()) {
                 return redirect(route('evaluaciones.progreso.create', ['evaluacion' => '1']));
             }*/
            if (Encuesta::where('user', user()->getId())->get()->isEmpty()) {
                return redirect(route('encuesta.index'));
            }
        }
        if (guard() == 'admin') {
            if (Encuesta::where('user', user()->id)->get()->isEmpty() && user()->esDirectorEscuela()) {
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

            $curricula = Curricula::where('Escuela', $alumno->Escuela)->where('Curricula', $alumno->Curricula)->first();
            if ($suma->obligatorios >= $curricula->CreditosMinimosObligatorios && $suma->electivos >= $curricula->CreditosMinimosElectivos) {
                if (Encuesta::where('user', user()->getId())->get()->isEmpty()) {
                    return redirect(route('encuesta.index'));
                }
            }
            if (Encuesta::where('user', user()->getId())->get()->isEmpty()) {
                return redirect(route('encuesta.index'));
            }
            */
            $alumno = Alumno::where('alumno', user()->getId())->first();
            /*
                        if (in_array($alumno->Escuela, ['25', '03', '09', '08'])) {
                            if (Respuesta::where('alumno_id', $alumno->id)->count() == 0) {
                                return redirect(route('alumno.sondeo.create', $alumno));
                            }

                        }
            */
            if (Matricula::where('alumno_id', user()->id)->get()->isEmpty()) {
                return redirect(route('alumno.verificacion.create', user()->id));
            }


        }
        return $next($request);
    }
}
