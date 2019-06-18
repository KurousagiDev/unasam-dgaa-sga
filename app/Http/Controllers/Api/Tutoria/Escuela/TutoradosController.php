<?php

namespace App\Http\Controllers\Api\Tutoria\Escuela;

use App\Escuela;
use App\Http\Requests\EscuelaRequest as Request;
use DB;

use App\Http\Controllers\Controller;

class TutoradosController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @param Escuela $escuela
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Escuela $escuela, Request $request)
    {
        $semestre = $this->inicializarSemestre($request);

        $alumnos = DB::connection('sqlsrv')->select('EXEC tutoria.kw_escuela_tutorados_index_listar_alumnos ?,?', [
            $escuela->id, $semestre
        ]);
        $tutores = DB::connection('sqlsrv')->select('EXEC tutoria.kw_escuela_tutorados_index_listar_tutores ?,?', [
            $escuela->id, $semestre
        ]);

        $alumnos = $this->convierteConsultaAObjeto($alumnos);
        $tutores = $this->convierteConsultaAObjeto($tutores);

        list($escuelas, $semestres) = $this->inicializarSelectorEscuelas();

        return compact('alumnos', 'tutores', 'escuelas', 'semestres', 'escuela', 'semestre');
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
