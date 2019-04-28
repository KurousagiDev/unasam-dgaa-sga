<?php

namespace App\Http\Controllers\Web\Trabajador;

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
        $trabajador->NombreCompleto = utf8_encode($trabajador->NombreCompleto);
        $semestres = $trabajador->cursoprogramado()->distinct('Semestre')->select('Semestre')->orderBy('Semestre', 'Desc')->get();

        return view('app.trabajador.silabo.index', compact('semestre', 'trabajador', 'semestres'));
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
