<?php

namespace App\Http\Controllers;

use App\Escuela;
use App\Formula;
use App\Silabo;
use DB;
use Illuminate\Http\Request;

use App\Http\Requests;

class ReporteEscuelaController extends Controller
{
    public function terceravez(Request $request)
    {
        if ($request->wantsJson() || $request->ajax()) {
            $alumnos = DB::connection('sqlsrv')->select('SELECT DISTINCT R.Alumno AS "alumno", A.NombreCompleto AS "nombres",
R.Curso AS "codigo_curso", C.Nombre AS "curso", COUNT(Semestre) AS "veces", E.Descripcion, R.Curricula, R.Sede
FROM Rendimiento R
INNER JOIN Alumno A ON A.Alumno = R.Alumno
INNER JOIN Escuela E ON R.Escuela = E.Escuela
INNER JOIN Curso C ON R.Curso = C.Curso AND R.Escuela = C.Escuela AND R.Curricula = C.Curricula
WHERE R.Semestre > ? AND R.Promedio < 11 AND R.Escuela = ?
GROUP BY A.NombreCompleto, R.Alumno, R.Curso, C.Nombre, R.Escuela, E.Descripcion, R.Curricula, R.Sede
HAVING COUNT(Semestre) >= 3
ORDER BY E.Descripcion, A.NombreCompleto', ['2015-1', sprintf("%02d", $request->get('escuela'))]);

            array_map(function ($alumno) {
                $alumno->nombres = utf8_encode($alumno->nombres);
                $alumno->curso = utf8_encode($alumno->curso);
                return $alumno;
            }, $alumnos);

            return response([
                'alumnos' => $alumnos
            ], 200);
        }
        return view('pages.reportes.veces.tercera')->withEscuelas(user()->escuelas);
    }

    public function silabo(Escuela $escuela)
    {
        $silabos = Silabo::where('semestre', config('settings')->semestre)->where('escuela_id', $escuela->id)->get();

        return view('pages.reportes.silabo', compact('silabos', 'escuela'));
    }

    public function formula(Escuela $escuela)
    {
        $formulas = Formula::where('semestre', config('settings')->semestre)->where('escuela_id', $escuela->id)->get();

        return view('pages.reportes.formula', compact('formulas'));
    }
}
