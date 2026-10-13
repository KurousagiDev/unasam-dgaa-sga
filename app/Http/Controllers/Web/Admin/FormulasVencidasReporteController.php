<?php

namespace App\Http\Controllers\Web\Admin;

use App\CursoProgramado;
use App\Escuela;
use App\Formula;
use App\FormulaHabilitacion;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;

class FormulasVencidasReporteController extends Controller
{
    /**
     * Consolidado por escuela: fórmulas vencidas vs reprogramadas (habilitadas) en el semestre.
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $semestre = $request->get('semestre', config('settings.semestre'));

        $escuelas = user()->escuelas()->orderBy('nombre', 'Asc')->get();
        $filas = [];

        if ($escuelas->count() > 0) {
            $codes = $escuelas->pluck('escuela_id')->filter()->values()->all();
            $codeToId = $escuelas->pluck('id', 'escuela_id');

            $cursos = CursoProgramado::select('CursoProgramado', 'Escuela')
                ->whereIn('Escuela', $codes)
                ->where('Semestre', $semestre)
                ->get();

            $cursoAEscuela = [];
            foreach ($cursos as $curso) {
                $cursoAEscuela[$curso->CursoProgramado] = $codeToId->get($curso->Escuela);
            }

            $cursoIds = $cursos->pluck('CursoProgramado')->all();
            $vencidasPorEscuela = [];
            $hoy = Carbon::today()->startOfDay();

            if (count($cursoIds) > 0) {
                $formulas = Formula::whereIn('curso_programado_id', $cursoIds)
                    ->where('tipo', 1)
                    ->get();

                foreach ($formulas as $formula) {
                    $efectivo = $formula->modificableHastaEfectivo();
                    if (!$efectivo || $efectivo->gte($hoy)) {
                        continue;
                    }
                    $escuelaId = isset($cursoAEscuela[$formula->curso_programado_id])
                        ? $cursoAEscuela[$formula->curso_programado_id]
                        : null;
                    if (!$escuelaId) {
                        continue;
                    }
                    if (!isset($vencidasPorEscuela[$escuelaId])) {
                        $vencidasPorEscuela[$escuelaId] = 0;
                    }
                    $vencidasPorEscuela[$escuelaId]++;
                }
            }

            $reprogramadasPorEscuela = FormulaHabilitacion::whereIn('escuela_id', $escuelas->pluck('id')->all())
                ->where('semestre', $semestre)
                ->selectRaw('escuela_id, count(*) as total')
                ->groupBy('escuela_id')
                ->pluck('total', 'escuela_id');

            foreach ($escuelas as $escuela) {
                $vencidas = isset($vencidasPorEscuela[$escuela->id]) ? (int) $vencidasPorEscuela[$escuela->id] : 0;
                $reprogramadas = (int) $reprogramadasPorEscuela->get($escuela->id, 0);
                $filas[] = [
                    'id' => $escuela->id,
                    'nombre' => $escuela->nombre,
                    'escuela_id' => $escuela->escuela_id,
                    'vencidas' => $vencidas,
                    'reprogramadas' => $reprogramadas,
                    'url' => route('escuela.habilitar_formulas.index', [$escuela, 'semestre' => $semestre]),
                ];
            }

            usort($filas, function ($a, $b) {
                if ($a['vencidas'] === $b['vencidas']) {
                    return strcmp($a['nombre'], $b['nombre']);
                }
                return $b['vencidas'] - $a['vencidas'];
            });
        }

        $totales = [
            'vencidas' => array_sum(array_column($filas, 'vencidas')),
            'reprogramadas' => array_sum(array_column($filas, 'reprogramadas')),
            'escuelas' => count($filas),
            'con_vencidas' => count(array_filter($filas, function ($f) {
                return $f['vencidas'] > 0;
            })),
        ];

        return view('pages.admin.formulas_vencidas_reporte.index', compact(
            'filas', 'semestre', 'totales'
        ));
    }
}
