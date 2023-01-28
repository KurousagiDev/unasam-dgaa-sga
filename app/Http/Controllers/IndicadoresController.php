<?php

namespace App\Http\Controllers;

use App\Cronograma;
use App\Escuela;
use App\Semestre;
use App\Silabo;
use PDF;
use DB;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Models\Indicadores\Calidad\Api\Grupo;
use App\Models\Indicadores\Calidad\Api\Requerimiento;

class IndicadoresController extends Controller
{

    public function api()
    {
        $grupos = Grupo::with(['requerimientos' => function ($q) {
            return $q->orderBy('numero')->orderBy('requerimiento');
        }])->get();
        $colores = [
            'mint', 'info', 'danger', 'warning', 'primary', 'pink'
        ];

        $escuelas = user()->escuelas()->with('facultad')->orderBy('nombre')->get();
        $departamentos = user()->departamentos()->with('facultad')->orderBy('nombre')->get();
        $facultades =  $escuelas->pluck('facultad')->flatten()->merge($departamentos->pluck('facultad')->flatten())->unique();
        $semestres = Semestre::orderBy('Semestre','DESC')->get();
        return view('indicadores.api.index', compact('grupos', 'colores', 'escuelas', 'departamentos', 'facultades', 'semestres'));
    }


    public function silabosPorSemana(Semestre $semestre, Request $request)
    {
        /*$this->validate($request, [
            'tipo' => 'in:week,day',
            'intervalo' => 'integer'
        ]);
        $tipo_intervalo = $request->has('tipo') ? $request->get('tipo') : 'week';
        if ($request->has('intervalo')) {
            $intervalo = $request->get('intervalo');
        } else {
            $intervalo = $tipo_intervalo == 'week' ? 1 : 2;
        }
        $escuelas = $request->has('escuelas') ? Escuela::whereIn('id', $request->get('escuelas'))->get() : Escuela::all();


        $cronograma = Cronograma::where('semestre', $semestre->Semestre)->first();

        $fecha = $cronograma->fecha_inicio;
        $fechas = collect();
        $silabos = collect();

        while ($fecha <= $cronograma->fecha_fin) {
            $fechas->push([
                'fecha' => $fecha->format('d/m/Y'),
                'fecha_raw' => $fecha->toDateString()
            ]);

            $tipo_intervalo == 'week' ? $fecha->addWeeks($intervalo) : $fecha->addDays($intervalo);
        }

        foreach ($escuelas as $escuela) {
            $data = collect();
            foreach ($fechas as $fecha) {
                $numero_silabos = Silabo::select('escuela_id', DB::raw('COUNT(*) as "numero"'))
                    ->where('escuela_id', $escuela->id)
                    ->where('semestre', '2016-2')->where('created_at', '<=', $fecha['fecha_raw'])
                    ->count();
                $data->push($numero_silabos);
            }

            $silabos->push([
                'name' => $escuela->nombre,
                'type' => 'line',
                'data' => $data
            ]);
        }


        $data_escuelas = $escuelas->pluck('nombre');
        $data_fechas = $fechas->pluck('fecha');
        $data_silabos = $silabos;

        return view('report.indicadores.silabos.ingresados_por_fecha', compact('escuelas', 'data_escuelas', 'data_fechas', 'data_silabos'));
        return PDF::loadView('report.indicadores.silabos.ingresados_por_fecha')->stream('Silabos ingresados por fecha - ' . $semestre->Semestre . '.pdf');*/
    }
}
