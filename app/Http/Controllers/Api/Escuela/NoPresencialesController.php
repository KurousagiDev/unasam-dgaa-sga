<?php

namespace App\Http\Controllers\Api\Escuela;

use App\CursoProgramado;
use App\Escuela;
use App\Models\Maestros\Semestre;
use Illuminate\Http\Request;
use DB;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class NoPresencialesController extends Controller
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
     * @param Escuela $escuela
     * @param \Illuminate\Http\Request $request
     * @return void
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function store(Escuela $escuela, Request $request)
    {
        $this->authorizeForUser(user(), 'manage', $escuela);
        $carga = CursoProgramado::findOrFail($request->get('carga_id'));

        $carga->no_presencial = true;
        $carga->justificacion_no_presencial = utf8_decode($request->get('justificacion'));
        $carga->save();
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function show(Escuela $escuela, $semestre)
    {
        $this->authorizeForUser(user(), 'manage', $escuela);
        $cargas = DB::connection('sqlsrv')->select('EXEC sga.kw_escuela_cursos_programados ?,?', [$semestre, $escuela->id]);
        $cargas = $this->convierteConsultaAObjeto($cargas);
        return compact('cargas');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Escuela $escuela, Request $request)
    {
        $this->authorizeForUser(user(), 'manage', $escuela);
        $carga = CursoProgramado::findOrFail($request->get('carga_id'));

        $carga->no_presencial = false;
        $carga->justificacion_no_presencial = null;
        $carga->save();
    }
}
