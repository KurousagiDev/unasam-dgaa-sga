<?php

namespace App\Http\Controllers\Api\Trabajador;

use App\Silabo;
use App\Trabajador;
use App\Traits\AsignaVariables;
use App\Http\Requests\TrabajadorRequest as Request;
use App\Http\Requests;
use App\Http\Controllers\Controller;

class SilaboController extends Controller
{
    use AsignaVariables;

    /**
     * Display a listing of the resource.
     *
     * @param Trabajador $trabajador
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Trabajador $trabajador, Request $request)
    {
        $semestre = $this->inicializarSemestre($request);
        $cursos = $trabajador->cursoprogramado($semestre)->select('Escuela', 'Curricula', 'Curso', 'Seccion', 'CursoProgramado')->get();

        $cursos->map(function ($curso) use ($semestre) {
            $curso->silabo = Silabo::where([
                'escuela_id' => $curso->Escuela,
                'curricula' => $curso->Curricula,
                'curso' => trim($curso->Curso),
                'seccion' => $curso->Seccion,
                'semestre' => $semestre
            ])->select('slug', 'id')->first();

            return $curso;
        });

        $cursos->load('silaboCompetencia', 'datoscurso');

        return compact('semestre', 'cursos');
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
