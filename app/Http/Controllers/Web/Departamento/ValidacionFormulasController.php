<?php

namespace App\Http\Controllers\Web\Departamento;

use App\CursoProgramado;
use App\DepartamentoAcademico;
use App\Formula;
use App\Http\Requests\DepartamentoRequest as Request;

use App\RevisionFormula;
use App\Traits\AsignaVariables;
use DB;
use App\Http\Controllers\Controller;
use App\Semestre;
use App\Silabo;
use App\Trabajador;

class ValidacionFormulasController extends Controller
{
    use AsignaVariables;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($departamento, Request $request)
    {
        $departamento = DepartamentoAcademico::findOrFail($departamento);
        $semestre = $request->has('semestre') ? $request->get('semestre') : config('settings')->semestre;

        $cargas = DB::connection('sqlsrv')->select('EXEC sga.kw_departamento_silabo_index ?,?', [$semestre, $departamento->id]);
        $cargas = $this->convierteConsultaAObjeto($cargas);

        $cargas->map(function ($carga) {
            $carga->silabo = Silabo::where([
                'escuela_id' => $carga->escuela->id,
                'curricula' => $carga->curso->curricula,
                'curso' => trim($carga->curso->codigo),
                'seccion' => $carga->seccion,
                'semestre' => $carga->semestre
            ])->first();
            $carga->formula = Formula::where('curso_programado_id', $carga->id)->where('variable_id', '0')->get();
            $revision = RevisionFormula::where('curso_programado_id', $carga->id)->orderBy('id', 'Desc')->first();
            $carga->revisado = $revision ? $revision->revisado : false;
            $carga->completado = $revision ? $revision->completado : false;
            return $carga;
        });
        $cargas = $cargas->groupBy('docente_codigo');

        $docentes = collect();

        foreach ($cargas as $carga) {
            $docentes->push((array)$carga->first()->docente + ['cursos' => $carga]);
        }


        $departamentos = user()->departamentos()->orderBy('nombre')->get();
        $semestres = Semestre::where('Semestre', '>=', '2016-1')->orderBy('Semestre', 'Desc')->get();
        // dd($docentes);
        return view('app.departamento.revision_formula.index', compact('departamentos', 'departamento', 'docentes', 'semestre', 'semestres'));
        //  return view('pages.director_departamento.formula.index', compact('departamentos', 'departamentoacademico', 'docentes'));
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
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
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
}
