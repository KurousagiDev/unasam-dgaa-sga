<?php

namespace App\Http\Middleware;

use App\Alumno;
use App\CargaLectiva;
use App\Curricula;
use App\Models\Alumno\Matricula;
use App\Models\Evaluacion\Progreso;
use App\Rendimiento;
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
            if (Encuesta::where('user', user()->getId())->get()->isEmpty()) {
                $horas = CargaLectiva::where('Trabajador', user()->getId())->whereIn('Ambiente', ['B300', 'B301'])
                    ->where('Semestre', config('settings.semestre'))->count();

                if ($horas != 0) {
                    return redirect(route('encuesta.index'));
                }
            }
        }
        if (guard() == 'admin') {
            return $next($request);
            if (Encuesta::where('user', user()->id)->get()->isEmpty() && user()->esDirectorEscuela()) {
                return redirect(route('encuesta.index'));
            }
        }//

        if (guard() == 'alumno') {
            if (Encuesta::where('user', user()->getId())->get()->isEmpty()) {
                $suma = DB::connection('sqlsrv')->select("SELECT SUM(CASE WHEN C.TipoCurso ='O' THEN C.NumeroCreditos END) AS 'obligatorios',
                        SUM(CASE WHEN C.TipoCurso ='E' THEN C.NumeroCreditos END) AS 'electivos' FROM Curso C
                        INNER JOIN Rendimiento R ON C.Curso = R.Curso AND C.Escuela = R.Escuela AND C.Curricula = R.Curricula
                        WHERE R.Alumno = ? AND R.Escuela = ? AND R.Curricula = ? AND (R.TipoAprobado = ? OR R.TipoAprobado = ?) AND R.Promedio > ?", [
                    user()->alumno, user()->Escuela, user()->Curricula, 'M', 'E', 10
                ])[0];

                $curricula = Curricula::where('Escuela', user()->Escuela)->where('Curricula', user()->Curricula)->first();

                if ($suma->obligatorios >= $curricula->CreditosMinimosObligatorios && $suma->electivos >= $curricula->CreditosMinimosElectivos) {
                    return redirect(route('encuesta.index'));
                }

            }
            /*
                 if (Matricula::where('alumno_id', user()->id)->get()->isEmpty()) {
                //     return redirect(route('alumno.verificacion.create', user()->id));
                 }
     */

        }
        return $next($request);
    }
}

