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

    public function index($semestre, $tipo, Request $request)
    {
        $rcruces = DB::connection('sqlsrv')->select('kv_cruces_horario_estudiantes_matriculas ? ,?', [$semestre, $tipo]);
        $rcruces = $this->convierteConsultaAObjeto($rcruces);
        $semestres = Semestre::all();
        if ($tipo == 'estudiantes') {
            $total = $rcruces->sum('num_estudiante');
            $total_cruces = $rcruces->sum('num_cruces_estudiantes');
            $total_sin_cruces = $total - $total_cruces;
            $titu3 = 'N° de estudiantes';
            $titu4 = 'N° de estudiantes con cruce de horario';
            $titu5 = 'N° de estudiantes sin cruce de horario';
            $tipos = 'estudiantes';
            $resumen_estadistico = collect([
                ['value' => $total_cruces, 'name' => 'Estudiantes con cruces de horario'],
                ['value' => $total_sin_cruces, 'name' => 'Estudiantes sin cruces de horario']]);
            $titulos = collect(['Estudiantes con cruces de horario', 'Estudiantes sin cruces de horario']);
        }
        if ($tipo == 'horas') {
            $total = $rcruces->sum('num_horas');
            $total_cruces = $rcruces->sum('num_cruces_horas');
            $total_sin_cruces = $total - $total_cruces;
            $titu3 = 'N° de horas';
            $titu4 = 'N° de horas con cruce de horario';
            $titu5 = 'N° de horas sin cruce de horario';
            $tipos = 'horas';
            $resumen_estadistico = collect([
                ['value' => $total_cruces, 'name' => 'Horas con cruces de horario'],
                ['value' => $total_sin_cruces, 'name' => 'Horas sin cruces de horario']]);
            $titulos = collect(['Horas con cruces de horario', 'Horas sin cruces de horario']);
        }
        $tipoc = $tipo;

        if ($request->has('pdf')) {
            return PDF::loadView('app.escuela.horario.cruces.print', compact('rcruces', 'total', 'total_cruces', 'total_sin_cruces', 'titu3', 'titu4', 'titu5', 'tipos', 'tipoc'))->stream();
        }
        return view('app.escuela.horario.cruces.index', compact('rcruces', 'total', 'total_cruces', 'total_sin_cruces', 'resumen_estadistico', 'titulos', 'semestres', 'semestre', 'titu3', 'titu4', 'titu5', 'tipos', 'tipoc'));
    }

    public function show($escuela, $semestre, Request $request)
    {
        $scruces = DB::connection('sqlsrv')->select('kv_cruces_horario_estudiantes ? ,?', [$escuela, $semestre]);
        $scruces = $this->convierteConsultaAObjeto($scruces);
        $semestres = Semestre::all();
        $escuelas = user()->escuelas;
        $escuela = user()->escuelas()->findOrFail($escuela);
        $testudiantes = $scruces->count();

        if ($request->has('pdf')) {
            return PDF::loadView('app.escuela.horario.cruces.show_print', compact('semestre', 'scruces', 'semestres', 'escuelas', 'escuela', 'testudiantes'))->stream();
        }
        return view('app.escuela.horario.cruces.show', compact('semestre', 'scruces', 'semestres', 'escuelas', 'testudiantes'));


    }


}
