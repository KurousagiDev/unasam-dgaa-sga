<?php

namespace App\Http\Controllers\Api\Departamento\Supervision;

use App\DepartamentoAcademico;
use App\Acta;
use App\Trabajador;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class ActasController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * Mirror de ReporteDirectorDepartamentoController@formula
     *
     * @param DepartamentoAcademico $departamentoacademico
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function index($departamento_academico, Request $request)
    {
        $departamento_academico = DepartamentoAcademico::findOrFail($departamento_academico);
        $semestre = $request->has('semestre') ? $request->get('semestre') : config('settings')->semestre;

        $docentes = Trabajador::conCarga($semestre)->select('Trabajador.Trabajador', 'Trabajador.NombreCompleto')
            ->where('DepartamentoAcademico', $departamento_academico->id)->distinct()->get();

        $docentes->map(function ($trabajador) use ($semestre) {
            $trabajador->NombreCompleto = utf8_encode($trabajador->NombreCompleto);
            $trabajador->cursos = $trabajador->cursoprogramado($semestre)
                ->select('CursoProgramado.CursoProgramado', 'CursoProgramado.Escuela', 'CursoProgramado.Curricula', 'CursoProgramado.Curso', 'CursoProgramado.Seccion', 'CursoProgramado.Semestre')
                ->get();
            $trabajador->viendo_cursos = false;
            $trabajador->cursos->map(function ($curso) use ($semestre) {
                $curso->acta = Acta::where('curso_programado_id', $curso->CursoProgramado)->first();
                $curso->nombre_curso = utf8_encode($curso->datoscurso->Nombre);
                $curso->escuela;
                unset($curso->datoscurso);
		$curso->datoscurso = null;
                return $curso;
            });
            $trabajador->resumen = collect([
                'total' => $trabajador->cursoprogramado($semestre)->count(),
                'actas' => $trabajador->cursos->filter(function ($curso) {
                    return $curso->acta?$curso->acta->aprobado:false;
                })->count()
            ]);
            return $trabajador;
        });
        return $docentes;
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
