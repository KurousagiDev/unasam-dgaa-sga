<?php

namespace App\Http\Controllers\Web\EvaluacionCompetencias\Trabajador;

use App\CursoProgramado;
use App\Trabajador;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class ReportesController extends Controller
{
    public function notas (Trabajador $trabajador)
    {
        return view('evaluacion_competencias.trabajador.reportes.notas', compact('trabajador'));
    }

    public function carga(Trabajador $trabajador , $carga)
    {
        $carga = CursoProgramado::findOrFail($carga);
        $capacidades = $this->convierteModelosAObjeto($carga->datoscurso->capacidades()
            ->with(['indicadores' => function($q) use ($carga){
                return $q->where('curso_programado_id', $carga->CursoProgramado);
            },'niveles' => function($q) use ($carga){
                return $q->where('curso_programado_id', $carga->CursoProgramado);
            }])->get());

        return view('evaluacion_competencias.trabajador.reportes.carga', compact('carga','capacidades'));

    }
}
