<?php

namespace App\Http\Controllers\Api\Tutoria\Escuela;

use App\Escuela;
use App\Http\Requests\EscuelaRequest as Request;
use App\Http\Controllers\Controller;
use App\Semestre;
use DB;

class ReportesController extends Controller
{
    public function consolidados(Escuela $escuela, Request $request)
    {
        $semestre = $this->inicializarSemestre($request);

        $alumnos = DB::connection('sqlsrv')->select('EXEC tutoria.kw_reportes_escuela_consolidado_alumnos ?,?', [$escuela->id, $semestre]);
        $cursos = DB::connection('sqlsrv')->select('EXEC tutoria.kw_reportes_escuela_consolidado_cursos ?,?', [$escuela->id, $semestre]);
        $docentes = DB::connection('sqlsrv')->select('EXEC tutoria.kw_reportes_escuela_consolidado_docentes ?,?', [$escuela->id, $semestre]);

        $alumnos = $this->convierteConsultaAObjeto($alumnos);
        $cursos = $this->convierteConsultaAObjeto($cursos);
        $docentes = $this->convierteConsultaAObjeto($docentes);

        $semestre = Semestre::select('Semestre as nombre', 'Semestre as id')->where('Semestre', $semestre)->firstOrFail();

        return compact('alumnos', 'cursos', 'escuela', 'semestre', 'docentes');
    }


    public function alumnos(Escuela $escuela, Request $request)
    {
        $semestre = $this->inicializarSemestre($request);

        $alumnos = DB::connection('sqlsrv')->select('EXEC tutoria.kw_reportes_escuela_alumnos ?,?', [$escuela->id, $semestre]);
        $alumnos = $this->convierteConsultaAObjeto($alumnos);

        $semestre = Semestre::select('Semestre as nombre', 'Semestre as id')->where('Semestre', $semestre)->firstOrFail();

        return compact('alumnos','escuela', 'semestre');
    }
}