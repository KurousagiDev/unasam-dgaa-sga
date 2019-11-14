<?php

namespace App\Http\Controllers\Web\Facultad;

use App\Categoria;
use App\Facultad;
use App\Trabajador;
use App\Traits\AsignaVariables;
use Illuminate\Http\Request;
use DB;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class DocentesController extends Controller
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
    public function edit(Facultad $facultad, $semestre)
    {
        $tipo = 'contratados';
        $docentes = DB::connection('sqlsrv')->select('EXEC sga.kw_facultad_docentes_index ?,?,?', [$facultad->id, $semestre, $tipo]);
        $docentes = $this->convierteConsultaAObjeto($docentes);
        $categorias = Categoria::get();
        $categorias = $this->convierteModelosAObjeto($categorias);
        return view('app.facultad.docentes.edit', compact('facultad', 'semestre', 'docentes', 'categorias'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Facultad $facultad, $docente)
    {
        $trabajador = Trabajador::findOrFail($docente);
        $trabajador->Categoria = $request->get('Categoria');
        $trabajador->save();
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
