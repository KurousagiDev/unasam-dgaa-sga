<?php

namespace App\Http\Controllers\Api\Escuela;

use App\Escuela;
use App\Traits\AsignaVariables;
use DB;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class InconsistenciasController extends Controller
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
     * @return \Illuminate\Http\Response
     * @internal param int $id
     */
    public function show(Escuela $escuela, $semestre, Request $request)
    {
        $seccion = $this->asignarVariable('seccion', '1', $request);


        $this->obtenerInconsistenciasTurno();

        $horarios_par_impar = collect(DB::connection('sqlsrv')
            ->select('EXEC sga.kw_inconsistencias_escuela_turno_par_impar ?,?,?', [$semestre, $escuela->escuela_id, $seccion]));

        $horarios_par_impar->map(function ($horario) {
            $horario->curso = utf8_encode($horario->curso);
            $horario->docente = utf8_encode($horario->docente);
            $horario->tipos = collect(explode(',', $horario->tipo_hora));
            $horario->tipos->transform(function ($hora) {
                return $hora = trim($hora) == 'T' ? 'Teoría' : 'Práctica';
            });
            $horario->tipos = implode(' y ', $horario->tipos->toArray());
            return $horario;
        });

        $horarios_ciclos_pares = $horarios_par_impar->filter(function ($horario) {
            return $horario->valor % 2 == 0;
        })->groupBy('valor');
        $horarios_ciclos_impares = $horarios_par_impar->filter(function ($horario) {
            return $horario->valor % 2 != 0;
        })->groupBy('valor');


        return compact('horarios_ciclos_pares', 'horarios_ciclos_impares');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param Escuela $escuela
     * @param $horario
     * @return \Illuminate\Http\Response
     * @internal param int $id
     */
    public function edit(Escuela $escuela, $horario)
    {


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
