<?php

namespace App\Http\Controllers\Api\Alumno;

use App\Alumno;
use App\Boleta;
use App\Ciclo;
use App\Fundado;
use App\Http\Requests\MatriculaRequest;
use App\Matricula;
use App\Rendimiento;
use App\RendimientoEliminado;
use App\Semestre;
use App\Traits\AsignaVariables;
use Carbon\Carbon;
use DB;
use PDF;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class MatriculaController extends Controller
{
    use AsignaVariables;

    /**
     * Display a listing of the resource.
     *
     * @param Alumno $alumno
     * @return \Illuminate\Http\Response
     */
    public function index(Alumno $alumno)
    {
        $semestres = $alumno->rendimientosSinCurricula()->where('TipoAprobado', 'M')->select('Semestre', 'Escuela')->distinct()->lists('Semestre');
        $ciclos = Ciclo::whereBetween('Valor', [1, 12])->orderBy('Valor')->get();
        return view('pages.alumno.prematricula.index', compact('semestres', 'alumno', 'ciclos'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @param Alumno $alumno
     * @param MatriculaRequest $request
     * @return \Illuminate\Http\Response
     */
    public function create(Alumno $alumno, MatriculaRequest $request)
    {
        $semestre = $this->inicializarSemestre($request);
        $cursos = $this->obtenCursosDisponibles($alumno, $semestre);


        $boleta_matricula = Boleta::where('alumno', $alumno->getId())->where('semestre', $semestre)->where('tipo', 'M')->first();
        $boletas_creditos = Boleta::where('alumno', $alumno->getId())->where('semestre', $semestre)->where('tipo', 'C')->get();

        if (!$boleta_matricula) {
            $boleta_matricula = (object)[
                'numero' => '',
                'monto' => ''
            ];
        }

        $validado = $alumno->pago;

        $ciclo_estudiante = $cursos->first() ? $cursos->first()->cicloreal : 1;
        $ciclo_maximo = $this->obtenerCicloMaximo($alumno, $semestre, $ciclo_estudiante);

        $promedios = $this->obtenPromediosAnteriores($alumno, $semestre);


        return compact('cursos', 'boleta_matricula', 'boletas_creditos', 'validado', 'ciclo_maximo', 'promedios');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Alumno $alumno
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Alumno $alumno, MatriculaRequest $request)
    {

    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show(Alumno $alumno, $semestre, MatriculaRequest $request)
    {
        // return view('pages.alumno.matricula.show', compact('cursos', 'alumno', 'semestre','matricula'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param Alumno $alumno
     * @param $semestre
     * @return \Illuminate\Http\Response
     * @internal param int $id
     */
    public function edit(Alumno $alumno, $semestre)
    {

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Alumno $alumno
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Alumno $alumno, $id)
    {

    }

    private function checkIfMatriculaHabilitada($alumno)
    {
    }

    /**
     * @param Alumno $alumno
     * @param $semestre
     * @return array
     */
    private function getPromedioAnterior(Alumno $alumno, $semestre)
    {

    }

    private function obtenCursosDisponibles(Alumno $alumno, $semestre)
    {
        $cursos = collect(DB::connection('sqlsrv')->select('EXEC kw_cursos_faltantes ?,?,?,?,?,?,?', [
            $alumno->getId(), $alumno->Escuela, $alumno->Curricula, $semestre, 'E', 'A', 'Z'
        ]));
        $cursos->map(function ($curso) use ($semestre, $alumno) {
            $curso->nombre = utf8_encode($curso->nombre);
            $curso->nombrecompleto = utf8_encode($curso->nombrecompleto);
            $curso->nombreescuela = utf8_encode($curso->nombreescuela);
            $curso->correlativo = utf8_encode($curso->correlativo);
            $rendimiento = Rendimiento::where('Alumno', $curso->alumno)->where('Semestre', $semestre)
                ->where('Curso', $curso->curso)->first();
            $curso->rendimiento = $rendimiento ? $rendimiento->Rendimiento : 0;
            $curso->modificable = $rendimiento ? $rendimiento->modificable : true;
            $curso->seccion = $rendimiento ? $rendimiento->Seccion . '-' . $rendimiento->Grupo : '1-1';
            $curso->veces = $alumno->rendimientosSinCurricula()->where('Promedio', '<', '11')
                ->where('Curso', $curso->curso)->where('Semestre', '>=', '2015-1')
                ->where('Semestre', '!=', '2017-0')
                ->where('Semestre', '!=', '2018-0')
                ->where('Semestre', '!=', $semestre)
                ->count();

            if ($curso->veces >= 3) {
                if (!$alumno->reconsiderado) {
                    $alumno->update([
                        'Activo' => 0,
                        'razon_desactivado' => '2017-2. Situación académica en proceso de normalización. (' . $curso->veces . ')',
                        'matricula_especial' => 1
                    ]);
                }
            }
            $curso->grupos = collect(DB::connection('sqlsrv')->select('EXEC kw_secciones_programadas ?,?,?,?,?,?',
                [$alumno->Sede, $alumno->Escuela, $alumno->Curricula, $curso->curso, $semestre, 'B']));

            return $curso;
        });
        return $cursos;
    }

    private function obtenerCicloMaximo(Alumno $alumno, $semestre, $ciclo_estudiante)
    {
        $semestreoriginalEstudiante = $alumno->rendimientosSinCurriculaSinSemestre()->select('Semestre', 'Alumno')->where('TipoAprobado', 'M')
            ->distinct()->orderBy('Semestre', 'ASC')->first();
        $semestreoriginalEstudiante = $semestreoriginalEstudiante ? $semestreoriginalEstudiante->Semestre : $semestre;
        $semestreoriginalEstudiante = $alumno->SemestreIngreso ? $alumno->SemestreIngreso : $semestreoriginalEstudiante;
        $ciclo_maximo = Semestre::select('Semestre')->where('Semestre', '>=', $semestreoriginalEstudiante)
            ->where('Semestre', 'NOT LIKE', '%-0')->where('Semestre', '<=', $semestre)->where('Activo', 1)->distinct()->count();

        if ($ciclo_estudiante <= 4) {
            $ciclo_maximo_consecutivo = $ciclo_estudiante + 3;
        } else {
            $ciclo_maximo_consecutivo = $ciclo_estudiante + 2;
        }
        return $ciclo_maximo < $ciclo_maximo_consecutivo ? $ciclo_maximo : $ciclo_maximo_consecutivo;
    }

    private function obtenPromediosAnteriores(Alumno $alumno, $semestre)
    {
        $promedios = collect(DB::connection('sqlsrv')->select("exec sga.kw_alumno_promedio_semestre_anterior ?,?,?,?", [
            $alumno->alumno, $alumno->Escuela, $alumno->Curricula, $semestre
        ]))->first();

        $creditos_posibles = 11;
        $condicion = 'Irregular';
        if ($promedios->creditosmatriculados == $promedios->creditosaprobados) {
            $condicion = 'Regular';
            $creditos_posibles = 24;
        }
        if ($promedios->creditosaprobados >= 12) {
            $condicion = 'Regular';
            $creditos_posibles = 24;
            if ($promedios->promediosemestreanterior >= 13) {
                $creditos_posibles = 25;
            }
        }
        if ($alumno->forzar_regular == 3) {
            $condicion = 'Regular';
            $creditos_posibles = 29;
        }
        if ($alumno->forzar_regular == 4) {
            $condicion = 'Regular';
            $creditos_posibles = 24;
        }

        $promedios->condicion = $condicion;
        $promedios->creditos_posibles = $creditos_posibles;
        return $promedios;
    }
}
