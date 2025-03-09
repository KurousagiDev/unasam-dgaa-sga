<?php

namespace App\Http\Controllers\Web\Tutoria\Departamento;

use App\DepartamentoAcademico;

use App\Http\Requests\DepartamentoRequest as Request;
use DB;
use PDF;

use App\Http\Controllers\Controller;

class TutoresController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($departamento, Request $request)
    {
        $semestre = $this->inicializarSemestre($request);
        $departamento = DepartamentoAcademico::findOrFail($departamento);

        return view('tutoria.departamento.tutores.index', compact('departamento', 'semestre'));
    }    
    public function migrar($departamento, Request $request)
    {
        $semestre = $this->inicializarSemestre($request);
        $departamento = DepartamentoAcademico::findOrFail($departamento);

        return view('tutoria.departamento.tutores.migrar', compact('departamento', 'semestre'));
    }

    public function monitoreo($departamento, Request $request)
    {
        $semestre = $this->inicializarSemestre($request);
        $departamento = DepartamentoAcademico::findOrFail($departamento);

        return view('tutoria.departamento.tutores.monitoreo', compact('departamento', 'semestre'));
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

        $docentes = DB::connection('sqlsrv')->select('EXEC tutoria.kw_departamento_tutores_index ?,?', [$departamento, $semestre]);
        $docentes = $this->convierteConsultaAObjeto($docentes);
        $docentes = $docentes->whereLoose('es_tutor', true);
        $departamento = DepartamentoAcademico::findOrFail($departamento);
        return PDF::loadView('tutoria.departamento.tutores.show', compact('docentes', 'departamento', 'semestre'))
            ->stream('Tutores - ' . $departamento->nombre . ', ' . $semestre);
    }
    public function monitoreoShow($departamento, $semestre, Request $request)
    {

        $docentes = DB::connection('sqlsrv')->select('EXEC tutoria.kw_departamento_seguimientos_index ?,?', [$departamento, $semestre]);
        $docentes = $this->convierteConsultaAObjeto($docentes);
        $departamento = DepartamentoAcademico::findOrFail($departamento);
        return PDF::loadView('tutoria.departamento.tutores.show_monitoreo', compact('docentes', 'departamento', 'semestre'))
            ->setOrientation('landscape')
            ->stream('Tutores - ' . $departamento->nombre . ', ' . $semestre);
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
