<?php

namespace App\Http\Controllers\Api\EvaluacionCompetencias;

use App\CursoProgramado;
use App\Models\EvaluacionCompetencias\Nivel;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class NivelesController extends Controller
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
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $carga = CursoProgramado::findOrFail($request->get('carga_id'));
        $capacidad = $carga->datoscurso->capacidades()->findOrFail($request->get('capacidad_id'));
        $data = $request->get('nivel');
        $data['nombre'] = utf8_decode($data['nombre']);
        $data['curso_programado_id'] = $carga->CursoProgramado;
        $nivel = $capacidad->niveles()->create($data);
        $nivel->nombre = utf8_encode($nivel->nombre);
        $desde = $nivel->hasta;
        $hasta = $nivel->hasta + ($nivel->hasta - $nivel->desde);
        return compact('nivel','desde','hasta');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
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
    public function destroy($nivel)
    {
        $nivel = Nivel::findOrFail($nivel);
        $nivel->delete();
    }
}
