<?php

namespace App\Http\Controllers\Asistencia;

use App\Models\Asistencia\Clase;
use App\Models\Asistencia\Curso;
use App\Trabajador;
use App\Http\Requests\TrabajadorRequest as Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class TrabajadorController extends Controller
{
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
        $cursos = Curso::where('Trabajador', $trabajador->Trabajador)->get();
        $cursos->map(function ($curso) {
            $curso->escuela = utf8_encode($curso->escuela);
            $curso->nombre = utf8_encode($curso->nombre);

            return $curso;
        });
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
        $clase = Clase::findOrFail($clase_id);
        return view('asistencia.docente.curso.edit', compact('trabajador', 'tipo_hora', 'clase'));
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
