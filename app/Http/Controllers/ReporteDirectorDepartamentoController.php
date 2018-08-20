<?php

namespace App\Http\Controllers;

use App\CursoProgramado;
use App\DepartamentoAcademico;
use App\Formula;
use App\Trabajador;
use App\Silabo;
use DB;
use PDF;
use App\Http\Requests\DepartamentoRequest as Request;

use App\Http\Requests;

class ReporteDirectorDepartamentoController extends Controller
{

    /**
     * Pagina principal alternativas docentes
     *
     * @param DepartamentoAcademico $departamentoacademico
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function  alternativasMismoDocente(DepartamentoAcademico $departamentoacademico)
    {
        $alternativas_curso = collect(DB::connection('sqlsrv')->select('EXEC kw_alumnos_mismo_alternativas_curso_departamento ?', [$departamentoacademico->id]));

        $alternativas_curso->map(function ($curso) {
            $curso->docente = utf8_encode($curso->docente);
            $curso->nombre_curso = utf8_encode($curso->nombre_curso);
            $curso->departamento = utf8_encode($curso->departamento);
        });

        $alternativas_docente = collect(DB::connection('sqlsrv')->select('EXEC kw_alumnos_mismo_alternativas_docente_departamento ?', [$departamentoacademico->id]));

        $alternativas_docente->map(function ($curso) {
            $curso->docente = utf8_encode($curso->docente);
            $curso->nombre_curso = utf8_encode($curso->nombre_curso);
            $curso->departamento = utf8_encode($curso->departamento);
        });
        $departamentos = user()->departamentos()->orderBy('Nombre', 'Asc')->get();
        $departamento = $departamentoacademico;
        return view('pages.director_departamento.alternativas_mismodocente.create',
            compact('alternativas_curso', 'alternativas_docente', 'departamentos', 'departamento'));
    }

    /**
     * Reporte alternativas docentes
     *
     * @param DepartamentoAcademico $departamentoacademico
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function  alternativasMismoDocenteShow(DepartamentoAcademico $departamentoacademico)
    {
        $alternativas_curso = collect(DB::connection('sqlsrv')->select('EXEC kw_alumnos_mismo_alternativas_curso_departamento ?', [$departamentoacademico->id]));

        $alternativas_curso->map(function ($curso) {
            $curso->docente = utf8_encode($curso->docente);
            $curso->nombre_curso = utf8_encode($curso->nombre_curso);
        });

        $alternativas_docente = collect(DB::connection('sqlsrv')->select('EXEC kw_alumnos_mismo_alternativas_docente_departamento ?', [$departamentoacademico->id]));

        $alternativas_docente->map(function ($curso) {
            $curso->docente = utf8_encode($curso->docente);
            $curso->nombre_curso = utf8_encode($curso->nombre_curso);
        });
        $departamento = $departamentoacademico;
        $semestre = config('settings')->semestre;

        return PDF::loadView('pages.director_departamento.alternativas_mismodocente.show',
            compact('alternativas_curso', 'alternativas_docente', 'departamento', 'semestre'))->setOption('footer-center', 'P-[page]')
            ->stream('Alternativas docentes - ' . $departamento->nombre . '.pdf');;
    }
}
