<?php

namespace App\Http\Controllers\Web\Reforzamiento;

use App\Horario;
use App\ReforzamientoHorario;
use App\Trabajador;
use Carbon\Carbon;
use Illuminate\Http\Request;
use PDF;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class HorarioController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($semestre)
    {
        if(!user()->administrador()){
            abort(403);
        }

        $reforzamientos = ReforzamientoHorario::where('semestre', $semestre)->get();
        $horarios = Horario::all();
        $docentes = Trabajador::conCarga()->get();

        return view('app.reforzamiento.horario.index', compact('horarios','docentes','reforzamientos'));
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
    public function show($id, Request $request)
    {
        if ($request->has('pdf'))
            return PDF::loadView('app.reforzamiento.horario.print')->stream('Horarios Clases de Reforzamiento 2017-2, '.Carbon::now()->format('d-m-Y').'.pdf');
        return view('app.reforzamiento.horario.show');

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
