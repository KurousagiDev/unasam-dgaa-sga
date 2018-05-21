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

        return PDF::loadView('pages.trabajador.horario.show', compact('trabajador', 'cabecera', 'horarios', 'semestre'))->stream('Horario - ' . $semestre->Semestre . ' - ' . $trabajador->NombreCompleto . '.pdf');
    }

    public function carga(Trabajador $trabajador, Semestre $semestre)
    {
        $carga = DB::connection('sqlsrv')->select('spIT_CAReporteCarga ?,?,?,?,?,?', array('01', $trabajador->DepartamentoAcademico, $semestre->Semestre, 'C', $trabajador->Trabajador, 'N'));
        return PDF::loadView('pages.trabajador.carga.show', compact('trabajador', 'carga', 'semestre'))->stream('Carga académica - ' . $semestre->Semestre . ' - ' . $trabajador->NombreCompleto . '.pdf');

    }

    public function cargaAll(Trabajador $trabajador)
    {
        $semestres = Semestre::where('Semestre', '>=', '2005-1')->get();
        foreach ($semestres as $semestre) {
            $semestre->carga = DB::connection('sqlsrv')->select('spIT_CAReporteCarga ?,?,?,?,?,?', array('01', $trabajador->DepartamentoAcademico, $semestre->Semestre, 'C', $trabajador->Trabajador, 'N'));
        }
        return PDF::loadView('pages.trabajador.carga.show_all', compact('trabajador', 'semestres'))->stream('Carga académica desde 2005-1 - ' . $trabajador->NombreCompleto . '.pdf');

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
        array_map(function ($curso) {
            $curso->nombrecurso = utf8_encode($curso->nombrecurso);
            $curso->ponderacion = $curso->totalalumnosencuesta * $curso->promedio;
            return $curso;
        }, $cursos);
        $cursos = collect($cursos);

        $resultado = 0;
        if ($cursos->sum('totalalumnosencuesta') > 0) {
            $resultado = round($cursos->sum('ponderacion') / $cursos->sum('totalalumnosencuesta'), 2);
        }
        switch ($resultado) {
            case $resultado >= 0 && $resultado < 25:
                $calificacion = 'Muy malo';
                break;
            case $resultado >= 25 && $resultado < 50:
                $calificacion = 'Malo';
                break;
            case $resultado >= 50 && $resultado < 65:
                $calificacion = 'Regular';
                break;
            case $resultado >= 65 && $resultado < 80:
                $calificacion = 'Bueno';
                break;
            case $resultado >= 80 && $resultado < 90:
                $calificacion = 'Muy bueno';
                break;
            case $resultado >= 90 && $resultado < 101:
                $calificacion = 'Sobresaliente';
                break;
            default:
                $calificacion = 'No calculado';
                break;
        }
        return view('app.trabajador.encuesta.index', compact('cursos', 'semestre', 'trabajador', 'calificacion'));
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
            return PDF::loadView('app.trabajador.encuesta.print', compact('resultados', 'curso', 'trabajador', 'datos_curso'))
                ->stream('Resultados encuesta - ' . $curso->semestre . ' - ' . $datos_curso->Nombre . '.pdf');
        }
        return view('app.trabajador.encuesta.show', compact('resultados', 'curso', 'trabajador', 'datos_curso'));
    }

    public function encuestaPrint(Trabajador $trabajador, Semestre $semestre)
    {
        $cursos = DB::connection('sqlsrv')->select('spIT_CAEncuestaReporte ?,?,?,?,?,?,?,?,?,?,?,?,?', [
            $semestre->Semestre, '01', '20', '', '', '', $trabajador->Trabajador, '', '', '', '', 'A', 'Y'
        ]);
        array_map(function ($curso) {
            $curso->nombrecurso = utf8_encode($curso->nombrecurso);
            $curso->ponderacion = $curso->totalalumnosencuesta * $curso->promedio;
            return $curso;
        }, $cursos);
        $cursos = collect($cursos);
        $resultado = 0;
        if ($cursos->sum('totalalumnosencuesta') > 0) {
            $resultado = round($cursos->sum('ponderacion') / $cursos->sum('totalalumnosencuesta'), 2);
        }

        switch ($resultado) {
            case $resultado >= 0 && $resultado < 25:
                $calificacion = 'Muy malo';
                break;
            case $resultado >= 25 && $resultado < 50:
                $calificacion = 'Malo';
                break;
            case $resultado >= 50 && $resultado < 65:
                $calificacion = 'Regular';
                break;
            case $resultado >= 65 && $resultado < 80:
                $calificacion = 'Bueno';
                break;
            case $resultado >= 80 && $resultado < 90:
                $calificacion = 'Muy bueno';
                break;
            case $resultado >= 90 && $resultado < 101:
                $calificacion = 'Sobresaliente';
                break;
            default:
                $calificacion = 'No calculado';
                break;
        }

        return PDF::loadView('app.trabajador.encuesta.index_print', compact('cursos', 'semestre', 'trabajador', 'calificacion'))
            ->stream('Resultados encuesta - ' . $semestre->Semestre . ' - ' . $trabajador->NombreCompleto . '.pdf');
    }
}
