<?php

namespace App\Http\Controllers;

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
}
