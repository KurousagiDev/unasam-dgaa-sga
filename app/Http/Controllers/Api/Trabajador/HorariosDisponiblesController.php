<?php

namespace App\Http\Controllers\Api\Trabajador;

use App\Models\Trabajador\HorarioProhibido;
use App\Trabajador;
use Illuminate\Http\Request;
use DB;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class HorariosDisponiblesController extends Controller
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
     * @param Trabajador $trabajador
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Trabajador $trabajador, Request $request)
    {
        $this->validate($request, [
            'hora' => 'required',
            'semestre' => 'required'
        ]);

        $trabajador->horarios_prohibidos()->where('hora', $request->get('hora'))->where('semestre', $request->get('semestre'))->delete();

        $trabajador->horarios_prohibidos()->create([
            'hora' => $request->get('hora'),
            'semestre' => $request->get('semestre')
        ]);

        $hora = DB::connection('sqlsrv')->selectOne('EXEC horarios.kw_trabajador_horario_disponible_store ?,?,?', [
            $trabajador->Trabajador, $request->get('semestre'), $request->get('hora')
        ]);
        $hora->programable = $hora->programable == 1;
        $hora->disponible = $hora->disponible == 1;
        return compact('hora');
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
    public function edit(Trabajador $trabajador, $semestre, Request $request)
    {
        $horarios = collect(DB::connection('sqlsrv')->select('EXEC horarios.kw_trabajador_horario_disponible_edit ?,?', [
            $trabajador->Trabajador, $semestre
        ]));
        $horarios->map(function ($horario) {
            $horario->programable = $horario->programable == 1;
            $horario->disponible = $horario->disponible == 1;
            $horario->cargando = false;
            return $horario;
        });
        $horarios = $horarios->keyBy('hora');
        return compact('horarios');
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
    public function destroy(Trabajador $trabajador, $hora)
    {
        $hora = $trabajador->horarios_prohibidos()->where('id', $hora)->firstOrFail();
        $hora->delete();
        $hora = DB::connection('sqlsrv')->selectOne('EXEC horarios.kw_trabajador_horario_disponible_store ?,?,?', [
            $hora->trabajador_id, $hora->semestre, $hora->hora
        ]);
        $hora->programable = $hora->programable == 1;
        $hora->disponible = $hora->disponible == 1;
        return compact('hora');
    }
}
