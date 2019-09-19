<?php

namespace App\Http\Controllers\Web\Escuela;

use App\Escuela;
use App\Models\Alumno\Estado;
use App\Semestre;
use App\Traits\AsignaVariables;
use App\Http\Requests\EscuelaRequest as Request;
use DB;
use App\Http\Controllers\Controller;

class ReincorporacionController extends Controller
{
    use AsignaVariables;

    /**
     * Display a listing of the resource.
     *
     * @param Escuela $escuela
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Escuela $escuela, Request $request)
    {
        $semestre = $this->inicializarSemestre($request);
        $estado = $this->asignarVariable('estado', 42, $request);

        $reincorporaciones = DB::connection('sqlsrv')->select('EXEC sga.kw_escuela_alumnos_por_estado ?,?,?', [
            $semestre, $escuela->escuela_id, $estado
        ]);
        dd($reincorporaciones);
        $reincorporaciones = $this->convierteConsultaAObjeto($reincorporaciones);

        $escuelas = user()->escuelas()->orderBy('nombre', 'Asc')->get();
        $semestres = Semestre::where('Semestre', '>=', '2016-1')->orderBy('Semestre', 'Desc')->get();

        return view('app.escuela.reincorporacion.index', compact('semestre', 'escuela', 'reincorporaciones', 'escuelas', 'semestres'));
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

