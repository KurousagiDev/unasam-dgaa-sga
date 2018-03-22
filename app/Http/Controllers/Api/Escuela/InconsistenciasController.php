<?php

namespace App\Http\Controllers\Api\Escuela;

use App\Escuela;
use App\Traits\AsignaVariables;
use DB;
use App\Http\Controllers\Api\Escuela\Inconsistencias\ObtenerInconsistencias;
use App\Http\Requests\EscuelaRequest as Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class InconsistenciasController extends Controller
{
    use AsignaVariables;


    public function __construct()
    {
        $this->inconsistencias = new ObtenerInconsistencias();
    }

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
        $seccion = $this->asignarVariable('seccion', '1', $request);
        $sede = $this->inicializarSede($request);
        $cantidad_maxima_estudiantes = 43;

        list ($horarios_ciclos_pares, $horarios_ciclos_impares) = $this->inconsistencias->horariosPorTurno($escuela->escuela_id, $semestre, $seccion);

        $cursos_sobrepasan_cupos = $this->inconsistencias->cursosPasanLimite($sede, $escuela->escuela_id, $semestre, $cantidad_maxima_estudiantes);

        $cursos_sin_numero_minimo = $this->inconsistencias->cursosSinSuficientesAlumnos($sede, $escuela->escuela_id, $semestre);

        return compact('horarios_ciclos_pares', 'horarios_ciclos_impares', 'cursos_sobrepasan_cupos', 'cursos_sin_numero_minimo');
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
