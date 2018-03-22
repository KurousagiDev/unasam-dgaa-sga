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
        $cantidad_minima_estudiantes = 30;

        list ($horarios_ciclos_pares, $horarios_ciclos_impares) = $this->inconsistencias->horariosPorTurno($escuela->escuela_id, $semestre, $seccion);

        $cursos_sobrepasan_cupos = collect(DB::connection('sqlsrv')
            ->select('EXEC sga.kw_inconsistencias_escuela_limite_matriculados ?,?,?,?', [$sede, $semestre, $escuela->escuela_id, $cantidad_minima_estudiantes]));
        $cursos_sobrepasan_cupos->map(function ($curso) {
            $curso->departamento = utf8_encode($curso->departamento);
            $curso->escuela = utf8_encode($curso->escuela);
            $curso->curso = utf8_encode($curso->curso);
            $curso->docente = utf8_encode($curso->docente);
            return $curso;
        });

        return compact('horarios_ciclos_pares', 'horarios_ciclos_impares', 'cursos_sobrepasan_cupos');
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
