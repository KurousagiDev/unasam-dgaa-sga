<?php

namespace App\Http\Controllers\Web\Indicadores;

use App\Models\Indicadores\Docente;
use App\Semestre;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class DocenteController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $departamentos = user()->departamentos()->orderBy('nombre')->get();
        $semestres = Semestre::ordenado()->get();
        return view('app.indicadores.docente.index', compact('departamentos', 'semestres'));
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
    public function show($semestre_inicio, $semestre_fin, Request $request)
    {
        $semestre_inicio = Semestre::findOrFail($semestre_inicio);
        $semestre_fin = Semestre::findOrFail($semestre_fin);

        $docentes = Docente::with('departamento_academico')->whereIn('departamento_id', $request->get('departamentos'))
            ->whereBetween('semestre', [$semestre_inicio->Semestre, $semestre_fin->Semestre])
            ->where('con_jp', 0)->get();

        $nombres = $docentes->pluck('departamento_academico.nombre')->unique()->values();
        $semestres = $docentes->pluck('semestre')->unique()->values();

        $datos_grafico = collect([]);

        foreach ($nombres as $nombre) {
            $datos_grafico->push([
                'name' => $nombre,
                'type' => 'line',
                'data' => $docentes->whereLoose('departamento_academico.nombre', $nombre)->pluck('numero_docentes')
            ]);
        }


        return compact('docentes', 'nombres', 'semestres', 'datos_grafico');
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
