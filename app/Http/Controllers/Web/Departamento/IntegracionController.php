<?php

namespace App\Http\Controllers\Web\Departamento;

use App\DepartamentoAcademico;
use App\Http\Requests\DepartamentoRequest as Request;
use App\Http\Controllers\Controller;
use App\Semestre;

class IntegracionController extends Controller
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
    public function show($departamento, $semestre, Request $request)
    {
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param $departamento
     * @param $semestre
     * @param Request $request
     * @return \Illuminate\Http\Response
     * @internal param int $id
     */
    public function edit($departamento, $semestre, Request $request)
    {
        $departamento = DepartamentoAcademico::findOrFail($departamento);
        $semestre = Semestre::findOrFail($semestre);

        $departamentos = user()->departamentos()->orderBy('nombre', 'Asc')->get();
        $semestres = Semestre::orderBy('Semestre', 'Desc')->get();

        return view('app.departamento.integracion.edit', compact('departamento', 'semestre', 'departamentos', 'semestres'));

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
