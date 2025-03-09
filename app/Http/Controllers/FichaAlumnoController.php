<?php

namespace App\Http\Controllers;


use App\Alumno;
use App\DatosSocioeconomicos;
use App\Departamento;
use App\Distrito;
use App\Ficha;
use App\Http\Requests\StoreFichaRequest;
use App\Modalidad;
use App\Http\Traits\Bienestar\CalculaFichaSocioeconomica;
use DB;
use PDF;
use App\SituacionEconomica;
use App\SituacionSalud;
use App\SituacionVivienda;
use Illuminate\Http\Request;

use App\Http\Requests;


class FichaAlumnoController extends Controller
{
    use CalculaFichaSocioeconomica;

    public function __construct()
    {
        $this->middleware('auth:admin,alumno');
    }

    public function index(Alumno $alumno)
    {
        if (user()->cannot('manage', [$alumno, guard()])) {
            abort(403);
        }

        return view('pages.ficha.index')->withFichas($alumno->fichas)->withAlumno($alumno);
    }

    /**
     * Retorna la página de creación de una nueva ficha
     *
     * @param Alumno $alumno
     * @return  Response;
     */
    public function create(Alumno $alumno)
    {
        if (user()->cannot('manage', [$alumno, guard()])) {
            abort(403);
        }
        if ($alumno->fichas->where('semestre', config('settings')->semestre)->count()) {
            return redirect(route('alumno.ficha.index', $alumno))->with('mensaje', 'Ya tienes registrada una ficha en el semestre ' . config('settings')->semestre);
        }
        $departamentos = Departamento::all();
        $distritos = Distrito::all();
        $modalidades = Modalidad::all();
        return view('pages.ficha.create', compact('modalidades', 'alumno', 'departamentos', 'distritos'));
    }

    public function create2(Alumno $alumno)
    {
        if (user()->cannot('manage', [$alumno, guard()])) {
            abort(403);
        }
        if ($alumno->fichas->where('semestre', config('settings')->semestre)->count()) {
            return redirect(route('alumno.ficha.index', $alumno))->with('mensaje', 'Ya tienes registrada una ficha en el semestre ' . config('settings')->semestre);
        }
        $departamentos = Departamento::all();
        $distritos = Distrito::all();
        $modalidades = Modalidad::all();
        return view('pages.ficha.crear', compact('modalidades', 'alumno', 'departamentos', 'distritos'));
    }

    public function store(Alumno $alumno, StoreFichaRequest $request)
    {
        // Guarda los datos de la ficha socioenonómica

        $alumno->update($request->get('alumno'));
        $this->guardarFicha($alumno, $request);
    }

