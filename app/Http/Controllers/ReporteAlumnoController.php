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
            $formula->valor = $nota_bd?$nota_bd->valor:21;
            $formula->nota = $formula->valor * $formula->peso;
        });
        //dd($formulas);
        return PDF::loadView('pages.alumno.notas.show', compact('notas', 'semestre', 'alumno', 'cursos', 'formulas'))
            ->setPaper('a4')
            ->stream('Boleta de notas - ' . $alumno->id);
    }
}

/**
 * TODO
 *
 * Ficha del estudiante Titulo: Ficha de Datos Informativos del Estudiante
 */