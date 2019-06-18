<?php

namespace App\Http\Controllers\Api\Tutoria\Trabajador;

use App\Trabajador;
use App\Http\Requests\TrabajadorRequest as Request;
use App\Http\Controllers\Controller;
use function foo\func;

class TutoradosController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Trabajador $trabajador, Request $request)
    {
        dd($trabajador);
        $semestre = $this->inicializarSemestre($request);
        $semestres = $this->listarSemestres();
        $tutor = $trabajador->designaciones_tutor()->where('semestre', $semestre)->firstOrFail();
        $tutorados = collect();
        if ($tutorados) {
            $tutorados = $tutor->tutorados()->with('alumno')->get();
        }
        $t = collect();
        foreach ($tutorados as $tutorado) {
            $t->push(array_dot($tutorado->toArray()));
        }
        $tutorados = $this->convierteConsultaAObjeto($t);
        return compact('semestre', 'semestres', 'tutorados');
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
