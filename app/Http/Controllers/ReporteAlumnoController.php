<?php

namespace App\Http\Controllers;

use App\Alumno;
use App\CursoProgramado;
use App\Rendimiento;
use App\Formula;
use App\Nota;
use App\Semestre;
use PDF;
use Illuminate\Http\Request;

use App\Http\Requests;
use Illuminate\Support\Facades\DB;

class ReporteAlumnoController extends Controller
{
    public function notas(Alumno $alumno, Semestre $semestre)
    {
        $cursos_programados = Rendimiento::cursosProgramados($alumno, $semestre)->pluck('CursoProgramado');

        $cursos = CursoProgramado::whereIn('CursoProgramado', $cursos_programados)->get();


        $formulas = Formula::whereIn('curso_programado_id', $cursos_programados)->where('tipo', '1')->get();
        $notas = Nota::whereIn('formula_id', $formulas->pluck('id'))->where('alumno', $alumno->id)->get();

        $formulas->map(function ($formula) use ($notas, $alumno) {
            $nota_bd = $notas->whereLoose('alumno', $alumno->id)->whereLoose('formula_id', $formula->id)->first();
            $formula->valor = $nota_bd ? $nota_bd->valor : 21;
            $formula->nota = $formula->valor * $formula->peso;
        });
        //dd($formulas);
        return PDF::loadView('pages.alumno.notas.show', compact('notas', 'semestre', 'alumno', 'cursos', 'formulas'))
            ->setPaper('a4')
            ->stream('Boleta de notas - ' . $alumno->id);
    }


    public function cuartaMatricula(Alumno $alumno)
    {
        $matriculas = Rendimiento::select('Semestre')->where('Alumno', $alumno->alumno)->where('TipoAprobado', 'M')
            ->where('Curricula', $alumno->Curricula)->where('Escuela', $alumno->Escuela)
            ->where('Semestre', 'not like', '%-0')->distinct()->get();

        $cursosDesaprobados = Rendimiento::select('Escuela', 'Curricula', 'Curso')
            ->where('Alumno', $alumno->alumno)->where('TipoAprobado', 'M')
            ->where('Curricula', $alumno->Curricula)->where('Escuela', $alumno->Escuela)
            ->where('Vez', '>', '1')->distinct()->get();
$query = "SELECT DISTINCT Escuela, Curricula, Curso FROM Rendimiento WHERE Alumno = '00.0018.N.AC' and [TipoAprobado] = 'M' and [Curricula] = '04' and [Escuela] = '09' AND (Vez > 1 OR (Vez = 1 AND Promedio < 11 AND Semestre != '2016-1'));
";
        dd($cursosDesaprobados);

        $semestres = (object)[
            'minimo' => $matriculas->min('Semestre'),
            'maximo' => $matriculas->max('Semestre'),
            'total_semestres' => $matriculas->count(),
            'total_anios' => (int)round($matriculas->count() / 2)
        ];

        return PDF::loadView('pages.reportes.ficha_cuarta_matricula', compact('alumno', 'semestres'))
            ->setPaper('a4')
            ->stream('Ficha de datos de cuarta matrícula - ' . $alumno->NombreCompleto);
    }
}

/**
 * TODO
 *
 * Ficha del estudiante Titulo: Ficha de Datos Informativos del Estudiante
 */