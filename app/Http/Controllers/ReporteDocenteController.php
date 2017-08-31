<?php

namespace App\Http\Controllers;

use App\Curso;
use App\Models\Maestros\Semestre;
use App\Trabajador;
use PDF;
use DB;
use Illuminate\Http\Request;

use App\Http\Requests;

class ReporteDocenteController extends Controller
{
    public function horario(Trabajador $trabajador, Semestre $semestre)
    {
        $cabecera = DB::connection('sqlsrv')->select("spIT_CAReporteHorarioDocenteZetCabecera ?,?", array($trabajador->Trabajador, $semestre->Semestre));
        $horarios = DB::connection('sqlsrv')->select("spIT_CAReporteHorarioDocenteZetNuevo ?,?", array($trabajador->Trabajador, $semestre->Semestre));

        return PDF::loadView('pages.trabajador.horario.show', compact('trabajador', 'cabecera', 'horarios', 'semestre'))->stream();
    }

    public function carga(Trabajador $trabajador, Semestre $semestre)
    {
        $carga = DB::connection('sqlsrv')->select('spIT_CAReporteCarga ?,?,?,?,?,?', array('01', $trabajador->DepartamentoAcademico, $semestre->Semestre, 'C', $trabajador->Trabajador, 'N'));
        return PDF::loadView('pages.trabajador.carga.show', compact('trabajador', 'carga', 'semestre'))->stream();

    }

    public function reportes(Trabajador $trabajador)
    {
        return view('pages.trabajador.reportes_index', compact('trabajador'));
    }

    public function encuestaIndex(Trabajador $trabajador, Semestre $semestre)
    {
            $cursos = DB::connection('sqlsrv')->select('spIT_CAEncuestaReporte ?,?,?,?,?,?,?,?,?,?,?,?,?', [
                $semestre->Semestre, '01', '20', '', '', '', $trabajador->Trabajador, '', '', '', '', 'A', 'Y'
        ]);
        array_map(function($curso){
            return $curso->nombrecurso = utf8_encode($curso->nombrecurso);
        }, $cursos);
        return view('pages.trabajador.encuesta.index', compact('cursos', 'semestre', 'trabajador'));
    }

    public function encuestaShow(Trabajador $trabajador, Request $request)
    {
        $curso = json_decode($request->get('curso'));

        $resultados = DB::connection('sqlsrv')->select('spIT_CAEncuestaReporte ?,?,?,?,?,?,?,?,?,?,?,?,?', [
            $curso->semestre, $curso->sede, $curso->escuela, $curso->curricula, $curso->curso, $curso->seccion,
            $trabajador->Trabajador, '', '', '', '', 'F', 'C'
        ]);

        $datos_curso = Curso::where('Curso', $curso->curso)->where('Curricula', $curso->curricula)->where('Escuela', $curso->escuela)->firstOrFail();

        if ($request->has('pdf')) {
            return PDF::loadView('pages.trabajador.encuesta.print', compact('resultados', 'curso', 'trabajador', 'datos_curso'))
                ->stream('Resultados encuesta - ' . $curso->semestre . ' - ' . $datos_curso->Nombre . '.pdf');
        }
        return view('pages.trabajador.encuesta.show', compact('resultados', 'curso', 'trabajador', 'datos_curso'));
    }
}
