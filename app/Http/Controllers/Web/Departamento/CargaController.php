<?php

namespace App\Http\Controllers\Web\Departamento;

use App\Models\Maestros\Semestre;
use App\Trabajador;
use DB;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class CargaController extends Controller
{

    public function __construct(Requests\TrabajadorRequest $request)
    {
        $this->request = $request;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $departamentos = user()->departamentos()->orderBy('nombre')->get();
        $semestres = Semestre::select('semestre')->get();
//dd($departamentos);kw_departamento_docentes_con_carga
        return view('app.autoridades.director_departamento.carga.index', compact('departamentos', 'semestres'));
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
     * @param Trabajador $trabajador
     * @return \Illuminate\Http\Response
     * @internal param int $id
     */
    public function show(Trabajador $trabajador)
    {
        $departamentos = user()->departamentos()->orderBy('nombre')->get();
        $semestres = Semestre::select('semestre')->get();
        return view('app.autoridades.director_departamento.carga.show', compact('departamentos', 'semestres'));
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
     *' '=>* @param  \Illuminate\Http\Request $request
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
