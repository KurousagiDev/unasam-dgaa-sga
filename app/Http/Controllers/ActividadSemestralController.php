<?php

namespace App\Http\Controllers;

use App\Curso;
use App\CursoProgramado;
use App\Trabajador;
use Illuminate\Http\Request;

use App\Http\Requests;

class ActividadSemestralController extends Controller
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
     * @param Trabajador $trabajador
     * @return \Illuminate\Http\Response
     */
    public function create(Trabajador $trabajador)
    {
        $cursos = CursoProgramado::where('TrabajadorTeoria', $trabajador->Trabajador)->where('Semestre', config('settings')->semestre)
           // ->whereIn('tipo', ['N', 'P'])
            ->get();
        $cursos->map(function ($curso) {
            return $curso->datoscurso;
        });
        $cursos = $cursos->pluck('datoscurso');

        return view('pages.trabajador.actividad_semestral.create', compact('trabajador', 'cursos'));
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
