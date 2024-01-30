<?php

namespace App\Http\Controllers\Web\Pronabec;

use App\Alumno;
use App\Curricula;
use App\Curso;
use App\Escuela;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Semestre;
use DB;
use PDF;

class CursosDictadosController extends Controller
{
    public function index()
    {
        $escuela_id = request()->get('escuela_id', user()->escuelas->first()->id);

        $escuela = Escuela::find($escuela_id);
        $primera_curricula = Curricula::where(DB::raw('CAST (Escuela AS INT)'), $escuela_id)->orderBy('Activo', 'DESC')->orderBy('Vigente')->first();

        $curricula_id = request()->get('curricula_id', $primera_curricula->Curricula);

        $cursos = Curso::select('Curso.*')
            ->join('Ciclo', 'Curso.Ciclo', '=', 'Ciclo.Ciclo')->where(DB::raw('CAST (Curso.Escuela AS INT)'), $escuela_id)
            ->where('Curso.Curricula', $curricula_id)->orderBy('Ciclo.id')->get();

        $semestres = Semestre::where('Semestre', '>=', '2010-1')->orderBy('Semestre')->get();
        $semestre_id = $this->inicializarSemestre();
        return view('app.pronabec.cursos_dictados.index', compact('escuela_id', 'cursos', 'semestres', 'semestre_id'));
    }

    public function show()
    {
        $alumno = Alumno::findOrFail(request()->get('alumno_id'));
        $escuela_id = request()->get('escuela_id', user()->escuelas->first()->id);
        $escuela = Escuela::findOrFail($escuela_id);
        $cursos = request()->get('cursos', []);
        $semestres = request()->get('semestres', []);
        $cursos_dictados = DB::connection('sqlsrv')->select('EXEC sga.kw_pronabec_cursos_dictados ?, ?, ?', [
            $escuela_id, implode(',', $cursos), implode(',', $semestres)
        ]);
        $cursos_dictados = $this->codificaUtf($cursos_dictados);

        $cursos_dictados_alumno = DB::connection('sqlsrv')->select('EXEC sga.kw_pronabec_cursos_dictados_alumno ?, ?, ?, ?', [
            $alumno->codigo, $escuela_id, implode(',', $cursos), implode(',', $semestres)
        ]);
        $cursos_dictados_alumno = $this->codificaUtf($cursos_dictados_alumno);
        $cursos = Curso::whereIn('id', $cursos)->get();

        return PDF::loadView('app.pronabec.cursos_dictados.print', compact('cursos_dictados', 'cursos_dictados_alumno', 'alumno', 'cursos', 'semestres', 'escuela'))
        ->setPaper('A4')->stream('Reporte de cursos dictados - ' . $alumno->codigo . ' - ' . $alumno->NombreCompleto . '.pdf');
    }
}
