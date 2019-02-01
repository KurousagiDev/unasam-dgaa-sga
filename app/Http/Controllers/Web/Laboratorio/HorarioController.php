<?php

namespace App\Http\Controllers\Web\Laboratorio;

use App\CargaLectiva;
use App\Escuela;
use App\Models\Maestros\Ambiente;
use App\Models\Sga\Laboratorio;
use App\Semestre;
use App\Trabajador;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class HorarioController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Laboratorio $laboratorio)
    {

        //  $ciclos = Ciclo::whereBetween('Valor', [1, 12])->orderBy('Valor')->get();
        $semestres = Semestre::orderBy('Semestre', 'Desc')->get();
        $semestre = config('settings')->semestre;
        $laboratorios = user()->laboratorios;
        $ambientes = user()->laboratorios()->with('ambientes')->get();
        $ambientes = $ambientes->pluck('ambientes')->flatten()->pluck('Ambiente');


        $trabajadores = CargaLectiva::where('Semestre', $semestre)
            ->whereIn('Ambiente', $ambientes)->select('Trabajador')->pluck('Trabajador');
        $docentes = Trabajador::whereIn('Trabajador', $trabajadores)->select('Trabajador', 'NombreCompleto')->get();


        $ambientes = Ambiente::select('Ambiente as codigo', 'Descripcion as nombre')
            ->whereIn('Ambiente', $ambientes)->get();

        $ambientes->map(function ($ambiente) {
            $ambiente->seleccionado = false;
            $ambiente->nombre = utf8_encode($ambiente->nombre);
            return $ambiente;
        });


        $escuelas = user()->escuelas;
        if (user()->id == 66) {
            $escuelas = Escuela::get();
        }

        return view('app.laboratorio.horario.index', compact('laboratorio', 'semestres', 'laboratorios', 'semestre', 'ambientes', 'docentes', 'escuelas'));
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
    public function edit(Escuela $escuela, $semestre, Request $request)
    {

        $sede = $this->inicializarSede($request);
        $semestre = Semestre::findOrFail($semestre);

        return view('app.laboratorio.horario.edit', compact('semestre', 'escuela'));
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
