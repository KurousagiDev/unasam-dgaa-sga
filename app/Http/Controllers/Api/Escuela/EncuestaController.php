<?php

namespace App\Http\Controllers\Api\Escuela;

use App\Curso;
use App\Escuela;
use App\Trabajador;
use App\Http\Requests\EscuelaRequest as Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;


class EncuestaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Escuela $escuela, Request $request)
    {
        $semestre = $request->has('semestre') ? $request->get('semestre') : config('settings.semestre');
        $cursos = Curso::programados($semestre)->where('Curso.Escuela', $escuela->getId())->orderBy('Nombre','Asc')->get();
        $trabajadores = Trabajador::select('Trabajador', 'NombreCompleto')->whereIn('Trabajador', $cursos->unique('TrabajadorTeoria')->pluck('TrabajadorTeoria'))->get();
        $cursos->map(function ($curso) use ($trabajadores) {
            $curso->nombre = utf8_encode($curso->nombre);
            $trabajador = $trabajadores->where('Trabajador', $curso->TrabajadorTeoria)->first() ? $trabajadores->where('Trabajador', $curso->TrabajadorTeoria)->first()->NombreCompleto : '--';
            $curso->docente = utf8_encode($trabajador);
            return $curso;
        });
        return response([
            'cursos' => $cursos
        ], 200);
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
