<?php

namespace App\Http\Controllers\Api\Escuela;

use App\Curso;
use App\CursoProgramado;
use App\Escuela;
use DB;
use App\Traits\AsignaVariables;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class HorarioController extends Controller
{
    use AsignaVariables;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Escuela $escuela, Request $request)
    {
        list($semestre, $sede) = $this->recolectarParametros($request);
        $cursos = collect(DB::connection('sqlsrv')->select('EXEC kw_escuela_horario_lista_cursos ?,?,?', [
            $sede, $escuela->escuela_id, $semestre
        ]));

        $cursos->map(function ($curso) {
            $curso->nombre = utf8_encode($curso->nombre);
            $curso->seleccionado = $curso->seleccionado == 0 ? false : true;
            return $curso;
        });

        return response(compact('cursos'), 200);
    }

    public function secciones($curso, Request $request)
    {
        list($semestre, $sede) = $this->recolectarParametros($request);

        $curso = Curso::select('Curso as codigo', 'Nombre as nombre', 'Ciclo as ciclo', 'TipoCurso as tipo','Escuela as escuela_id','Curricula as curricula')
            ->where('Escuela', $request->get('escuela'))->where('Curricula', $request->get('curricula'))
            ->where('Curso', $curso)->firstOrFail();

        $curso->nombre;

        $secciones = collect(DB::connection('sqlsrv')->select('EXEC kw_escuela_horario_secciones_curso ?,?,?,?,?', [
            $sede, $curso->escuela_id, $curso->curricula, $curso->codigo, $semestre
        ]));

        $secciones->map(function ($seccion) {
            return $seccion->docente = utf8_encode($seccion->docente);
        });

        $curso->secciones = $secciones;
        return response(compact('curso'),200);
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
