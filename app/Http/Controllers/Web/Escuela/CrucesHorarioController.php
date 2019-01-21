<?php

namespace App\Http\Controllers\Web\Escuela;

use App\Semestre;
use App\Traits\AsignaVariables;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use PDF;

class CrucesHorarioController extends Controller
{
    use AsignaVariables;
    public function index($semestre,$tipo,Request $request)
    {
        $rcruces=DB::connection('sqlsrv')->select('kv_cruces_horario_estudiantes_matriculas ? ,?',[$semestre,$tipo]);
        $rcruces=$this->convierteConsultaAObjeto($rcruces);
        $semestres=Semestre::all();
        if($tipo=='estudiantes'){
            $total=$rcruces->sum('num_estudiante');
            $total_cruces=$rcruces->sum('num_cruces_estudiantes');
            $total_sin_cruces=$total-$total_cruces;
            $titu3='N° de estudiantes';
            $titu4='N° de estudiantes con cruce de horario';
            $titu5='N° de estudiantes sin cruce de horario';
            $tipos='estudiantes';
        $resumen_estadistico=collect([
            ['value' => $total_cruces, 'name' => 'N° de estudiantes con cruces de horario'],
            ['value' => $total_sin_cruces, 'name' => 'N° de estudiantes con cruces de horario']]);
        $titulos = collect(['N° de estudiantes con cruces de horario', 'N° de estudiantes con cruces de horario']);
        }
        if($tipo=='matriculas'){
            $total=$rcruces->sum('num_matriculas');
            $total_cruces=$rcruces->sum('num_cruces_matriculas');
            $total_sin_cruces=$total-$total_cruces;
            $titu3='N° de matrículas';
            $titu4='N° de matrículas con cruce de horario';
            $titu5='N° de matrículas sin cruce de horario';
            $tipos='matrículas';
        $resumen_estadistico=collect([
            ['value' => $total_cruces, 'name' => 'N° de matrículas con cruces de horario'],
            ['value' => $total_sin_cruces, 'name' => 'N° de Matrículas sin cruces de horario']]);
        $titulos = collect(['Número de Matrículas con cruces de horario', 'Número de Matrículas sin cruces de horario']);
        }
        $tipoc=$tipo;

        if ($request->has('pdf')) {
            return PDF::loadView('app.escuela.horario.cruces.print', compact('rcruces','total','total_cruces','total_sin_cruces','titu3','titu4','titu5','tipos','tipoc'))->stream();
        }
        return view('app.escuela.horario.cruces.index', compact('rcruces','total','total_cruces','total_sin_cruces','resumen_estadistico','titulos','semestres','titu3','titu4','titu5','tipos','tipoc'));
    }


}
