<?php

namespace App\Http\Controllers\Api\Calidad\Procesos;

use App\Models\Calidad\Indicador;
use App\Models\Calidad\Proceso;
use App\Models\Calidad\Valor;
use Illuminate\Http\Request;
use DB;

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
    public function index(Proceso $proceso)
    {
        $this->authorizeForUser(user(), 'edit', $proceso);

        $proceso->load('indicadores.periodos', 'indicadores.variables');
        $proceso->indicadores->map(function ($indicador) {
            $indicador->numerador = implode(' + ', $indicador->variables->whereLoose('numerador', true)->pluck('nombre')->toArray());
            $indicador->denominador = implode(' + ', $indicador->variables->whereLoose('numerador', false)->pluck('nombre')->toArray());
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
        $this->authorizeForUser(user(), 'edit', $indicador);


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

        $valores = $indicador->obtenerValores();

        return compact('proceso', 'indicador', 'valores');
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Proceso $proceso, Indicador $indicador)
    {
        $this->authorizeForUser(user(), 'edit', $indicador);

        $data = $request->all();
        $data['objetivo'] = utf8_decode($data['objetivo']);
        $indicador->update($data);
        $indicador->objetivo = utf8_encode($data->objetivo);
        return compact('indicador');
    }

    public function valores(Request $request, Proceso $proceso, Indicador $indicador)
    {
        $this->authorizeForUser(user(), 'edit', $indicador);

        $valores = collect($request->get('valores'));
        foreach ($indicador->periodos as $periodo){
            $periodo->valores()->where('escuela_id', $valores->first()['escuela_id'])->delete();
        }
        foreach ($indicador->variables as $variable){
            $variable->valores()->where('escuela_id', $valores->first()['escuela_id'])->delete();
        }

        foreach($valores as $valor){
            if(!$valor['valor']){
                continue;
            }
           // $valor['escuela_id'] = $request->get('escuela');
            Valor::create($valor);
        }

        return compact('valores');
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
