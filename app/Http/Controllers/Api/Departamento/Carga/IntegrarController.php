<?php

namespace App\Http\Controllers\Api\Departamento\Carga;

use App\CursoProgramado;
use DB;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class IntegrarController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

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
    public function show($departamento, $curso)
    {
        $curso = CursoProgramado::findorFail($curso);

        $integrados = DB::connection('sqlsrv')->select("exec spweb_CAIntegradoMostrar ?,?,?,?,?,?,?", [$curso->Sede, $curso->Escuela, $curso->Curricula, $curso->Curso,
            $curso->Seccion, $curso->Semestre, 'P']);
        $total_padre = 0;
        //obteniendo el total de matriculados en el curso padre
        if ($integrados != Null && count($total_padre) > 0)
            $totalPadre = $integrados[0]->totalpadre;


        return compact('integrados','total_padre');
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
