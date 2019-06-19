<?php

namespace App\Http\Controllers\Api\Tutoria\Escuela;

use App\Http\Requests\EscuelaRequest as Request;
use App\Http\Controllers\Controller;
use DB;

class MonitoreoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($escuela, Request $request)
    {
        $semestre = $this->inicializarSemestre($request);

        $tutorados = DB::connection('sqlsrv')->select('EXEC tutoria.kw_escuela_monitoreo_index ?,?', [
            $escuela, $semestre
        ]);
        $tutorados = $this->convierteConsultaAObjeto($tutorados);

        list($escuelas, $semestres) = $this->inicializarSelectorEscuelas();

        return compact('tutorados', 'tutores', 'escuelas', 'semestres', 'escuela', 'semestre');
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
