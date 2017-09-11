<?php

namespace App\Http\Controllers;

use App\CursoProgramado;
use App\DepartamentoAcademico;
use App\Formula;
use App\Trabajador;
use App\Silabo;
use DB;
use PDF;
use Illuminate\Http\Request;

use App\Http\Requests;

class ReporteDirectorDepartamentoController extends Controller
{
    public function formula(DepartamentoAcademico $departamentoacademico, Request $request)
    {
        $semestre = $request->has('semestre') ? $request->get('semestre') : config('settings')->semestre;
        $trabajadores = $departamentoacademico->trabajadores->lists('Trabajador');
        $docentes = CursoProgramado::select('TrabajadorTeoria')->whereIn('TrabajadorTeoria', $trabajadores)
            ->where('semestre', $semestre)->distinct()->lists('TrabajadorTeoria');
        $docentes = Trabajador::select('Trabajador','NombreCompleto','Nombre','ApellidoPaterno','ApellidoMaterno','Direccion')->whereIn('Trabajador', $docentes)->get();
        $docentes->map(function ($docente) use ($semestre) {
            $docente->NombreCompleto = utf8_encode($docente->NombreCompleto);
            $docente->Nombre = utf8_encode($docente->Nombre);
            $docente->ApellidoPaterno = utf8_encode($docente->ApellidoPaterno);
            $docente->ApellidoMaterno = utf8_encode($docente->ApellidoMaterno);
            $docente->Direccion = utf8_encode($docente->Direccion);
            $docente->cursos = $docente->cursoprogramado($semestre)->get();
            $docente->cursos->map(function ($curso) {
                $curso->datos = $curso->datoscurso;
                $curso->datos->Nombre = $curso->datoscurso->Nombre;
                $curso->datos->Mascara = utf8_encode($curso->datoscurso->Mascara);
                $curso->Nombre = utf8_encode($curso->Nombre);
                $curso->datos->nombre_equipo_especializado = utf8_encode($curso->datoscurso->nombre_equipo_especializado);
                $curso->revisado = $curso->checkIfFormulaRevisada();
                $curso->completado = $curso->checkIfFormulaCorrecta();
                $curso->silabo = Silabo::where([
                    'escuela_id' => $curso->Escuela,
                    'curricula' => $curso->Curricula,
                    'curso' => trim($curso->Curso),
                    'seccion' => $curso->Seccion,
                    'semestre' => config('settings')->semestre
                ])->first();
                $curso->formula = Formula::where('curso_programado_id', $curso->CursoProgramado)->where('variable_id', '0')->get();
                return $curso;
            });
            return $docente;
        });
        $departamentos = user()->departamentos;

        return view('pages.director_departamento.formula.index', compact('departamentos', 'departamentoacademico', 'docentes'));
    }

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
