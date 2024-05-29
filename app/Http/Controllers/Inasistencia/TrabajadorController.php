<?php

namespace App\Http\Controllers\Inasistencia;

use App\Models\Asistencia\Clases;
use App\Trabajador;
use App\Http\Requests\TrabajadorRequest as Request;
use App\Traits\AsignaVariables;
use DB;
use App\Http\Requests;
use App\Http\Controllers\Controller;

class TrabajadorController extends Controller
{
    use AsignaVariables;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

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
    public function show(Trabajador $trabajador, Request $request)
    {
        $cursos = DB::connection('sqlsrv')->select("exec asistencia.kv_buscar_materias_programadas_ahora ?", [$trabajador->Trabajador]);
        $cursos = collect($cursos);
        $cursos = $this->convierteConsultaAObjeto($cursos);

        return view('asistencia.docente.curso.index', ['docente' => $trabajador, 'cursos' => $cursos]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Trabajador $trabajador, Request $request)
    {
        $tipo_hora = $request->get('hora');
        $clase_id = $request->get('clase_id');
        $clase = Clases::findOrFail($clase_id);
        return view('asistencia.docente.curso.edit', compact('trabajador', 'tipo_hora', 'clase'));
    }

  
    public function reparar(Request $request, Trabajador $trabajador)
    {
        $semestre = $this->inicializarSemestre($request);
        $query = DB::connection('sqlsrv')->insert("EXEC asistencia.usako_corregir_codigo_docente_individual ?, ?", [$trabajador->Trabajador, $semestre]);
        return back();
    }
    public function reiniciar(Request $request, Trabajador $trabajador)
    {
        $semestre = $this->inicializarSemestre($request);
        $fecha_inicio = $request->get('fecha_inicio');
        $query = DB::connection('sqlsrv')->insert("EXEC asistencia.kv_programar_clases_por_docente ?, ?, ?", [$fecha_inicio, $semestre, $trabajador->Trabajador]);
        return back();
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
