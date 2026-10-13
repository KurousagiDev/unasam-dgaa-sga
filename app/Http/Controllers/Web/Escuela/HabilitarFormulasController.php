<?php

namespace App\Http\Controllers\Web\Escuela;

use App\CursoProgramado;
use App\Escuela;
use App\Formula;
use App\FormulaHabilitacion;
use App\Http\Controllers\Controller;
use App\Trabajador;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Storage;

class HabilitarFormulasController extends Controller
{
    /** Misma ventana que Formula::DIAS_MODIFICABLE (fecha_programada → modificable_hasta / primera habilitación). */
    const DIAS_DEFAULT = 7;

    /**
     * Lista cursos del semestre con fórmulas vencidas.
     *
     * @param Escuela $escuela
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Escuela $escuela, Request $request)
    {
        $this->authorizeForUser(user(), 'manage', $escuela);

        $escuelas = user()->escuelas()->orderBy('nombre', 'Asc')->get();
        $semestre = $request->get('semestre', config('settings.semestre'));

        $cursos = CursoProgramado::select(
            'CursoProgramado', 'Escuela', 'Curricula', 'Curso', 'Seccion', 'Semestre',
            'Trabajador', 'TrabajadorTeoria', 'Nombredocente'
        )
            ->where('Escuela', $escuela->escuela_id)
            ->where('Semestre', $semestre)
            ->get();

        $ids = $cursos->pluck('CursoProgramado')->toArray();
        $cursosConVencidas = [];

        if (count($ids) > 0) {
            $formulas = Formula::whereIn('curso_programado_id', $ids)
                ->where('tipo', 1)
                ->get();

            $hoy = Carbon::today()->startOfDay();
            $vencidasPorCurso = [];

            foreach ($formulas as $formula) {
                $efectivo = $formula->modificableHastaEfectivo();
                // Misma regla que notas: vencida cuando pasó modificable_hasta (sin días extra).
                if (!$efectivo || $efectivo->gte($hoy)) {
                    continue;
                }
                $cid = $formula->curso_programado_id;
                if (!isset($vencidasPorCurso[$cid])) {
                    $vencidasPorCurso[$cid] = [];
                }
                $vencidasPorCurso[$cid][] = [
                    'id' => $formula->id,
                    'variable' => $formula->variable,
                    'descripcion' => $formula->descripcion,
                    'fecha_programada' => $formula->fecha_programada,
                    'modificable_hasta' => $efectivo->format('d/m/Y'),
                    'modificable_hasta_ts' => $efectivo->timestamp,
                    'dias_vencida' => $efectivo->diffInDays($hoy),
                ];
            }

            foreach ($vencidasPorCurso as $cid => $lista) {
                usort($lista, function ($a, $b) {
                    return $a['modificable_hasta_ts'] - $b['modificable_hasta_ts'];
                });
                $vencidasPorCurso[$cid] = $lista;
            }

            $formulaIds = [];
            foreach ($vencidasPorCurso as $lista) {
                foreach ($lista as $item) {
                    $formulaIds[] = $item['id'];
                }
            }

            $habilitados = count($formulaIds)
                ? FormulaHabilitacion::whereIn('formula_id', $formulaIds)
                    ->where('semestre', $semestre)
                    ->get()
                    ->keyBy('formula_id')
                : collect();

            $trabajadorIds = $cursos->pluck('TrabajadorTeoria')->filter()->unique()->values()->all();
            $dniesDocente = count($trabajadorIds)
                ? Trabajador::whereIn('Trabajador', $trabajadorIds)->pluck('Dni', 'Trabajador')
                : collect();

            foreach ($cursos as $curso) {
                $cid = $curso->CursoProgramado;
                if (empty($vencidasPorCurso[$cid])) {
                    continue;
                }
                $datosCurso = $curso->datoscurso;
                $lista = [];
                foreach ($vencidasPorCurso[$cid] as $item) {
                    $hab = $habilitados->get($item['id']);
                    $item['ya_habilitado'] = (bool) $hab;
                    $item['habilitacion'] = $hab ? [
                        'hasta' => $hab->habilitado_hasta
                            ? Carbon::parse($hab->habilitado_hasta)->format('d/m/Y')
                            : null,
                        'desde' => $hab->habilitado_desde
                            ? Carbon::parse($hab->habilitado_desde)->format('d/m/Y')
                            : null,
                    ] : null;
                    $lista[] = $item;
                }
                $cursosConVencidas[] = [
                    'curso_programado_id' => $cid,
                    'curso' => trim($curso->Curso),
                    'nombre_curso' => $datosCurso ? encode($datosCurso->Nombre) : trim($curso->Curso),
                    'seccion' => $curso->Seccion,
                    'curricula' => $curso->Curricula,
                    'docente' => encode($curso->Nombredocente),
                    'docente_dni' => $dniesDocente->get($curso->TrabajadorTeoria, ''),
                    'formulas_vencidas' => $lista,
                    'cantidad_vencidas' => count($lista),
                    'orden_vencida_ts' => $lista[0]['modificable_hasta_ts'],
                ];
            }

            usort($cursosConVencidas, function ($a, $b) {
                return $a['orden_vencida_ts'] - $b['orden_vencida_ts'];
            });
        }

        $esAdmin = user()->administrador();
        $fechaDefault = Carbon::today()->addDays(Formula::DIAS_MODIFICABLE)->format('Y-m-d');

        return view('app.escuela.habilitar_formulas.index', compact(
            'escuela', 'escuelas', 'semestre', 'cursosConVencidas', 'esAdmin', 'fechaDefault'
        ));
    }

    /**
     * Habilita una fórmula vencida de un curso programado.
     *
     * @param Escuela $escuela
     * @param int $cursoProgramado
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Escuela $escuela, $cursoProgramado, Request $request)
    {
        $this->authorizeForUser(user(), 'manage', $escuela);

        $esAdmin = user()->administrador();
        $semestre = $request->get('semestre', config('settings.semestre'));

        $rules = [
            'formula_id' => 'required|integer',
            'justificacion' => 'required|string|min:10',
            'documento' => 'nullable|mimes:pdf|max:5120',
            'semestre' => 'required|string',
        ];
        if ($esAdmin) {
            $rules['habilitado_hasta'] = 'required|date|after:today';
        }
        $this->validate($request, $rules);

        $curso = CursoProgramado::where('CursoProgramado', $cursoProgramado)
            ->where('Escuela', $escuela->escuela_id)
            ->firstOrFail();

        $formula = Formula::where('id', $request->get('formula_id'))
            ->where('curso_programado_id', $curso->CursoProgramado)
            ->where('tipo', 1)
            ->firstOrFail();

        if (!$esAdmin && FormulaHabilitacion::yaHabilitado($formula->id, $semestre)) {
            return response([
                'message' => 'Esta fórmula ya fue habilitada una vez en el semestre. Solo un administrador puede volver a habilitarla.'
            ], 403);
        }

        $hoy = Carbon::today()->startOfDay();
        $efectivo = $formula->modificableHastaEfectivo();
        if (!$efectivo || $efectivo->gte($hoy)) {
            return response([
                'message' => 'La fórmula no está vencida; no requiere habilitación.'
            ], 422);
        }

        $desde = Carbon::today();
        if ($esAdmin) {
            $hasta = Carbon::parse($request->get('habilitado_hasta'))->startOfDay();
        } else {
            // Primera habilitación: hoy + 7 días calendario (alineado a Formula::DIAS_MODIFICABLE).
            $hasta = $desde->copy()->addDays(Formula::DIAS_MODIFICABLE);
        }

        Formula::where('id', $formula->id)->update([
            'modificable_hasta' => $hasta->format('Y-m-d'),
        ]);

        $documentoPath = null;
        if ($request->hasFile('documento')) {
            $file = $request->file('documento');
            $nombre = $curso->CursoProgramado . '_f' . $formula->id . '_' . time() . '.pdf';
            Storage::disk('habilitar_formulas')->put($nombre, file_get_contents($file->getRealPath()));
            $documentoPath = $nombre;
        }

        if ($esAdmin) {
            FormulaHabilitacion::where('formula_id', $formula->id)
                ->where('semestre', $semestre)
                ->delete();
        }

        FormulaHabilitacion::create([
            'escuela_id' => $escuela->id,
            'curso_programado_id' => $curso->CursoProgramado,
            'formula_id' => $formula->id,
            'semestre' => $semestre,
            'user_id' => user()->id,
            'justificacion' => $request->get('justificacion'),
            'documento_path' => $documentoPath,
            'habilitado_desde' => $desde->format('Y-m-d'),
            'habilitado_hasta' => $hasta->format('Y-m-d'),
            'formulas_afectadas' => json_encode([$formula->id]),
        ]);

        return response([
            'message' => 'Se habilitó la fórmula ' . $formula->variable . ' hasta el ' . $hasta->format('d/m/Y'),
            'habilitado_hasta' => $hasta->format('d/m/Y'),
            'formula_id' => $formula->id,
            'cantidad' => 1,
        ], 200);
    }
}
