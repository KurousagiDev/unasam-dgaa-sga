<?php

namespace App\Http\Controllers\Web\Escuela;

use App\CursoProgramado;
use App\Escuela;
use App\Http\Requests\EscuelaRequest as Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Rendimiento;
use App\Trabajador;

class EncuestaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @param Escuela $escuela
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Escuela $escuela, Request $request)
    {

        return view('app.escuela.encuesta.index');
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
    public function show(Escuela $escuela, $id)
    {
        $curso = CursoProgramado::findOrFail($id);
        $alumnos = Rendimiento::select('Rendimiento.Alumno as alumno', 'Alumno.NombreCompleto as nombres', 'Rendimiento.encuesta')
            ->conAlumnos($curso)->get();

        $trabajador = Trabajador::findOrFail($curso->TrabajadorTeoria);
        return view('app.escuela.encuesta.show', compact('curso', 'alumnos', 'escuela', 'trabajador'));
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