    public function show(Alumno $alumno, Ficha $ficha)
    {
        if (user()->cannot('manage', [$alumno, guard()])) {
            abort(403);
        }

        $resumen = [
            'procedencia' => $this->puntajeProcedencia($ficha),
            'carga' => $this->puntajeCargaFamiliar($ficha),
            'orfandad' => $this->puntajeOrfandad($ficha),
            'economica' => $this->puntajeSituacionEconomica($ficha),
            'dependencia' => $this->puntajeDependenciaEconomica($ficha),
            'pension' => $this->puntajePension($ficha),
            'vivienda' => $this->puntajeVivienda($ficha),
        ];

        $semestreAnterior = DB::connection('sqlsrv')->select("SELECT DISTINCT TOP 1 Semestre
FROM Rendimiento WHERE Semestre < ?  AND Semestre NOT LIKE ? AND Alumno = ? AND Curricula = ? AND Escuela = ? ORDER BY Semestre DESC",
            [config('settings')->semestre, '%-0', $alumno->getId(), $alumno->Curricula, $alumno->Escuela]);

            $semestreAnterior = isset($semestreAnterior[0]->Semestre) ? $semestreAnterior[0]->Semestre : config('settings')->semestre;
            
            $creditosMatriculados = DB::connection('sqlsrv')->select("SELECT SUM(C.Numerocreditos) AS 'suma'
FROM Rendimiento R INNER JOIN Curso C ON R.Curso = C.Curso AND R.Escuela = C.Escuela AND R.Curricula = C.Curricula
WHERE R.Semestre = ? AND R.Alumno = ?
AND R.Escuela = ? AND R.Curricula = ? AND R.Promedio >= ?", [config('settings')->semestre, $alumno->getId(), $alumno->Escuela, $alumno->Curricula, 0]);

        $creditosAprobadosAnterior = DB::connection('sqlsrv')->select("SELECT SUM(C.Numerocreditos) AS 'suma'
FROM Rendimiento R INNER JOIN Curso C ON R.Curso = C.Curso AND R.Escuela = C.Escuela AND R.Curricula = C.Curricula
WHERE R.Semestre = ? AND R.Alumno = ?
AND R.Escuela = ? AND R.Curricula = ? AND R.Promedio >= ?", [$semestreAnterior, $alumno->getId(), $alumno->Escuela, $alumno->Curricula, 11]);

        $matriculados1 = isset($creditosMatriculados[0]->suma) ? $creditosMatriculados[0]->suma : 0;
        $aprobados1 = isset($creditosAprobadosAnterior[0]->suma) ? $creditosAprobadosAnterior[0]->suma : 0;

        $matriculados = $this->puntajeMatriculados($matriculados1);
        $aprobados = $this->puntajeAprobados($aprobados1);

        if ($alumno->esCachimbo()) {
            $clase = $this->obtenerClase(array_sum(array_flatten($resumen)), $alumno);
            $total = array_sum(array_flatten($resumen));
        } else {
            $clase = $this->obtenerClase(array_sum(array_flatten($resumen)) + $matriculados + $aprobados, $alumno);
            $total = array_sum(array_flatten($resumen)) + $matriculados + $aprobados;
        }


        $promedios = DB::connection('sqlsrv')->select("exec spIT_CAPromedioAnteriorNuevisimo ?,?,?,?", [$alumno->alumno, $alumno->Escuela, $alumno->Curricula, config('settings')->semestre])[0];

        return PDF::loadView('pages.ficha.show', compact('promedios', 'total', 'ficha', 'alumno', 'resumen', 'clase', 'semestreAnterior', 'matriculados', 'aprobados', 'matriculados1', 'aprobados1'))->setOption('footer-center', 'P-[page]')->stream('Ficha socioeconomica - ' . $alumno->getId() . '.pdf');

        // return view('pages.ficha.show', compact('promedios', 'total', 'ficha', 'alumno', 'resumen', 'clase', 'semestreAnterior', 'matriculados', 'aprobados', 'matriculados1', 'aprobados1'));
    }

    public function destroy(Alumno $alumno, Ficha $ficha)
    {
        if (user()->cannot('manage', [$alumno, guard()])) {
            abort(403);
        }
        $ficha->delete();
        return back();
    }

    private function guardarFicha(Alumno $alumno, Request $request)
    {
        $datos_socioeconomicos = DatosSocioeconomicos::create($request->get('datos_socioeconomicos'));
        $situacion_economica = SituacionEconomica::create($request->get('situacion_economica'));
        $situacion_vivienda = SituacionVivienda::create($request->get('situacion_vivienda'));
        $situacion_salud = SituacionSalud::create($request->get('situacion_salud'));

        $ficha = $alumno->fichas()->save(new Ficha([
            'datos_socioenomonicos_id' => $datos_socioeconomicos->id, 'situacion_economica_id' => $situacion_economica->id,
            'situacion_salud_id' => $situacion_salud->id, 'situacion_vivienda_id' => $situacion_vivienda->id,
            'observaciones' => $request->get('ficha') ? $request->get('ficha')['observaciones'] : '', 'situacion_orfandad' => $request->get('situacion_orfandad'),
            'semestre' => config('settings')->semestre
        ]));

        $familiares_directos = array_map(function ($array) use ($ficha) {
            return array_add($array, 'ficha_id', $ficha->id);
        }, $request->get('familiares_directos'));
        $familiares_estudiante = array_map(function ($array) use ($ficha) {
            return array_add($array, 'ficha_id', $ficha->id);
        }, $request->get('familiares_estudiante'));
        $dependencia_economica = array_map(function ($array) use ($ficha) {
            return array_add($array, 'ficha_id', $ficha->id);
        }, $request->get('situacion_economica')['dependencia_economica']);
        $salud_familiar = array_map(function ($array) use ($ficha) {
            return array_add($array, 'ficha_id', $ficha->id);
        }, $request->get('situacion_salud')['salud_familiar']);

        $ficha->composicion_familiar()->insert($familiares_directos);
        $ficha->composicion_familiar()->insert($familiares_estudiante);
        $ficha->dependencia_economica()->insert($dependencia_economica);
        $ficha->salud_familiar()->insert($salud_familiar);
    }


}
