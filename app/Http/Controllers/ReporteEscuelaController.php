<?php

namespace App\Http\Controllers;

use App\Escuela;
use App\Formula;
use App\Foto;
use App\Rendimiento;
use App\Silabo;
use App\Alumno;
use DB;
use Illuminate\Http\Request;

use App\Http\Requests;

class ReporteEscuelaController extends Controller
{
    public function desaprobados(Request $request)
    {
        if ($request->wantsJson() || $request->ajax()) {
            $veces = $request->has('veces') ? $request->get('veces') : 3;
            $escuela = $request->has('escuela') ? $request->get('escuela') : '25';

            $alumnos = $this->getAlumnosDesaprobadosVeces($escuela, $veces);

            array_map(function ($alumno) {
                $alumno->nombres = utf8_encode($alumno->nombres);
                $alumno->curso = utf8_encode($alumno->curso);
                return $alumno;
            }, $alumnos);

            return response([
                'alumnos' => $alumnos
            ], 200);
        }
        return view('pages.reportes.veces')->withEscuelas(user()->escuelas);
    }

    public function alumnos_escuela(Request $request)
    {
        if ($request->wantsJson() || $request->ajax()) {
            $escuela = $request->has('escuela') ? $request->get('escuela') : '25';

            $alumnos = $this->getAlumnos($escuela);

            array_map(function ($alumno) {
                $alumno['NombreCompleto'] = utf8_encode($alumno['NombreCompleto']);
                $alumno['Direccion'] = utf8_encode($alumno['Direccion']);
                return $alumno;
            }, $alumnos);

            return response([
                'alumnos' => $alumnos
            ], 200);
        }
        return view('pages.admin.fotos')->withEscuelas(user()->escuelas->load('facultad'));
    }

    public function fotos(Request $request)
    {
        if ($request->wantsJson() || $request->ajax()) {
            $escuela = $request->has('escuela') ? $request->get('escuela') : '25';
            $alumnos = $this->getAlumnosConFoto($escuela);
            return response([
                'alumnos' => $alumnos
            ], 200);
        }
        $semestres = Foto::select('semestre')->distinct()->lists('semestre');
        return view('pages.admin.fotos')->withEscuelas(user()->escuelas->load('facultad'))
            ->withSemestres($semestres);
    }

    public function fotos_general(Request $request)
    {
        $revisado = $request->has('revisado') ? $request->get('revisado') : '0';
        $correcto = $request->has('correcto') ? $request->get('correcto') : '0';
//->where('foto_correcta', $correcto)
        $alumnos = Foto::where('semestre', config('settings')->semestre)
            ->where('revisado', $revisado)
            ->with('alumno')->take(20)->get();

        $alumnos->map(function($alumno){
            $alumno->alumno->NombreCompleto = utf8_encode($alumno->alumno->NombreCompleto);
            $alumno->alumno->Direccion = utf8_encode($alumno->alumno->Direccion);
            return $alumno;
        });
        return view('pages.admin.fotos_general', compact('alumnos'));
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

    /**
     * Devuela la lista de alumnos que desaprobaron cursos un número de veces
     *
     * @param $escuela
     * @param $veces
     * @return mixed
     */
    private function getAlumnosDesaprobadosVeces($escuela, $veces)
    {
        return DB::connection('sqlsrv')->select('SELECT DISTINCT R.Alumno AS "alumno", A.NombreCompleto AS "nombres",
R.Curso AS "codigo_curso", C.Nombre AS "curso", COUNT(Semestre) AS "veces", E.Descripcion, R.Curricula, R.Sede
FROM Rendimiento R
INNER JOIN Alumno A ON A.Alumno = R.Alumno
INNER JOIN Escuela E ON R.Escuela = E.Escuela
INNER JOIN Curso C ON R.Curso = C.Curso AND R.Escuela = C.Escuela AND R.Curricula = C.Curricula
WHERE R.Semestre >= ? AND R.Promedio < 11 AND R.Escuela = ?
GROUP BY A.NombreCompleto, R.Alumno, R.Curso, C.Nombre, R.Escuela, E.Descripcion, R.Curricula, R.Sede
HAVING COUNT(Semestre) >= ?
ORDER BY E.Descripcion, A.NombreCompleto', ['2015-1', sprintf("%02d", $escuela), $veces]);
    }

    /**
     * @param $escuela
     * @param $veces
     * @return mixed
     */
    private function getAlumnos($escuela)
    {
        $alumnos = Rendimiento::where('Semestre', config('settings')->semestre)->where('Escuela', $escuela)
            ->select('Alumno')->distinct()->lists('Alumno');

        $alumnos = Alumno::whereIn('Alumno', $alumnos)->get()->toArray();
        //  dd($alumnos);
        return $alumnos;
    }

    /**
     * @param $escuela
     * @return mixed
     */
    private function getAlumnosConFoto($escuela)
    {
        $fotos = Foto::where('semestre', config('settings')->semestre)->select('alumno_id')->lists('alumno_id');

        $alumnos = Rendimiento::where('Semestre', config('settings')->semestre)->where('Escuela', $escuela)
            ->whereIn('Alumno', $fotos)
            ->select('Alumno')->distinct()->lists('Alumno');

        $alumnos = Alumno::whereIn('Alumno', $alumnos)->with(['fotos' => function ($query) {
            $query->where('semestre', '=', config('settings')->semestre);
        }])->get()->toArray();

        array_map(function ($alumno) {
            $alumno['NombreCompleto'] = utf8_encode($alumno['NombreCompleto']);
            $alumno['Direccion'] = utf8_encode($alumno['Direccion']);
            return $alumno;
        }, $alumnos);
        return $alumnos;
    }
}
