<?php

namespace App\Http\Controllers\Api\Maestros;

use App\Escuela;
use App\Models\Maestros\AmbienteSemestre;
use Illuminate\Http\Request;
use DB;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class AmbienteController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Escuela $escuela, Request $request)
    {
        return AmbienteSemestre::where('Escuela', $escuela->escuela_id)->where('Semestre', $request->get('semestre'))->get();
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
    public function show(Escuela $escuela, $ambiente, Request $request)
    {
        $horarios = DB::connection('sqlsrv')->select("spIT_CAReporteHorarioAmbienteNuevo ?,?,?", array('01', $request->get('semestre'), $ambiente));
        array_map(function ($horario) {
            $horario->lunes = utf8_encode($horario->lunes);
            $horario->martes = utf8_encode($horario->martes);
            $horario->miercoles = utf8_encode($horario->miercoles);
            $horario->jueves = utf8_encode($horario->jueves);
            $horario->viernes = utf8_encode($horario->viernes);
            $horario->sabado = utf8_encode($horario->sabado);
            $horario->domingo = utf8_encode($horario->domingo);
            return $horario;
        }, $horarios);

        return $horarios;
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
