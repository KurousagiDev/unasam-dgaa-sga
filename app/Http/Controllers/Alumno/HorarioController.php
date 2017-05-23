<?php

namespace App\Http\Controllers\Alumno;

use App\Alumno;
use DB;
use App\Models\Maestros\Semestre;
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
    public function index()
    {
        //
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
    public function show(Alumno $alumno, $id)
    {
        $semestre = Semestre::findOrFail($id);
        $horario = DB::connection('sqlsrv')->selectOne("exec spIT_CAReporteHorarioAlumnoZet ?,?,?",
            ['01', $semestre->Semestre, $alumno->getId()]);

        $horario = collect(DB::connection('sqlsrv')->select("exec kw_alumno_horario_personalizado ?,?",
            [$alumno->getId(), $semestre->Semestre]))->groupBy('Horario');

        return view('app.alumno.horario.show', compact('horario', 'semestre', 'alumno'));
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
