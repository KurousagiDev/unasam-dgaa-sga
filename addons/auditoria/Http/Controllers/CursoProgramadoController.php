<?php

namespace Auditoria\Http\Controllers;

use App\CursoProgramado;
use App\Formula;
use App\FormulaHistorial;
use App\Http\Controllers\Controller;
use App\Models\Audit\NotaIngresada;
use App\Models\Audit\UsuarioIngreso;
use App\Models\Sga\Duracion;
use App\Models\Sga\Silabo;
use App\Trabajador;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use PDF;

class CursoProgramadoController extends Controller
{
    /**
     * Hub de reportes de auditoría disponibles para un curso programado.
     */
    public function show(Request $request, CursoProgramado $curso_programado)
    {
        $curso_programado->datoscurso = $curso_programado->datoscurso()->first();
        if ($curso_programado->datoscurso) {
            $curso_programado->datoscurso->load('escuela');
        }
        $docente = Trabajador::where('Trabajador', $curso_programado->TrabajadorTeoria)->first();
        $rango = $this->resolverRangoFechas($request, $curso_programado);

        return view('auditoria::pages.curso_programado.show', compact(
            'curso_programado',
            'docente',
            'rango'
        ));
    }

    /**
     * Informe técnico (HTML o PDF con ?print).
     */
    public function informe(Request $request, CursoProgramado $curso_programado)
    {
        $data = $this->construirInforme($request, $curso_programado);

        if ($request->has('print')) {
            $nombre = 'Informe tecnico - '
                . ($data['curso_programado']->datoscurso ? $data['curso_programado']->datoscurso->Nombre : $curso_programado->Curso)
                . ' - ' . $curso_programado->Seccion . '.pdf';

            return PDF::loadView('auditoria::pages.curso_programado.print', $data)
                ->setPaper('b4')
                ->inline($nombre);
        }

        return view('auditoria::pages.curso_programado.informe', $data);
    }

    /**
     * Arma los bloques del informe técnico.
     */
    protected function construirInforme(Request $request, CursoProgramado $curso_programado)
    {
        $curso_programado->datoscurso = $curso_programado->datoscurso()->first();
        if ($curso_programado->datoscurso) {
            $curso_programado->datoscurso->load('escuela');
        }
        $docente = Trabajador::where('Trabajador', $curso_programado->TrabajadorTeoria)->first();
        $rango = $this->resolverRangoFechas($request, $curso_programado);

        $silabo = Silabo::where('CursoProgramado', $curso_programado->CursoProgramado)->first();
        $silabo_data = $this->datosSilabo($silabo);

        $formulas = $this->formulasVigentes($curso_programado->CursoProgramado);

        $versiones_formula = $this->versionesFormula($curso_programado->CursoProgramado);
        $notas_ingresadas = $this->datosNotasIngresadas($curso_programado->CursoProgramado);
        $accesos = $this->datosAccesos($curso_programado, $rango);

        return compact(
            'curso_programado',
            'docente',
            'rango',
            'silabo',
            'silabo_data',
            'formulas',
            'versiones_formula',
            'notas_ingresadas',
            'accesos'
        );
    }

    /**
     * Rango de fechas para accesos: query o duración del semestre.
     */
    protected function resolverRangoFechas(Request $request, CursoProgramado $curso_programado)
    {
        $duracion = $this->resolverDuracion($curso_programado);

        $fecha_inicio = $request->get('fecha_inicio');
        $fecha_fin = $request->get('fecha_fin');

        if (!$fecha_inicio && $duracion && $duracion->fecha_inicio) {
            $fecha_inicio = Carbon::parse($duracion->fecha_inicio)->format('Y-m-d');
        }
        if (!$fecha_fin && $duracion && $duracion->fecha_fin) {
            $fecha_fin = Carbon::parse($duracion->fecha_fin)->format('Y-m-d');
        }

        return [
            'fecha_inicio' => $fecha_inicio,
            'fecha_fin' => $fecha_fin,
            'duracion' => $duracion,
            'desde_query' => $request->has('fecha_inicio') || $request->has('fecha_fin'),
        ];
    }

    /**
     * Duración del sílabo o la del semestre del curso.
     */
    protected function resolverDuracion(CursoProgramado $curso_programado)
    {
        $silabo = Silabo::where('CursoProgramado', $curso_programado->CursoProgramado)->first();

        if ($silabo && $silabo->duracion_id) {
            $duracion = Duracion::find($silabo->duracion_id);
            if ($duracion) {
                return $duracion;
            }
        }

        return Duracion::where('semestre', $curso_programado->Semestre)->first();
    }

    /**
     * Eventos documentados del sílabo (creación, edición, validación, revisión).
     */
    protected function datosSilabo($silabo)
    {
        if (!$silabo) {
            return null;
        }

        $fecha_creacion = $silabo->fecha_creacion ?: $silabo->created_at;
        $validador = null;

        if ($silabo->validador_id) {
            $validador = $this->nombreUsuario((string) $silabo->validador_id);
        }

        $edicion_posterior = null;
        if ($silabo->updated_at && $fecha_creacion) {
            $creacion = Carbon::parse($fecha_creacion);
            $actualizacion = Carbon::parse($silabo->updated_at);
            if ($actualizacion->gt($creacion->copy()->addMinute())) {
                $edicion_posterior = $actualizacion->format('Y-m-d H:i:s');
            }
        }

        return [
            'fecha_creacion' => $fecha_creacion,
            'edicion_posterior' => $edicion_posterior,
            'fecha_validacion' => $silabo->fecha_validacion,
            'valido' => (bool) $silabo->valido,
            'validador' => $validador,
            'revisado' => (bool) $silabo->revisado,
            'fecha_revision' => $silabo->fecha_revision,
        ];
    }

