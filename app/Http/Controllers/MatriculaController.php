<?php

namespace App\Http\Controllers;

use App\Alumno;
use App\Semestre;
use App\Rendimiento;
use PDF;
use Illuminate\Http\Request;

use App\Http\Requests;

class MatriculaController extends Controller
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
     * @param Alumno $alumno
     * @param Semestre $semestre
     * @return \Illuminate\Http\Response
     * @internal param int $id
     */
    public function show(Alumno $alumno, $semestre)
    {
        $semestre = Semestre::findOrFail($semestre);

        if (user()->cannot('manage', [$alumno, guard()])) {
            abort(403);
        }

        $cursos = Rendimiento::where('Alumno', $alumno->id)->where('Semestre', $semestre->Semestre)
            ->where('TipoMatricula', 'M')->get();


        return PDF::loadView('pages.alumno.matricula.show', compact('cursos', 'alumno', 'semestre'))->stream();
       // return view('pages.alumno.matricula.show', compact('cursos', 'alumno', 'semestre'));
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
