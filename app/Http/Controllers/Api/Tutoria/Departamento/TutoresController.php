<?php

namespace App\Http\Controllers\Api\Tutoria\Departamento;


use App\Http\Requests\DepartamentoRequest as Request;
use App\Models\Tutoria\Tutor;
use App\Trabajador;
use DB;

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

        $docentes = DB::connection('sqlsrv')->select('EXEC tutoria.kw_departamento_tutores_index ?,?', [$departamento, $semestre]);
        $docentes = $this->convierteConsultaAObjeto($docentes);
        list($departamentos, $semestres) = $this->inicializarSelectorDepartamentos();
        $departamento = (integer)$departamento;

        if($departamento == 45){
            $docentes = $docentes->whereLoose('tiene_carga', true)->values();
        }
        return compact('docentes', 'semestre', 'departamentos', 'semestres', 'departamento', 'semestre');
    }
    public function monitoreo($departamento, Request $request)
    {
        $semestre = $this->inicializarSemestre($request);

        $docentes = DB::connection('sqlsrv')->select('EXEC tutoria.kw_departamento_seguimientos_index ?,?', [$departamento, $semestre]);
        $docentes = $this->convierteConsultaAObjeto($docentes);
        list($departamentos, $semestres) = $this->inicializarSelectorDepartamentos();
        $departamento = (integer)$departamento;

        if($departamento == 45){
            $docentes = $docentes->whereLoose('tiene_carga', true)->values();
        }
        return compact('docentes', 'semestre', 'departamentos', 'semestres', 'departamento', 'semestre');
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
        $semestre = $request->get('semestre');
        $docente = Trabajador::where('id', $request->get('docente'))->firstOrFail();

        $docente->designaciones_tutor()->where('semestre', $semestre)->delete();

        $tutor = $docente->designaciones_tutor()->create([
            'semestre' => $semestre
        ]);

        return collect([
            'es_tutor' => true,
            'tutor_id' => $tutor->id
        ]);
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
    public function destroy($departamento, $id)
    {
        $tutor = Tutor::findOrFail($id);
        $tutor->delete();
        return collect([
            'es_tutor' => false,
            'tutor_id' => 0
        ]);
    }
}
