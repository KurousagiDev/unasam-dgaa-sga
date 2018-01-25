<?php

namespace App\Http\Controllers\Web\Departamento\Supervision;

use App\Acta;
use App\CursoProgramado;
use App\DepartamentoAcademico;
use App\Trabajador;
use PDF;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class ActasController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($departamento_academico, Request $request)
    {
        $departamento_academico = DepartamentoAcademico::findOrFail($departamento_academico);
        $semestre = $request->has('semestre') ? $request->get('semestre') : config('settings')->semestre;
        $departamentos = user()->departamentos;


        // return $trabajadores;

        return view('app.autoridades.director_departamento.supervision.validacion.index', compact('semestre', 'departamento_academico', 'departamentos'));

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
    public function show($departamento_academico, $trabajador, Request $request)
    {
        $departamento = DepartamentoAcademico::findOrFail($departamento_academico);
        $semestre = $request->has('semestre') ? $request->get('semestre') : config('settings')->semestre;
        $trabajador = Trabajador::select('NombreCompleto')->where('Trabajador', $trabajador)->first();

        $trabajador->cursos = $trabajador->cursoprogramado($semestre)
            ->select('CursoProgramado.CursoProgramado', 'CursoProgramado.Escuela', 'CursoProgramado.Curricula', 'CursoProgramado.Curso', 'CursoProgramado.Seccion', 'CursoProgramado.Semestre')
            ->get();
        $trabajador->viendo_cursos = false;
        $trabajador->cursos->map(function ($curso) use ($semestre) {
            $curso->acta = Acta::where('curso_programado_id', $curso->CursoProgramado)->first();
            $curso->nombre_curso = utf8_encode($curso->datoscurso->Nombre);
            $curso->escuela;
            unset($curso->datos_curso);
            return $curso;
        });
        $trabajador->resumen = collect([
            'total' => $trabajador->cursoprogramado($semestre)->count(),
            'actas' => $trabajador->cursos->filter(function ($curso) {
                return $curso->acta->aprobado;
            })->count()
        ]);
        $docente = $trabajador;
        return PDF::loadView('app.autoridades.director_departamento.supervision.validacion.show', compact('departamento', 'curso', 'semestre', 'docente'))
            ->stream('Contancia de verificación de preactas - ' . $docente->NombreCompleto . '.pdf');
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
