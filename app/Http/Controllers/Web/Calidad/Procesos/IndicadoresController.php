<?php

namespace App\Http\Controllers\Web\Calidad\Procesos;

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
    public function index(Proceso $proceso)
    {
        return view('calidad.indicadores.index', compact('proceso'));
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
        //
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
     * @param Proceso $proceso
     * @param Indicador $indicador
     * @return void
     */
    public function edit(Proceso $proceso, Indicador $indicador)
    {

        if($indicador->calculable){
            if(!$indicador->vista){
                return view('calidad.indicadores.edit_old', compact('proceso','indicador'));
            }
            return view("calidad.indicadores.edit.{$indicador->vista}", compact('proceso','indicador'));
        }
        return view('calidad.indicadores.edit', compact('proceso','indicador'));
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
    public function destroy($id)
    {
        //
    }
}
