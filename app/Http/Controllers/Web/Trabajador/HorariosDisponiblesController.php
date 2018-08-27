<?php

namespace App\Http\Controllers\Web\Trabajador;

use App\Horario;
use App\Semestre;
use App\Trabajador;
use Illuminate\Http\Request;
use DB;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class HorariosDisponiblesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Trabajador $trabajador, Request $request)
    {
        $semestres = Semestre::ordenado()->paginate(10);
        return view('app.trabajador.horario_disponible.index', compact('trabajador', 'semestres'));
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
    public function show(Trabajador $trabajador, $semestre, Request $request)
    {

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param Trabajador $trabajador
     * @param $semestre
     * @param Request $request
     * @return \Illuminate\Http\Response
     * @internal param int $id
     */
    public function edit(Trabajador $trabajador, $semestre, Request $request)
    {
        $semestre = Semestre::findOrFail($semestre);
        $trabajador->horarios_prohibidos($semestre->Semestre)->get();


        return view('app.trabajador.horario_disponible.edit', compact('trabajador', 'semestre'));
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
