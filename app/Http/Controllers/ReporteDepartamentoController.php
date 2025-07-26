<?php

namespace App\Http\Controllers;

use DB;
use PDF;
use App\Semestre;
use Illuminate\Http\Request;

class ReporteDepartamentoController extends Controller
{
    public function carga(Request $request)
    {
        $semestres = $this->listarSemestres();

        $semestre = $this->inicializarSemestre($request);
        $semestre = Semestre::find($semestre);

        $docentes = DB::connection('sqlsrv')->select('EXEC sga.kw_docente_todos_carga_index ?', [$semestre->Semestre]);
        $docentes = $this->convierteConsultaAObjeto($docentes);

        return PDF::loadView('app.departamento.reportes.carga', compact('semestres', 'semestre', 'docentes'))->stream('Resumen de carga académica - ' . $semestre->Semestre . '.pdf');
    }   
   
}
