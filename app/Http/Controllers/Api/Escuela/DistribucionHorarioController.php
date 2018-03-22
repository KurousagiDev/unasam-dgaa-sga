<?php

namespace App\Http\Controllers\Api\Escuela;

use App\Escuela;
use App\Traits\AsignaVariables;
use Carbon\Carbon;
use DB;
use App\Http\Requests\EscuelaRequest as Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class DistribucionHorarioController extends Controller
{
    use AsignaVariables;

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
     * @param Escuela $escuela
     * @param $semestre
     * @param Request $request
     * @return \Illuminate\Http\Response
     * @internal param int $id
     */
    public function show(Escuela $escuela, $semestre, Request $request)
    {
        $sede = $this->inicializarSede($request);
        $distribuciones = collect(DB::connection('sqlsrv')->select('EXEC sga.kw_escuela_horario_distribucion ?,?,?', [$sede, $semestre, $escuela->escuela_id]));

        $distribuciones->map(function ($distribucion) {
            $distribucion->inicio = Carbon::parse($distribucion->inicio)->format('h:i A');
            $distribucion->fin = Carbon::parse($distribucion->fin)->format('h:i A');
            $distribucion->lunes_porcentaje = round(100 * $distribucion->lunes / $distribucion->maximo_horas, 2);
            $distribucion->martes_porcentaje = round(100 * $distribucion->martes / $distribucion->maximo_horas, 2);
            $distribucion->miercoles_porcentaje = round(100 * $distribucion->miercoles / $distribucion->maximo_horas, 2);
            $distribucion->jueves_porcentaje = round(100 * $distribucion->jueves / $distribucion->maximo_horas, 2);
            $distribucion->viernes_porcentaje = round(100 * $distribucion->viernes / $distribucion->maximo_horas, 2);
            $distribucion->sabado_porcentaje = round(100 * $distribucion->sabado / $distribucion->maximo_horas, 2);
            $distribucion->visible_lunes = false;
            $distribucion->visible_martes = false;
            $distribucion->visible_miercoles = false;
            $distribucion->visible_jueves = false;
            $distribucion->visible_viernes = false;
            $distribucion->visible_sabado = false;
            return $distribucion;
        });
        return compact('distribuciones');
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
