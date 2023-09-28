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

class SilabosController extends Controller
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

        
        $departamentos = user()->departamentos()->orderBy('nombre')->get();
        $semestres = Semestre::where('Semestre', '>=', '2016-1')->orderBy('Semestre', 'Desc')->get();
        

        return view('app.departamento.silabos.index', compact('departamentos', 'departamento', 'cargas', 'semestre', 'semestres'));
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
