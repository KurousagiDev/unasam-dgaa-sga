<?php

namespace App\Http\Controllers\Web\Escuela;

use App\Escuela;
use App\Traits\AsignaVariables;
use PDF;
use DB;
use App\Http\Requests\EscuelaRequest as Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class EgresadosController extends Controller
{
    use AsignaVariables;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Escuela $escuela)
    {
        
        $this->authorizeForUser(user(), 'manage', $escuela);
        $semestre = $this->inicializarSemestre();
        list($escuelas, $semestres) = $this->inicializarSelectorEscuelas('1978-1');

        $egresados = collect(DB::connection('sqlsrv')->select('EXEC sga.kw_escuela_egresados ?, ?', [$semestre, $escuela->escuela_id]));
        $egresados = $this->convierteConsultaAObjeto($egresados);

        return view('app.escuela.egresados.index', compact('egresados', 'escuelas', 'semestres', 'escuela', 'semestre'));

        // return PDF::loadView('app.escuela.egresados.index', compact('escuelas', 'semestre', 'por_facultad'))->stream('Lista de alumnos egresados por ' . ($por_facultad ? 'facultad' : 'programa de estudio') . ' - ' . $semestre . '.pdf');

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
