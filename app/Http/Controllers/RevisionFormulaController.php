<?php

namespace App\Http\Controllers;

use App\CursoProgramado;
use App\RevisionFormula;
use Illuminate\Http\Request;

use App\Http\Requests;

class RevisionFormulaController extends Controller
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
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if (user()->esConsultas()) {
            abort(403);
        }

        $curso = CursoProgramado::findOrFail($request->get('curso')['CursoProgramado']);
        $revision = RevisionFormula::find($request->get('curso')['CursoProgramado']);

        if (!$revision) {
            RevisionFormula::create([
                'user' => user()->id,
                'trabajador' => $curso->TrabajadorTeoria,
                'curso_programado_id' => $curso->CursoProgramado,
                'revisado' => 1,
                'completado' => $request->get('completado'),
                'comentario' => $request->get('comentario')
            ]);
            return response(['mensaje' => 'Completado correctamente'], 200);
        }

        $revision->update([
            'user' => user()->id,
            'trabajador' => $curso->TrabajadorTeoria,
            'curso_programado_id' => $curso->CursoProgramado,
            'revisado' => 1,
            'completado' => $request->get('completado'),
            'comentario' => $request->get('comentario')
        ]);
        return response(['mensaje' => 'Completado correctamente'], 200);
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
