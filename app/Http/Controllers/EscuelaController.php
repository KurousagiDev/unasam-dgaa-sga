<?php

namespace App\Http\Controllers;

use App\Escuela;
use PDF;
use App\Http\Requests\EscuelaRequest as Request;

use App\Http\Requests;

class EscuelaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $escuelas = Escuela::where('activo', '1')->get();
        $semestre = request()->has('semestre') ? request()->get('semestre') : config('settings')->semestre;
        return PDF::loadView('pages.escuela.index', compact('escuelas', 'semestre'))->stream('Lista de alumnos por escuela.pdf');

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
     * @param Escuela $escuela
     * @param Request $request
     * @return \Illuminate\Http\Response
     * @internal param int $id
     */
    public function show(Escuela $escuela, Request $request)
    {
        $semestre = $request->has('semestre') ? $request->get('semestre') : config('settings.semestre');
        $escuela->matriculas_validadas = $escuela->numero_alumnos_validados($semestre);
        $escuela->matriculas_totales = $escuela->numero_alumnos($semestre);
        return view('app.escuela.show', compact('escuela', 'semestre'));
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
