<?php

namespace App\Http\Controllers\Web\Tutoria\Escuela;

use App\Escuela;
use App\Http\Requests\EscuelaRequest as Request;
use App\Http\Controllers\Controller;
use DB;

class ReportesController extends Controller
{
    public function consolidados(Request $request)
    {
        $semestre = $this->inicializarSemestre($request);

        return view('tutoria.escuela.reportes.consolidados', compact('semestre'));
    }

    public function documentos (Request $request)
    {
        return view('tutoria.escuela.reportes.documentos', compact('semestre'));

    }
}
