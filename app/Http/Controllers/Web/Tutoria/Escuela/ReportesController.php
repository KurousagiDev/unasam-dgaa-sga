<?php

namespace App\Http\Controllers\Web\Tutoria\Escuela;

use App\Escuela;
use App\Http\Requests\EscuelaRequest as Request;
use App\Http\Controllers\Controller;
use DB;

class ReportesController extends Controller
{
    public function consolidadoAlumnoCurso(Escuela $escuela, Request $request)
    {
        $semestre = $this->inicializarSemestre($request);

        return view('tutoria.escuela.reportes.consolidado_alumno_curso', compact('escuela', 'semestre'));
    }
}
