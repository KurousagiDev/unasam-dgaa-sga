<?php

namespace App\Http\Controllers\Web\Admin;

use App\Acta;
use App\CursoProgramado;
use App\Formula;
use App\Http\Controllers\Controller;
use App\Models\Sga\Silabo;
use App\Semestre;
use Illuminate\Http\Request;

class PreactasPendientesReporteController extends Controller
{
    /**
     * Consolidado por escuela: preactas no validadas del semestre.
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $semestre = $this->semestreDesdeRequest($request);
        $semestres = Semestre::orderBy('Semestre', 'Desc')->get();
        $escuelas = user()->escuelas()->orderBy('nombre', 'Asc')->get();
        $filas = [];
        $totales = [
            'escuelas' => 0,
            'con_pendientes' => 0,
            'cursos_programados' => 0,
            'actas_validadas' => 0,
            'no_validadas' => 0,
            'actas_transferidas' => 0,
            'no_transferidas' => 0,
            'transferidas_sin_validar' => 0,
            'formulas' => 0,
            'silabos' => 0,
        ];

        if ($escuelas->count() > 0) {
            $codes = $escuelas->pluck('escuela_id')->filter()->values()->all();
            $codeToId = $escuelas->pluck('id', 'escuela_id');
            $acumulado = [];

            foreach ($escuelas as $escuela) {
                $acumulado[$escuela->id] = [
                    'programados' => 0,
                    'validadas' => 0,
                    'no_validadas' => 0,
                    'transferidas' => 0,
                    'no_transferidas' => 0,
                    'transferidas_sin_validar' => 0,
                    'formulas' => 0,
                    'silabos' => 0,
                ];
            }

            $cursos = count($codes)
                ? CursoProgramado::select('CursoProgramado', 'Escuela')
                    ->whereIn('Escuela', $codes)
                    ->where('Semestre', $semestre)
                    ->get()
                : collect([]);

            $cursoAEscuela = [];
            foreach ($cursos as $curso) {
                $escuelaId = $codeToId->get($curso->Escuela);
                if (!$escuelaId) {
                    continue;
                }
                $cursoAEscuela[$curso->CursoProgramado] = $escuelaId;
            }

            $cursoIds = collect(array_keys($cursoAEscuela))->values();
            $validados = $this->mapaCursosConRegistro(
                Acta::where('semestre', $semestre)->where('aprobado', 1),
                'curso_programado_id',
                $cursoIds
            );
            $transferidos = $this->mapaCursosConRegistro(
                Acta::where('semestre', $semestre),
                'curso_programado_id',
                $cursoIds
            );
            $formulas = $this->mapaCursosConRegistro(
                Formula::query(),
                'curso_programado_id',
                $cursoIds
            );
            $silabos = $this->mapaCursosConRegistro(
                Silabo::query(),
                'CursoProgramado',
                $cursoIds
            );

            foreach ($cursoAEscuela as $cursoId => $escuelaId) {
                $acumulado[$escuelaId]['programados']++;
                if (isset($validados[$cursoId])) {
                    $acumulado[$escuelaId]['validadas']++;
                } else {
                    $acumulado[$escuelaId]['no_validadas']++;
                    if (isset($transferidos[$cursoId])) {
                        $acumulado[$escuelaId]['transferidas_sin_validar']++;
                    } else {
                        $acumulado[$escuelaId]['no_transferidas']++;
                    }
                }
                if (isset($transferidos[$cursoId])) {
                    $acumulado[$escuelaId]['transferidas']++;
                }
                if (isset($formulas[$cursoId])) {
                    $acumulado[$escuelaId]['formulas']++;
                }
                if (isset($silabos[$cursoId])) {
                    $acumulado[$escuelaId]['silabos']++;
                }
            }

            foreach ($escuelas as $escuela) {
                $fila = $acumulado[$escuela->id];
                $filas[] = [
                    'id' => $escuela->id,
                    'nombre' => $escuela->nombre,
                    'escuela_id' => $escuela->escuela_id,
                    'programados' => $fila['programados'],
                    'validadas' => $fila['validadas'],
                    'no_validadas' => $fila['no_validadas'],
                    'no_transferidas' => $fila['no_transferidas'],
                    'transferidas_sin_validar' => $fila['transferidas_sin_validar'],
                    'url' => route('escuela.preactas_pendientes.index', [$escuela, 'semestre' => $semestre]),
                ];

                $totales['cursos_programados'] += $fila['programados'];
                $totales['actas_validadas'] += $fila['validadas'];
                $totales['no_validadas'] += $fila['no_validadas'];
                $totales['actas_transferidas'] += $fila['transferidas'];
                $totales['no_transferidas'] += $fila['no_transferidas'];
                $totales['transferidas_sin_validar'] += $fila['transferidas_sin_validar'];
                $totales['formulas'] += $fila['formulas'];
                $totales['silabos'] += $fila['silabos'];
                if ($fila['no_validadas'] > 0) {
                    $totales['con_pendientes']++;
                }
            }

            usort($filas, function ($a, $b) {
                if ($a['no_validadas'] === $b['no_validadas']) {
                    return strcmp($a['nombre'], $b['nombre']);
                }
                return $b['no_validadas'] - $a['no_validadas'];
            });
        }

        $totales['escuelas'] = count($filas);

        return view('pages.admin.preactas_pendientes_reporte.index', compact(
            'filas', 'semestre', 'semestres', 'totales'
        ));
    }

    /**
     * @param Request $request
     * @return string
     */
    private function semestreDesdeRequest(Request $request)
    {
        $semestre = trim((string) $request->get('semestre', ''));

        return $semestre !== '' ? $semestre : config('settings.semestre');
    }

    /**
     * Mapa de cursos distintos que cumplen la consulta, en bloques de 1000 IDs.
     *
     * @param  \Illuminate\Database\Eloquent\Builder $query
     * @param  string $columna
     * @param  \Illuminate\Support\Collection $cursoIds
     * @return array
     */
    private function mapaCursosConRegistro($query, $columna, $cursoIds)
    {
        $mapa = [];
        if ($cursoIds->isEmpty()) {
            return $mapa;
        }

        foreach ($cursoIds->chunk(1000) as $chunk) {
            $ids = (clone $query)
                ->whereIn($columna, $chunk->values()->all())
                ->distinct()
                ->pluck($columna);
            foreach ($ids as $id) {
                $mapa[$id] = true;
            }
        }

        return $mapa;
    }
}
