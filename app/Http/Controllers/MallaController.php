<?php

namespace App\Http\Controllers;

use App\Ciclo;
use App\Curricula;
use App\Curso;
use App\Escuela;
use App\Malla;
use App\Resolucion;
use Illuminate\Http\Request;

use App\Http\Requests;
use DB;

class MallaController extends Controller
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
     * @return \Illuminate\Http\Response
     */
    public function create(Escuela $escuela, Request $request)
    {

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        /*
        $curricula = $request->has('curricula') ? $request->get('curricula') : Curricula::vigente($escuela)->Curricula;
        $cursos = Curso::where('Escuela', $escuela->getId())->where('Curricula', $curricula)->get();

        $cursos->transform(function ($curso) {
            $curso->valor = $curso->ciclo->Valor;
            return $curso;
        });

        $ciclos = Ciclo::whereIn('valor', $cursos->pluck('valor'))->orderBy('valor')->get();
        return view('pages.director_escuela.malla_curricular.create2',
            compact('escuela', 'cursos', 'ciclos'));
        */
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
    public function edit(Escuela $escuela, $malla)
    {

        $curricula = sprintf('%02d', $malla);

        $cursos = Curso::where('Escuela', $escuela->getId())->where('Curricula', $curricula)->get();

        $ciclos = Ciclo::whereIn('valor', $cursos->pluck('valor'))->orderBy('valor')->get();

        foreach ($cursos as $curso) {
            $curso->valor = $curso->ciclo->Valor;
            $curso->Mascara = utf8_encode($curso->Mascara);
            $curso->Nombre = utf8_encode($curso->Nombre);
        }

        $cursos->sortBy('valor');

        return view('pages.director_escuela.malla_curricular.create',
            compact('escuela', 'cursos', 'ciclos'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Escuela $escuela, $malla)
    {

        $curricula = sprintf('%02d', $malla);
        foreach ($request->get('cursos') as $curso) {
            $curso_original = Curso::where('Curso', $curso['Curso'])->where('Curricula', $curso['Curricula'])
                ->where('Escuela', $curso['Escuela'])->first();
            if ($curso_original) {
                $curso_original->update($curso);
            }
        }
        $malla = Malla::where('escuela_id', $escuela->id)->where('semestre', config('settings')->semestre)->first();
        if ($malla) {
            $malla->update([
                'numero_resolucion' => $request->get('numero_resolucion'),
                'fecha_resolucion' => $request->get('fecha_resolucion'),
                'parte_resolutiva' => $request->get('parte_resolutiva')
            ]);
        } else {
            Malla::create([
                'numero_resolucion' => $request->get('numero_resolucion'),
                'fecha_resolucion' => $request->get('fecha_resolucion'),
                'parte_resolutiva' => $request->get('parte_resolutiva'),
                'semestre' => config('settings')->semestre,
                'escuela_id' => $escuela->id,
                'curricula' => $curricula
            ]);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public
    function destroy($id)
    {
        //
    }
}
