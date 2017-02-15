<?php

namespace App\Http\Controllers\Nivelacion\Alumnos;

use App\Alumno;
use App\Http\Requests\MatriculaRequest;
use App\Matricula;
use App\Rendimiento;
use App\Semestre;
use Carbon\Carbon;
use DB;
use PDF;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class MatriculaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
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

        if (!user()->administrador()) {
            return 'Preinscripcion cerrada';
        }

        $semestre = '2017-0';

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
            $curso->veces = $alumno->rendimientosSinCurricula()->where('Promedio', '<', '11')
                ->where('Curso', $curso->curso)->where('Semestre', '>=', '2015-1')->where('Semestre', '<', '2017-0')
                ->count();

            if ($curso->veces >= 3) {
                //  dd('AQUI');
                $alumno->update([
                    'Activo' => 0,
                    'razon_desactivado' => 'Situación académica en proceso de normalización. (' . $curso->veces . ')'
                ]);
            }
            return $curso;
        });

        //dd($cursos);

        $cursos = json_encode($cursos);

        $semestreoriginalEstudiante = $alumno->rendimientosSinCurriculaSinSemestre()->select('Semestre', 'Alumno')->where('TipoAprobado', 'M')
            ->distinct()->orderBy('Semestre', 'ASC')->first();

        $semestreoriginalEstudiante = $semestreoriginalEstudiante->Semestre ?: '2017-1';

        $ciclo_maximo = Semestre::select('Semestre')->where('Semestre', '>=', $semestreoriginalEstudiante)
            ->where('Semestre', 'NOT LIKE', '%-0')->where('Activo', 1)->distinct()->count();

        return view('app.nivelacion.alumnos.matricula.create', compact('cursos', 'alumno', 'ciclo_maximo'));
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
        $rendimiento = Rendimiento::create([
            'Alumno' => $alumno->getId(),
            'Curso' => $request->get('curso'),
            'Escuela' => $request->get('escuela'),
            'Curricula' => $request->get('curricula'),
            'Seccion' => 1,
            'Grupo' => 1,
            'Semestre' => '2017-0',
            'TipoAprobado' => 'M',
            'Vez' => $request->get('veces') + 1,
            'Promedio' => 0,
            'PromedioAntes' => 0,
            'Aplazado' => 'NP',
            'EsAplazado' => 0,
            'Observaciones' => 'Preinscripcion 2017-0'
        ]);

        return response([
            'rendimiento' => $rendimiento->Rendimiento
        ], 200);
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show(Alumno $alumno, $semestre, MatriculaRequest $request)
    {
        $semestre = Semestre::findOrFail($semestre);
        $cursos = $alumno->rendimientosSinCurricula($semestre->Semestre)->get();

        $cursos->map(function ($curso) use ($alumno, $semestre) {
            $curso->veces = $alumno->rendimientosSinCurricula()->where('Promedio', '<', '11')
                ->where('Curso', $curso->Curso)->where('Semestre', '>=', '2015-1')
                ->count();
        });

        $matricula = Matricula::where('alumno', $alumno->getId())->where('semestre', $semestre->Semestre)->first();
        if (!$matricula) {
            $matricula = new Matricula;
            $matricula->fecha_creacion = $cursos->first() ? Carbon::parse($cursos->sortBy('FechaRegistro')->first()->FechaRegistro) : '1900-00-00';
            $matricula->usuario_creacion = $cursos->first() ? $cursos->sortBy('FechaRegistro')->first()->UsuarioRegistro : 'No encontrado';
            $matricula->usuario_modificacion = '';
            $matricula->codigo = '-----';
        }

        return PDF::loadView('app.nivelacion.alumnos.matricula.show', compact('cursos', 'alumno', 'semestre', 'matricula'))->stream('Ficha de matricula - ' . $alumno->getId() . '.pdf');
        // return view('pages.alumno.prematricula.show', compact('cursos', 'alumno', 'semestre'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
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
        Rendimiento::findOrFail($id)->delete();
    }
}
