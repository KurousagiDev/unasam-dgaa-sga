<?php

namespace App\Http\Controllers\Web\Departamento\Supervision;

use PDF;
use App\Acta;
use App\Semestre;
use App\Trabajador;
use App\Http\Requests;
use App\CursoProgramado;
use Illuminate\Http\Request;

use App\DepartamentoAcademico;
use App\Traits\AsignaVariables;
use App\Http\Controllers\Controller;

class ActasController extends Controller
{
    use AsignaVariables;
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($departamento_academico, Request $request)
    {
        $departamento_academico = DepartamentoAcademico::findOrFail($departamento_academico);
        $semestre = $this->inicializarSemestre($request);
        $departamentos = user()->departamentos;

        $semestres = Semestre::where('Semestre', '>=', '2016-1')->orderBy('Semestre', 'Desc')->get();

        // return $trabajadores;

        return view('app.autoridades.director_departamento.supervision.validacion.index', compact('semestre', 'departamento_academico', 'departamentos', 'semestres'));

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
        $semestre = $this->inicializarSemestre($request);
        $docente = Trabajador::select('NombreCompleto','Trabajador')->where('Trabajador', $trabajador)->first();

        $docente->cursos = $docente->cursoprogramado($semestre)
            ->select('CursoProgramado.CursoProgramado', 'CursoProgramado.Escuela', 'CursoProgramado.Curricula', 'CursoProgramado.Curso', 'CursoProgramado.Seccion', 'CursoProgramado.Semestre')
            ->get();
            $docente->cursos->map(function ($curso) use ($semestre) {
            $curso->acta = Acta::where('curso_programado_id', $curso->CursoProgramado)->first();
            $curso->nombre_curso = $curso->datoscurso->Nombre;
            $curso->escuela;
            unset($curso->datoscurso);
		$curso->datoscurso = null;
            return $curso;
        });
        $docente->resumen = collect([
            'total' => $docente->cursoprogramado($semestre)->count(),
            'actas' => $docente->cursos->filter(function ($curso) {
                return $curso->acta->aprobado;
            })->count()
        ]);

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

