<?php

namespace App\Http\Controllers\Api\Departamento;

use App\DepartamentoAcademico;
use DB;

use App\Semestre;
use App\Http\Requests\DepartamentoRequest as Request;


use App\Http\Requests;
use App\Http\Controllers\Controller;

class RequerimientoMateriaController extends Controller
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
     * @param $departamento
     * @param Semestre $semestre
     * @return \Illuminate\Http\Response
     * @internal param int $id
     */
    public function show($departamento, $semestre, Request $request)
    {
        $departamento = DepartamentoAcademico::findOrFail($departamento);
        $semestre = Semestre::findOrFail($semestre);

        $cursos = collect(DB::connection('sqlsrv')->select('EXEC sga.kw_departamento_requerimiento_materias_show_listar_cursos ?,?', [
            $departamento->id, $semestre->Semestre
        ]));
        $cursos->map(function ($curso) {
            $curso->curso = utf8_encode($curso->curso);
            $curso->escuela = utf8_encode($curso->escuela);
            $curso->solicitado = $curso->requerimiento_id ? true : false;
            return $curso;
        });
        $escuelas = $cursos->pluck('escuela', 'escuela_id');
        return compact('cursos', 'escuelas');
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
