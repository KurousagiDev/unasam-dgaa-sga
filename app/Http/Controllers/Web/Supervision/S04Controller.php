<?php

namespace App\Http\Controllers\Web\Supervision;

use App\DepartamentoAcademico;
use App\Escuela;
use App\Trabajador;
use App\Traits\AsignaVariables;
use App\Http\Requests\DepartamentoRequest as Request;
use PDF;
use DB;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class S04Controller extends Controller
{
    use AsignaVariables;

    /**
     * Display a listing of the resource.
     *
     * @param Escuela $escuela
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function index($departamento, Request $request)
    {
        $departamento = DepartamentoAcademico::findOrFail($departamento);
        $semestre = $this->inicializarSemestre($request);

        $docentes = DB::connection('sqlsrv')->select('EXEC supervisiones.kw_departamento_docentes_index ?,?', [$departamento->id, $semestre]);

        dd($docentes);
        return view('supervisiones.s04.index', compact('docentes'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Escuela $escuela, Request $request)
    {
        $semestre = $this->inicializarSemestre($request);
        $docentes_teoria = $escuela->cursos_programados()->select('TrabajadorTeoria')->where('semestre', $semestre)->distinct('TrabajadorTeoria')->pluck('TrabajadorTeoria');
        $docentes_practica = $escuela->cursos_programados_grupo()->select('Trabajador')->where('semestre', $semestre)->distinct('Trabajador')->pluck('Trabajador');
        $docentes = $docentes_teoria->merge($docentes_practica)->unique();

        $docentes = Trabajador::select('NombreCompleto as nombres', 'Trabajador as id')->whereIn('Trabajador', $docentes->all())->get();

        return view('supervisiones.s04.create', compact('docentes','escuela'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show()
    {


    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit()
    {

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy()
    {

    }
}
