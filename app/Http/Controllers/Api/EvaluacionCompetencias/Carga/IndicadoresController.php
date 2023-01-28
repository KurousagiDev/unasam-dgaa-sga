<?php

namespace App\Http\Controllers\Api\EvaluacionCompetencias\Carga;

use App\CursoProgramado;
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
        $carga = CursoProgramado::findOrFail($carga);
        $capacidades = $this->convierteModelosAObjeto($carga->datoscurso->capacidades()
            ->with(['indicadores' => function($q) use ($carga){
                return $q->where('curso_programado_id', $carga->CursoProgramado);
            },'niveles' => function($q) use ($carga){
                return $q->where('curso_programado_id', $carga->CursoProgramado)->orderBy('desde');
            }])->get());
        return compact('capacidades');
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
    public function store($capacidad, Request $request)
    {
        $capacidad = PlanCapacidad::findOrFail($capacidad);
        if($request->get('tipo') === 'indicadores'){
            $capacidad->indicadores()->create([
                'nombre'
            ]);
        }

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
