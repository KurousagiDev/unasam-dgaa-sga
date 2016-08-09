<?php

namespace App\Http\Controllers;

use App\Alumno;
use App\Curso;
use App\Semestre;
use App\Rendimiento;
use PDF;
use DB;
use Illuminate\Http\Request;

use App\Http\Requests;

class MatriculaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Alumno $alumno)
    {

        $cursos = $alumno->rendimientos()->where('Promedio', '>', '10')->pluck('Curso');
        $cursos_actuales = $alumno->rendimientos('2016-1')->pluck('Curso');
        list($cursos_pendientes, $cursos_actuales) = $this->getCursos($alumno, $cursos, $cursos_actuales);
        $promedios = $promedios = DB::connection('sqlsrv')->select("exec spIT_CAPromedioAnteriorNuevisimo ?,?,?,?", [
            $alumno->alumno, $alumno->Escuela, $alumno->Curricula, config('settings')->semestre
        ])[0];

        return view('pages.matricula.create', compact('cursos_pendientes', 'cursos_actuales', 'promedios'));

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param Alumno $alumno
     * @param Semestre $semestre
     * @return \Illuminate\Http\Response
     * @internal param int $id
     */
    public function show(Alumno $alumno, $semestre)
    {
        $semestre = Semestre::findOrFail($semestre);

        if (user()->cannot('manage', [$alumno, guard()])) {
            abort(403);
        }

        $cursos = Rendimiento::where('Alumno', $alumno->id)->where('Semestre', $semestre->Semestre)
            ->where('TipoAprobado', 'M')->get();


        return PDF::loadView('pages.alumno.matricula.show', compact('cursos', 'alumno', 'semestre'))->stream();
        // return view('pages.alumno.matricula.show', compact('cursos', 'alumno', 'semestre'));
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
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    /**
     * @param Alumno $alumno
     * @param $cursos
     * @param $cursos_actuales
     * @return array
     */
    private function getCursos(Alumno $alumno, $cursos, $cursos_actuales)
    {
        $cursos = array_merge($cursos->toArray(), $cursos_actuales->toArray());

        $cursos_pendientes = Curso::where('Escuela', $alumno->Escuela)->where('Curricula', $alumno->Curricula)
            ->whereNotIn('Curso', $cursos)->with('ciclo')->get()->sortBy('ciclo.Valor');

        $cursos_actuales = Curso::where('Escuela', $alumno->Escuela)->where('Curricula', $alumno->Curricula)
            ->whereIn('Curso', $cursos_actuales)->get();

        $cursos_pendientes->map(function ($curso) use ($alumno) {
            $curso->valor = $curso->ciclo->Valor;
            $curso->veces = $alumno->rendimientos()->where('Promedio', '<', '11')
                ->where('Curso', $curso->Curso)->where('Semestre', '>=', '2015-1')->count();
            return $curso;
        });
        $cursos_pendientes = $cursos_pendientes->filter(function ($curso) use ($cursos_pendientes) {
            return $curso->valor <= $cursos_pendientes->min('valor') + 2;
        });

        $cursos_actuales->map(function ($curso) use ($alumno) {
            $curso->valor = $curso->ciclo->Valor;
            $curso->veces = $alumno->rendimientos()->where('Promedio', '<', '11')
                ->where('Curso', $curso->Curso)->where('Semestre', '>=', '2015-1')->count();
            return $curso;
        });
        return array($cursos_pendientes, $cursos_actuales);
    }
}
