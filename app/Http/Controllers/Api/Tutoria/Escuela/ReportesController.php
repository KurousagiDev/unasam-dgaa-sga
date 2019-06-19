<?php

namespace App\Http\Controllers\Api\Tutoria\Escuela;

use App\Http\Requests\EscuelaRequest as Request;
use App\Http\Controllers\Controller;
use DB;

class ReportesController extends Controller
{
    public function consolidadoAlumnoCurso($escuela, Request $request)
    {
        $semestre = $this->inicializarSemestre($request);
        $alumnos = DB::connection('sqlsrv')->select('EXEC tutoria.kw_reportes_escuela_consolidado_alumnos_cursos_aprobados ?,?', [$escuela, $semestre]);
        list($escuelas, $semestres) = $this->inicializarSelectorEscuelas();

        return compact('escuelas', 'semestres', 'escuela', 'semestre', 'alumnos');
    }
}