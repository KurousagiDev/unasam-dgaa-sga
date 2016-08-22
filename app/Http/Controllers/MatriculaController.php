<?php

namespace App\Http\Controllers;

use App\Alumno;

use App\CargaLectiva;
use App\Ciclo;
use App\Http\Requests\MatriculaRequest;
use App\Matricula;
use App\Rendimiento;
use App\Semestre;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;

use App\Http\Requests;
use PDF;

class MatriculaController extends Controller
{
    /**
     * Retorna la lista de matriculas del alumno
     *
     * @param Alumno $alumno
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index(Alumno $alumno, MatriculaRequest $request)
    {
        $semestres = $alumno->rendimientos()->where('TipoAprobado', 'M')->select('Semestre')->distinct()->lists('Semestre');
        $ciclos = Ciclo::whereBetween('Valor', [1, 12])->orderBy('Valor')->get();
        return view('pages.alumno.matricula.index', compact('semestres', 'alumno', 'ciclos'));
    }

    /**
     * Retorna el formulario para crear un nuevo alumno
     *
     * @param Alumno $alumno
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function create(Alumno $alumno)
    {
        $semestre = config('settings')->semestre;
        $cursos_disponibles = collect(DB::connection('sqlsrv')
            ->select('EXEC kw_cursos_faltantes ?,?,?,?,?,?,?', ['121.2502.116', '25', '02', $semestre, 'E', 'A', 'Z']));
       // $horarios = Horario::all();

        $cursos_disponibles->map(function ($curso) use ($semestre) {
            $grupo = collect(DB::connection('sqlsrv')->select('EXEC kw_secciones_programadas ?,?,?,?,?,?',
                ['01', '25', '02', $curso->curso, '2015-2', 'B']));
            $grupo->map(function ($grupo) use ($curso, $semestre) {
                $grupo->horas = CargaLectiva::where('Escuela', $curso->escuela)->where('Curricula', $curso->curricula)
                    ->where('Curso', $curso->curso)->where('Semestre', $semestre)
                    ->where('Seccion', $grupo->seccion)->where('Grupo', $grupo->grupo)->pluck('Horario');
                $grupo->matriculados = Rendimiento::where('Escuela', $curso->escuela)->where('Curricula', $curso->curricula)
                    ->where('Curso', $curso->curso)->where('Semestre', $semestre)->where('TipoAprobado','M')
                    ->where('Seccion', $grupo->seccion)->count();
                $grupo->curso = $curso->nombre;
                return $grupo;
            });
            $curso->grupos = $grupo;
            $curso->seleccionado = false;
            $curso->class = '';
            return $curso;
        });


        //dd($cursos_disponibles);
        return view('pages.alumno.matricula.create', compact('alumno', 'cursos_disponibles'));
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

        $cursos = $alumno->rendimientos($semestre->Semestre)->get();

        $cursos->map(function ($curso) use ($alumno, $semestre) {
            $curso->veces = $alumno->rendimientos()->where('Promedio', '<', '11')
                ->where('Curso', $curso->Curso)->where('Semestre', '>=', '2015-1')
                ->where('Semestre', '!=', $semestre->Semestre)->count();
        });

        $matricula = Matricula::where('alumno', $alumno->getId())->where('semestre', $semestre->Semestre)->first();
        if (!$matricula) {
            $matricula = new Matricula;
            $matricula->fecha_creacion = $cursos->first() ? Carbon::parse($cursos->sortBy('FechaRegistro')->first()->FechaRegistro) : '1900-00-00';
            $matricula->usuario_creacion = $cursos->first() ? $cursos->sortBy('FechaRegistro')->first()->UsuarioRegistro : 'No encontrado';
            $matricula->usuario_modificacion = '';
            $matricula->codigo = '-----';
        }

        return PDF::loadView('pages.alumno.matricula.show', compact('cursos', 'alumno', 'semestre', 'matricula'))->stream('Ficha de matricula - ' . $alumno->getId() . '.pdf');
        // return view('pages.alumno.prematricula.show', compact('cursos', 'alumno', 'semestre'));
    }
}
