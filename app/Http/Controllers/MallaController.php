<?php

namespace App\Http\Controllers;

use App\Ciclo;
use App\Curricula;
use App\Curso;
use App\Escuela;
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
        $curricula = $request->has('curricula') ? $request->get('curricula') : Curricula::vigente($escuela)->Curricula;
        $cursos = Curso::where('Escuela', $escuela->getId())->where('Curricula', $curricula)->get();

        $cursos->transform(function ($curso) {
            $curso->valor = $curso->ciclo->Valor;
            return $curso;
        });

        $ciclos = Ciclo::whereIn('valor', $cursos->pluck('valor'))->orderBy('valor')->get();

        foreach ($cursos as $curso) {
            $curso->valor = $curso->ciclo->Valor;
        }

        $cursos->sortBy('valor');
        return view('pages.director_escuela.malla_curricular.create',
            compact('escuela', 'cursos', 'ciclos'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $curricula = $request->has('curricula') ? $request->get('curricula') : Curricula::vigente($escuela)->Curricula;
        $cursos = Curso::where('Escuela', $escuela->getId())->where('Curricula', $curricula)->get();

        $cursos->transform(function ($curso) {
            $curso->valor = $curso->ciclo->Valor;
            return $curso;
        });

        $ciclos = Ciclo::whereIn('valor', $cursos->pluck('valor'))->orderBy('valor')->get();
        return view('pages.director_escuela.malla_curricular.create2',
            compact('escuela', 'cursos', 'ciclos'));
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
