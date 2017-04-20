<?php

namespace App\Http\Controllers\Api\Maestros;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class DepartamentoCursoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($departamento)
    {
        $cursos = Curso::activos()->select('Curso.DepartamentoAcademico', 'Curso.Nombre', 'Curso.Curso', 'Curso.Ciclo',
            'Curso.Escuela', 'Curso.Curricula', 'Curso.HorasTeoria', 'Curso.HorasPractica', 'Curso.NumeroCreditos')
            ->where('antiguo', 0)
            ->where('Curso.Ciclo', '!=', 'II')
            ->where('DepartamentoAcademico', $departamento)->get();
        //dd($cursos);
        $cursos->map(function ($curso) {
            $curso->Nombre = $curso->Nombre;
            $curso->escuela;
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
