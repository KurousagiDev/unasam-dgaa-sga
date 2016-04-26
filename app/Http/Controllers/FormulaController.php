<?php

namespace App\Http\Controllers;

use App\Formula;
use Illuminate\Http\Request;

use App\Http\Requests;

class FormulaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('pages.formula.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $cursos = user()->cursoprogramado(config('settings')->semestre)->get();
        $semestres = user()->cursoprogramado()->select('Semestre')->orderBy('Semestre', 'desc')->distinct()->get()->lists('Semestre');
        $cursos->map(function ($curso, $key) {
            return [
                $curso->escuela_id = $curso->Escuela,
                $curso->nombre_docente = $curso->Nombredocente,
                $curso->nombre_escuela = $curso->escuela->nombre,
                $curso->nombre_curso = $curso->datoscurso->Nombre,
                $curso->curricula = $curso->Curricula,
                $curso->curso = trim($curso->Curso),
                $curso->docente = $curso->Trabajador,
                $curso->seccion = $curso->Seccion,
                $curso->curso_programado_id = $curso->CursoProgramado,
                $curso->variables = Formula::where('curso_programado_id', $curso->CursoProgramado)->get()
            ];
        });
        return view('pages.formula.create', compact('cursos', 'semestres'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        foreach ($request->get('variables') as $variable) {
            Formula::create([
                'curso_programado_id' => $request->get('curso_programado_id'),
                'variable' => $variable['variable'],
                'peso' => $variable['peso'],
                'descripcion' => $variable['descripcion']
            ]);
        }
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
