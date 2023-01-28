<?php

namespace App\Http\Controllers\Api\EvaluacionCompetencias;

use App\CursoProgramado;
use App\Models\EvaluacionCompetencias\Indicador;
use App\Models\Sga\PlanCapacidad;
use App\Traits\AsignaVariables;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class IndicadoresController extends Controller
{
    use AsignaVariables;
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($carga)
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
        $carga = CursoProgramado::findOrFail($request->get('carga_id'));
        $capacidad = $carga->datoscurso->capacidades()->findOrFail($request->get('capacidad_id'));
        $data = $request->get('indicador');
        $data['nombre'] = utf8_decode($data['nombre']);
        $data['curso_programado_id'] = $carga->CursoProgramado;
        $indicador = $capacidad->indicadores()->create($data);
        $indicador->nombre = utf8_encode($indicador->nombre);

        $numero = $capacidad->indicadores()->count() + 1;
        return compact('indicador', 'numero');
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
    public function destroy($indicador)
    {
        $indicador = Indicador::findOrFail($indicador);
        $indicador->delete();
    }
}
