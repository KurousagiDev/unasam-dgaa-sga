<?php

namespace App\Http\Controllers\Web\Escuela\Horario;

use App\Escuela;
use App\Traits\AsignaVariables;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use DB;

class InconsistenciasController extends Controller
{
    use AsignaVariables;

    public function index(Escuela $escuela)
    {
        return view('app.escuela.horario.inconsistencias.index', compact('escuela'));
    }

    public function consistenciaHoras(Escuela $escuela, Request $request)
    {
        $semestre = $this->inicializarSemestre($request);


        return view('app.escuela.horario.inconsistencias.consistencia_horas', compact('escuela', 'semestre'));
    }
}
