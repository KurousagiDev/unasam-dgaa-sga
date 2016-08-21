<?php

namespace App\Http\Controllers;

use App\Alumno;

use App\Ciclo;
use App\Http\Requests\MatriculaRequest;
use App\Matricula;
use App\Semestre;
use Carbon\Carbon;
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
