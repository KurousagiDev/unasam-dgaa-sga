<?php

namespace App\Http\Controllers;

use App\Escuela;
use App\Formula;
use App\Foto;
use App\Rendimiento;
use App\Semestre;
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
            $solo_matriculados = $request->has('matriculados') ? $request->get('matriculados') == 'true' : false;

            $alumnos = $this->getAlumnosDesaprobadosVeces($escuela, $veces);

            array_map(function ($alumno) {
                $alumno->nombres = utf8_encode($alumno->nombres);
                $alumno->curso = utf8_encode($alumno->curso);
                $alumno->esta_matriculado = !Rendimiento::where('alumno', $alumno->alumno)->where('semestre', '2017-2')
                    ->where('curso', $alumno->codigo_curso)->get()->isEmpty();
                return $alumno;
            }, $alumnos);
            if ($solo_matriculados) {
                $alumnos = collect($alumnos);
                return response([
                    'alumnos' => $alumnos->whereLoose('esta_matriculado', true)->flatten()
                ], 200);
            }
            // dd($alumnos);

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
        $criterio = request()->has('q') ? request()->get('q') : '.';

        $revisado = $request->has('revisado') ? $request->get('revisado') : '0';
        $correcto = $request->has('correcto') ? $request->get('correcto') : '0';
//->where('foto_correcta', $correcto)
        $alumnos = Foto::where('semestre', config('settings')->semestre)
            ->where('alumno_id', 'LIKE', '%' . $criterio . '%')
            ->where('revisado', $revisado)->paginate(20);
        //  dd($alumnos->items());
        $alumnos->load('alumno');
        $alumnos->transform(function ($alumno) {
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


    public function reporteConsolidado(Escuela $escuela, $semestre)
    {
        $sede = '01';
        $cursos = collect(DB::connection('sqlsrv')->select('EXEC sga.kw_escuela_consolidado_aarobados ?,?,?', [
            $sede, $semestre, $escuela->escuela_id
        ]));

        $cursos->map(function ($curso) {
            $curso->curso = utf8_encode($curso->curso);
            return $curso;
        });

        $escuelas = user()->escuelas;
        $semestres = Semestre::select('Semestre')->orderBy('Semestre', 'Desc')->get();

        return view('app.escuela.reportes.consolidado_aprobados', compact('cursos', 'escuelas', 'semestres', 'escuela', 'semestre'));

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
        return DB::connection('sqlsrv')->select('EXEC kw_alumnos_numero_veces_20162 ?,?', [$veces, sprintf('%02d', $escuela)]);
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

        $fotos = Foto::where('semestre', config('settings')->semestre)->select('alumno_id')
            ->lists('alumno_id');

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
