<?php

namespace App\Http\Controllers\Web\Alumno;

use App\Alumno;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class EstadoAlumnoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('app.alumno.estado.index');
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
     * @param $alumno
     * @return \Illuminate\Http\Response
     * @internal param int $id
     */
    public function show($alumno)
    {
        $alumno = Alumno::select('id', 'alumno', 'NombreCompleto', 'Escuela')->where('id', $alumno)
            ->with('estados.detalle_estado', 'suspension', 'escuela')->firstOrFail();
        $alumno->NombreCompleto = utf8_encode($alumno->NombreCompleto);
        $alumno->estados->map(function($estado){
            $estado->detalle_estado->descripcion = utf8_encode($estado->detalle_estado->descripcion);
            return $estado;
        });
        return collect([
            'alumno' => $alumno
        ]);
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
