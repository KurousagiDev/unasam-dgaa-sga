<?php

namespace App\Http\Controllers\Escuela;

use Illuminate\Http\Request;

use DB;
use App\Http\Requests;
use App\Http\Controllers\Controller;

class MatriculaController extends Controller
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
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Escuela $escuela, $id)
    {
        $alumnos = DB::table('Rendimiento')
            ->select('Rendimiento.Alumno', 'Alumno.NombreCompleto', 'Alumno.Curricula')
            ->join('Alumno', 'Rendimiento.Alumno', '=', 'Alumno.Alumno')
            ->where('Rendimiento.Sede', $params['sedeParam'])
            ->where('Rendimiento.Semestre', $params['semestreParam'])
            ->where('Rendimiento.Escuela', $params['escuelaParam'])
            ->groupBy('Rendimiento.Alumno', 'Alumno.NombreCompleto', 'Alumno.Curricula')
            ->orderBy('Alumno.NombreCompleto', 'ASC')->get();

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
