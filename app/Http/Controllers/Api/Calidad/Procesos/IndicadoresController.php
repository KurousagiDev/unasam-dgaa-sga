<?php

namespace App\Http\Controllers\Api\Calidad\Procesos;

use App\Models\Calidad\Indicador;
use App\Models\Calidad\Proceso;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class IndicadoresController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @param Proceso $proceso
     * @return \Illuminate\Http\Response
     */
    public function index(Proceso $proceso )
    {
        $proceso->load('indicadores.periodos','indicadores.variables');
        $proceso->indicadores->map(function ($indicador){
            $indicador->numerador = implode(' + ' , $indicador->variables->whereLoose('numerador', true)->pluck('nombre')->toArray());
            $indicador->denominador = implode(' + ' , $indicador->variables->whereLoose('numerador', false)->pluck('nombre')->toArray());
            return $indicador;
        });

        $proceso = collect([
            'id' => $proceso->id,
            'nombre' => utf8_encode($proceso->nombre),
            'color' => $proceso->color,
            'indicadores' => $this->convierteModelosAObjeto($proceso->indicadores)
        ]);


        return compact('proceso');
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
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Proceso $proceso, Indicador $indicador)
    {
      //  $indicador->load('periodos','variables');
        $indicador->numerador = implode(' + ', $indicador->variables()->where('numerador', true)->pluck('nombre')->toArray());
        $indicador->denominador = implode(' + ', $indicador->variables()->where('numerador', false)->pluck('nombre')->toArray());

        $indicador->periodos = $this->convierteModelosAObjeto($indicador->periodos()->get());
        $indicador->variables = $this->convierteModelosAObjeto($indicador->variables()->get());

        $indicador->nombre = utf8_encode($indicador->nombre);
        $indicador->objetivo = utf8_encode($indicador->objetivo);
        $indicador->numerador = utf8_encode($indicador->numerador);
        $indicador->denominador = utf8_encode($indicador->denominador);
        $proceso->nombre = utf8_encode($proceso->nombre);

        return compact('proceso','indicador');
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
