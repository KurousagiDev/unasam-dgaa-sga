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
        $filtrado = $this->asignarVariable('filtrado', 1, $request);
        $semestre_inicial = $this->asignarVariable('semestre_inicial', '2014-1', $request);

        $cursos = DB::connection('sqlsrv')->select('EXEC sga.kw_escuela_horario_inconsistencias_consistencia_horas ?,?,?', [
            $semestre, $escuela->id, $filtrado
        ]);
        $cursos = $this->convierteConsultaAObjeto($cursos);

        list($escuelas, $semestres) = $this->inicializarSelectorEscuelas($semestre_inicial);

        return view('app.escuela.horario.inconsistencias.consistencia_horas',
                    compact('escuelas', 'escuela', 'semestres', 'semestre', 'cursos', 'filtrado'));
    }
}
