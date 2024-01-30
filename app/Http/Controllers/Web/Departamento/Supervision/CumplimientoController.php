<?php

namespace App\Http\Controllers\Web\Departamento\Supervision;

use App\DepartamentoAcademico;
use App\Http\Requests\DepartamentoRequest;
use App\Semestre;
use PDF;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class CumplimientoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * Mirror de ReporteDirectorDepartamentoController@formula
     *
     * @param DepartamentoAcademico $departamentoacademico
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function index($departamento_academico, DepartamentoRequest $request)
    {

        $semestre = $request->has('semestre') ? $request->get('semestre') : config('settings')->semestre;
        $departamentos = user()->departamentos()->orderBy('nombre')->get();
        $semestres = Semestre::where('Semestre', '>=', '2016-1')->orderBy('Semestre', 'Desc')->get();
        $departamento_academico = DepartamentoAcademico::findOrFail($departamento_academico);

        if($request->has('export')){
            
        return view('app.departamento.cumplimiento.indexExport',
        compact('semestre', 'departamento_academico', 'departamentos', 'semestres'));
        }

        return view('app.departamento.cumplimiento.index',
            compact('semestre', 'departamento_academico', 'departamentos', 'semestres'));
    } 


    public function indexNotasTodo(Request $request)
    {

        $semestre = $request->has('semestre') ? $request->get('semestre') : config('settings')->semestre;
        $semestres = Semestre::where('Semestre', '>=', '2016-1')->orderBy('Semestre', 'Desc')->get();

        return view('app.departamento.cumplimiento.indexNotasTodo',
            compact('semestre', 'semestres'));
    }

    
    public function indexNotas($departamento_academico, DepartamentoRequest $request)
    {

        $semestre = $request->has('semestre') ? $request->get('semestre') : config('settings')->semestre;
        $departamentos = user()->departamentos()->orderBy('nombre')->get();
        $semestres = Semestre::where('Semestre', '>=', '2016-1')->orderBy('Semestre', 'Desc')->get();
        $departamento_academico = DepartamentoAcademico::findOrFail($departamento_academico);

        return view('app.departamento.cumplimiento.indexNotas',
            compact('semestre', 'departamento_academico', 'departamentos', 'semestres'));
    }


    public function index2($departamento_academico, DepartamentoRequest $request)
    {

        $semestre = $request->has('semestre') ? $request->get('semestre') : config('settings')->semestre;
        $departamentos = user()->departamentos()->orderBy('nombre')->get();
        $semestres = Semestre::where('Semestre', '>=', '2016-1')->orderBy('Semestre', 'Desc')->get();
        $departamento_academico = DepartamentoAcademico::findOrFail($departamento_academico);

        return view('app.departamento.cumplimiento.index2',
            compact('semestre', 'departamento_academico', 'departamentos', 'semestres'));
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
    public function show($departamento_academico, $semestre, Request $request)
    {
//        $semestre = $request->has('semestre') ? $request->get('semestre') : config('settings')->semestre;
        $departamentos = user()->departamentos;
        $departamento_academico = DepartamentoAcademico::findOrFail($departamento_academico);
        $cumplimiento = new \App\Http\Controllers\Api\Departamento\Supervision\CumplimientoController;
        $docentes = $cumplimiento->index($departamento_academico->id, $request);
        $docentes = $docentes['docentes'];
        //return view('app.autoridades.director_departamento.supervision.cumplimiento.print', compact('docentes', 'semestre', 'departamento_academico', 'departamentos'));

        return PDF::loadView('app.departamento.cumplimiento.print',
            compact('semestre', 'departamento_academico', 'departamentos', 'docentes'))
            ->stream('Supervisión del cumplimiento de ingreso de recursos al SGA - ' . $semestre . ' - ' . $departamento_academico->nombre . '.pdf');

    }   
    
    public function showNotas($departamento_academico, $semestre, Request $request)
    {
//        $semestre = $request->has('semestre') ? $request->get('semestre') : config('settings')->semestre;
        $departamentos = user()->departamentos;
        $departamento_academico = DepartamentoAcademico::findOrFail($departamento_academico);
        $cumplimiento = new \App\Http\Controllers\Api\Departamento\Supervision\CumplimientoController;
        $docentes = $cumplimiento->indexNotas($departamento_academico->id, $request);
        $docentes = $docentes['docentes'];
        //return view('app.autoridades.director_departamento.supervision.cumplimiento.print', compact('docentes', 'semestre', 'departamento_academico', 'departamentos'));

        return PDF::loadView('app.departamento.cumplimiento.printNotas',
            compact('semestre', 'departamento_academico', 'departamentos', 'docentes'))
            ->stream('Supervisión del cumplimiento de ingreso de recursos al SGA - ' . $semestre . ' - ' . $departamento_academico->nombre . '.pdf');

    }
    public function show2($departamento_academico, $semestre, Request $request)
    {
//        $semestre = $request->has('semestre') ? $request->get('semestre') : config('settings')->semestre;
        $departamentos = user()->departamentos;
        $departamento_academico = DepartamentoAcademico::findOrFail($departamento_academico);
        $cumplimiento = new \App\Http\Controllers\Api\Departamento\Supervision\CumplimientoController;
        $docentes = $cumplimiento->index2($departamento_academico->id, $request);
        $docentes = $docentes['docentes'];
        //return view('app.autoridades.director_departamento.supervision.cumplimiento.print', compact('docentes', 'semestre', 'departamento_academico', 'departamentos'));

        return PDF::loadView('app.departamento.cumplimiento.print2',
            compact('semestre', 'departamento_academico', 'departamentos', 'docentes'))
            ->stream('Supervisión del cumplimiento de ingreso de recursos al SGA - ' . $semestre . ' - ' . $departamento_academico->nombre . '.pdf');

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
