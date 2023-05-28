<?php

namespace App\Http\Controllers\Web\Departamento;


use App\DepartamentoAcademico;
use App\Http\Requests\DepartamentoRequest as Request;
use App\Http\Controllers\Controller;
use App\Semestre;
use DB;

class ReportesController extends Controller
{
    public function cursos($departamento, Request $request)
    {
        $departamento = DepartamentoAcademico::findOrFail($departamento);
        $semestre = $this->inicializarSemestre();

        $cursos = $this->convierteConsultaAObjeto(DB::connection('sqlsrv')->select('EXEC sga.kw_departamento_cursos_index ?, ?', [$departamento->id, $semestre]));
        $semestres = Semestre::select('Semestre as id', 'Semestre as nombre', 'orden')->orderBy('orden', 'DESC')->get();
        return view('app.departamento.reportes.cursos', compact('departamento', 'semestre', 'cursos', 'semestres'));
    }

}