    /**
     * Fórmula vigente agrupada maestro (variable_id = 0) → detalle.
     */
    protected function formulasVigentes($curso_programado_id)
    {
        $todas = Formula::where('curso_programado_id', $curso_programado_id)
            ->orderBy('id')
            ->get();

        $maestros = $todas->where('variable_id', 0)->values();

        return $maestros->map(function ($maestro) use ($todas) {
            $maestro->detalles = $todas->where('variable_id', $maestro->id)->values();
            return $maestro;
        });
    }

    /**
     * Agrupa formulas_historial por segundo y acción (cada grupo = una versión).
     */
    protected function versionesFormula($curso_programado_id)
    {
        $historial = FormulaHistorial::where('curso_programado_id', $curso_programado_id)
            ->orderBy('fecha_cambio')
            ->orderBy('id')
            ->get();

        if ($historial->isEmpty()) {
            return collect();
        }

        $primera_insert = null;
        foreach ($historial as $h) {
            if ($h->accion === 'INSERT') {
                $primera_insert = $h;
                break;
            }
        }
        $fecha_primera_insert = $primera_insert
            ? Carbon::parse($primera_insert->fecha_cambio)->format('Y-m-d H:i:s')
            : null;

        $grupos = $historial->groupBy(function ($h) {
            $fecha = $h->fecha_cambio
                ? Carbon::parse($h->fecha_cambio)->format('Y-m-d H:i:s')
                : 'sin-fecha';
            return $fecha . '|' . $h->accion;
        });

        $versiones = collect();
        foreach ($grupos as $clave => $filas) {
            $primera = $filas->first();
            $fecha = $primera->fecha_cambio
                ? Carbon::parse($primera->fecha_cambio)->format('Y-m-d H:i:s')
                : null;

            $es_modificacion = false;
            if ($fecha_primera_insert && $fecha) {
                $es_modificacion = ($primera->accion !== 'INSERT')
                    || ($fecha > $fecha_primera_insert);
            } elseif ($primera->accion !== 'INSERT') {
                $es_modificacion = true;
            }

            $versiones->push([
                'fecha' => $primera->fecha_cambio,
                'accion' => $primera->accion,
                'usuario' => $primera->usuario ?: 'No registrado',
                'es_modificacion_posterior' => $es_modificacion,
                'variables' => $filas->map(function ($f) {
                    return [
                        'variable' => $f->variable,
                        'peso' => $f->peso,
                        'descripcion' => $f->descripcion,
                    ];
                })->values(),
            ]);
        }

        return $versiones;
    }

    /**
     * Fechas de registro de notas (sin detalle por alumno).
     */
    protected function datosNotasIngresadas($curso_programado_id)
    {
        $registros = NotaIngresada::where('curso_programado_id', $curso_programado_id)
            ->orderBy('fecha')
            ->orderBy('id')
            ->get();

        $nombres = $this->nombresUsuarios($registros->pluck('usuario_id')->unique()->filter()->values()->all());

        return $registros->values()->map(function ($r, $indice) use ($nombres) {
            $nombre = isset($nombres[(string) $r->usuario_id])
                ? $nombres[(string) $r->usuario_id]
                : ($r->usuario_id ?: 'Desconocido');

            return [
                'fecha' => $r->fecha,
                'usuario_id' => $r->usuario_id,
                'usuario' => $nombre,
                'es_modificacion_posterior' => $indice > 0,
            ];
        });
    }

    /**
     * Ingresos al SGA del docente en el rango indicado.
     */
    protected function datosAccesos(CursoProgramado $curso_programado, array $rango)
    {
        $codigo = $curso_programado->TrabajadorTeoria;
        if (!$codigo) {
            return collect();
        }

        $query = UsuarioIngreso::where('usuario_id', $codigo)
            ->where('usuario_type', 'App\\Trabajador')
            ->whereNull('deleted_at');

        if (!empty($rango['fecha_inicio'])) {
            $query->whereRaw(
                'COALESCE(fecha_creacion, created_at) >= ?',
                [$rango['fecha_inicio'] . ' 00:00:00']
            );
        }

        if (!empty($rango['fecha_fin'])) {
            $query->whereRaw(
                'COALESCE(fecha_creacion, created_at) <= ?',
                [$rango['fecha_fin'] . ' 23:59:59']
            );
        }

        return $query->orderBy('fecha_creacion')
            ->orderBy('created_at')
            ->get()
            ->map(function ($ingreso) {
                $fecha = $ingreso->fecha_creacion ?: $ingreso->created_at;
                return [
                    'fecha' => $fecha,
                    'ip' => $ingreso->ip,
                    'nombre_usuario' => $ingreso->nombre_usuario,
                ];
            });
    }

    protected function nombreUsuario($id)
    {
        $row = DB::connection('sqlsrv')
            ->table('sga.usuarios_todos')
            ->select(DB::raw("CONCAT(id, ': ', nombre, ' - ', tipo) as nombre"))
            ->where('id', $id)
            ->first();

        return $row ? $row->nombre : $id;
    }

    protected function nombresUsuarios(array $ids)
    {
        if (empty($ids)) {
            return [];
        }

        $rows = DB::connection('sqlsrv')
            ->table('sga.usuarios_todos')
            ->select('id', DB::raw("CONCAT(id, ': ', nombre, ' - ', tipo) as nombre"))
            ->whereIn('id', $ids)
            ->get();

        $mapa = [];
        foreach ($rows as $row) {
            $mapa[(string) $row->id] = $row->nombre;
        }

        return $mapa;
    }
}
