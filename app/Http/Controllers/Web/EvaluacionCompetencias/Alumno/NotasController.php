<?php

namespace App\Http\Controllers\Web\EvaluacionCompetencias\Alumno;

use App\Alumno;
use App\Traits\AsignaVariables;
use Illuminate\Http\Request;
use DB;
use App\Http\Requests;
use App\Http\Controllers\Controller;

class NotasController extends Controller
{
    use AsignaVariables;

    public function index (Alumno $alumno)
    {

        $cursos = DB::connection('sqlsrv')->select('EXEC sga.kw_evaluacion_competencias_alumno_listar_cursos_programados ?', [$alumno->id]);
        $cursos = $this->convierteConsultaAObjeto($cursos);

        foreach ($cursos as $curso){
            $curso->indicadores = DB::connection('sqlsrv')->select('EXEC sga.kw_evaluacion_competencias_notas_listar_indicadores ?', [$curso->curso_programado_id]);
            $curso->indicadores = $this->convierteConsultaAObjeto($curso->indicadores);
            $curso->indicadores = $curso->indicadores->groupBy('capacidad_id')->values();
            $curso->notas = DB::connection('sqlsrv')->select('EXEC sga.kw_evaluacion_competencias_alumno_listar_notas ?,?', [$curso->curso_programado_id, $alumno->id]);
            $curso->notas = $this->convierteConsultaAObjeto($curso->notas);
            $curso->notas->map(function ($n) {
                return $n->valor = (int)$n->valor;
            });
        }
        return view('evaluacion_competencias.alumnos.show',compact('cursos','alumno'));
    }
}
