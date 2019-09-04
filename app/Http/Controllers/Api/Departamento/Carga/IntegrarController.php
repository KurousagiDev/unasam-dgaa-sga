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
    public function store($departamento, Request $request)
    {                //separamos los codigos ya que tiene la sig forma escuela@@curricula@@curso@@seccion

        $datos = (object)$request->get('seccion');
        $curso = (object)$request->get('curso');
        $respuesta = DB::connection('sqlsrv')->selectOne("exec spIT_CAIntegrarCursosNuevisimo ?,?,?,?,?,?,?,?,?,?,?",
            array($datos->Sede, $datos->Escuela,
                $datos->Curricula, $datos->Curso,
                $datos->Semestre, $datos->Seccion,
                $curso->escuela, $curso->curricula, $curso->curso, $datos->Semestre, $curso->seccion));

        $mensaje = $respuesta->mensaje;

        return compact('mensaje');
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

        array_map(function ($curso) {
            $curso->descripcion = utf8_encode($curso->descripcion);
            $curso->nombre = utf8_encode($curso->nombre);
            $curso->nombrei = utf8_encode($curso->nombrei);
        }, $integrados);
        $total_padre = 0;
        //obteniendo el total de matriculados en el curso padre
        if ($integrados != Null && count($total_padre) > 0)
            $total_padre = $integrados[0]->totalpadre;


        return compact('integrados', 'total_padre');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($departamento, $curso, Request $request)
    {
        $curso = CursoProgramado::findorFail($curso);

        $para_integrar = DB::connection('sqlsrv')->select("exec spIT_CAMostrarCursosProgramadosGeneralNuevo_especial ?,?,?,?", [$curso->Sede, $request->get('escuela'),
            $curso->Escuela . $curso->Curricula . $curso->Curso,
            $curso->Semestre]);
        array_map(function ($curso) {
            $curso->nombre = utf8_encode($curso->nombre);
            $curso->nombredocente = utf8_encode($curso->nombredocente);
            $curso->mascara = utf8_encode($curso->mascara);
        }, $para_integrar);
        return compact('para_integrar');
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
        DB::connection('sqlsrv')->statement("EXEC spIT_CACursoIntegradoEliminarNuevo ?", array($id));
    }
}
