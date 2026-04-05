<?php

namespace App\Http\Controllers\Web\Medicina;

use App\Curso;
use App\Curricula;
use App\HorarioAlt;
use Carbon\Carbon;
use App\Http\Controllers\Controller;
use App\Models\Maestros\Ambiente;
use App\Models\Maestros\AmbienteSemestre;
use App\Models\Sga\CursoMultipleSemestre;
use App\Models\Sga\CursoMultipleSemestreGrupoDocente;
use App\Models\Sga\CursoMultipleSemestreSeccionDocente;
use App\Models\Sga\Sesion;
use App\Traits\AsignaVariables;
use Illuminate\Http\Request;

class HorarioCalendarioController extends Controller
{
    use AsignaVariables;

    /**
     * Programación de horarios (versión con calendario). Mismos filtros que horario index.
     */
    public function index(Request $request)
    {
        $horasProgramables = self::programableHours();
        $escuelas = user()->escuelas()->orderBy('nombre')->get();
        $escuela = $request->get('escuela') ?? (!$escuelas->isEmpty() ? $escuelas->first()->escuela_id : 0);
        $semestres = $this->listarSemestres();
        $semestre = $this->inicializarSemestre($request);

        $curso_ids_multiples = CursoMultipleSemestre::where('semestre_id', $semestre)
            ->pluck('curso_id')
            ->map(function ($id) {
                return (int) $id;
            })
            ->values()
            ->toArray();

        $cursos = collect();
        if (!empty($curso_ids_multiples)) {
            $cursos = Curso::select(
                'Curso.id',
                'Curso.Curso',
                'Curso.Nombre',
                'Curso.Ciclo',
                'Curso.NumeroCreditos',
                'Curso.Escuela',
                'Curso.Curricula',
                'Escuela.Descripcion AS nombre_escuela'
            )
                ->join('Escuela', 'Escuela.Escuela', '=', 'Curso.Escuela')
                ->join('Ciclo', 'Ciclo.Ciclo', '=', 'Curso.Ciclo')
                ->join('Curricula', function ($join) {
                    $join->on('Curricula.Escuela', '=', 'Curso.Escuela');
                    $join->on('Curricula.Curricula', '=', 'Curso.Curricula');
                })
                ->where('Curso.Escuela', $escuela)
                ->where('Curricula.Activo', 1)
                ->whereIn('Curso.id', $curso_ids_multiples)
                ->orderBy('Ciclo.id')
                ->orderBy('Curso.Nombre')
                ->get();
        }

        $curso_id = $request->get('curso_id');
        $curso = null;
        $cms = null;
        $secciones = [];
        $opcionesDocente = [];
        $semanas = range(1, 16);
        $ambientes = collect();
        $horariosGuardados = [];

        if ($curso_id) {
            $curso = Curso::where('id', (int) $curso_id)->first();
            if ($curso) {
                $cms = CursoMultipleSemestre::where('semestre_id', $semestre)
                    ->where('curso_id', $curso->id)
                    ->with([
                        'secciones' => function ($q) {
                            $q->orderBy('codigo');
                        },
                        'secciones.seccionDocentes.docente',
                        'secciones.horariosSeccion',
                        'secciones.grupos' => function ($q) {
                            $q->orderBy('codigo');
                        },
                        'secciones.grupos.grupoDocentes.docente',
                        'secciones.grupos.horariosGrupo',
                    ])
                    ->first();
                if ($cms) {
                    $secciones = $cms->secciones->map(function ($s) {
                        $docentesList = $s->seccionDocentes->map(function ($sd) {
                            $d = $sd->docente;
                            return [
                                'id' => $sd->id,
                                'docente_id' => $d ? $d->id : null,
                                'docente_nombre' => $d ? ($d->NombreCompleto ?? $d->Nombre ?? '') : '',
                                'es_principal' => (bool) $sd->es_principal,
                            ];
                        })->values()->toArray();
                        $gruposList = $s->grupos->map(function ($grupo) use ($s) {
                            $docentesGrupo = $grupo->grupoDocentes->map(function ($gd) {
                                $d = $gd->docente;
                                return [
                                    'id' => $gd->id,
                                    'docente_id' => $d ? $d->id : null,
                                    'docente_nombre' => $d ? ($d->NombreCompleto ?? $d->Nombre ?? '') : '',
                                ];
                            })->values()->toArray();
                            return [
                                'id' => $grupo->id,
                                'codigo' => (int) $grupo->codigo,
                                'docentes' => $docentesGrupo,
                            ];
                        })->values()->toArray();
                        return [
                            'id' => $s->id,
                            'codigo' => $s->codigo,
                            'docentes' => $docentesList,
                            'grupos' => $gruposList,
                        ];
                    })->values()->toArray();
                    foreach ($cms->secciones as $s) {
                        foreach ($s->seccionDocentes as $sd) {
                            $d = $sd->docente;
                            $nombre = $d ? ($d->NombreCompleto ?? $d->Nombre ?? '') : '';
                            $opcionesDocente[] = [
                                'tipo' => 'seccion',
                                'valor' => 'seccion-' . $s->id . '-' . $sd->id,
                                'etiqueta' => 'Sección ' . $s->codigo . ' - ' . $nombre,
                                'seccion_id' => $s->id,
                                'asignacion_id' => $sd->id,
                                'docente_id' => $d ? $d->id : null,
                            ];
                        }
                        foreach ($s->grupos as $grupo) {
                            foreach ($grupo->grupoDocentes as $gd) {
                                $d = $gd->docente;
                                $nombre = $d ? ($d->NombreCompleto ?? $d->Nombre ?? '') : '';
                                $opcionesDocente[] = [
                                    'tipo' => 'grupo',
                                    'valor' => 'grupo-' . $grupo->id . '-' . $gd->id,
                                    'etiqueta' => 'Grupo G' . $grupo->codigo . ' (Sección ' . $s->codigo . ') - ' . $nombre,
                                    'seccion_id' => $s->id,
                                    'grupo_id' => $grupo->id,
                                    'asignacion_id' => $gd->id,
                                    'docente_id' => $d ? $d->id : null,
                                ];
                            }
                        }
                    }
                }
                $ambientes_semesre = AmbienteSemestre::where('Semestre', $semestre)
                    ->where('Escuela', $escuela)
                    ->pluck('Ambiente')
                    ->toArray();
                $ambientes = Ambiente::select('Ambiente', 'Descripcion')->whereIn('Ambiente', $ambientes_semesre)
                    ->orderBy('Ambiente')
                    ->get();

                if ($cms) {
                    $seccionDocenteIds = $cms->secciones->pluck('seccionDocentes')->flatten(1)->pluck('id')->unique()->values()->all();
                    $grupoDocenteIds = $cms->secciones->pluck('grupos')->flatten(1)->pluck('grupoDocentes')->flatten(1)->pluck('id')->unique()->values()->all();

                    $sesiones = Sesion::where(function ($q) use ($seccionDocenteIds, $grupoDocenteIds) {
                        $q->where(function ($q2) use ($seccionDocenteIds) {
                            $q2->where('fuente_type', CursoMultipleSemestreSeccionDocente::class)
                                ->whereIn('fuente_id', $seccionDocenteIds);
                        })->orWhere(function ($q2) use ($grupoDocenteIds) {
                            $q2->where('fuente_type', CursoMultipleSemestreGrupoDocente::class)
                                ->whereIn('fuente_id', $grupoDocenteIds);
                        });
                    })->with('fuente.docente')->get();

                    foreach ($sesiones as $s) {
                        if (!$s->fuente) {
                            continue;
                        }
                        $inicio = Carbon::parse($s->inicio);
                        $fin = Carbon::parse($s->fin);
                        $tipo = $s->fuente_type === CursoMultipleSemestreSeccionDocente::class ? 'seccion' : 'grupo';
                        $seccionId = $tipo === 'seccion' ? $s->fuente->cursos_multiples_semestre_seccion_id : null;
                        $grupoId = $tipo === 'grupo' ? $s->fuente->cursos_multiples_semestre_grupo_id : null;
                        $diaNum = (int) $inicio->dayOfWeek - 1;
                        if ($diaNum < 0) {
                            $diaNum = 6;
                        }
                        if ($diaNum <= 5) {
                            foreach ($horasProgramables as $bloque) {
                                $bloqueInicio = $inicio->copy()->setTime($bloque['hora'], $bloque['minuto'], 0);
                                $bloqueFin = $inicio->copy()->setTime($bloque['fin_hora'], $bloque['fin_minuto'], 0);
                                if ($bloqueInicio->greaterThanOrEqualTo($inicio) && $bloqueFin->lessThanOrEqualTo($fin)) {
                                    $horariosGuardados[] = [
                                        'tipo' => $tipo,
                                        'seccion_id' => $seccionId,
                                        'grupo_id' => $grupoId,
                                        'dia' => $diaNum,
                                        'hora' => $bloque['hora'],
                                        'minuto' => $bloque['minuto'],
                                        'fin_hora' => $bloque['fin_hora'],
                                        'fin_minuto' => $bloque['fin_minuto'],
                                    ];
                                }
                            }
                        }
                    }

                    $eventosCalendario = $sesiones->map(function ($s) {
                        $titulo = $s->ambiente;
                        if ($s->fuente && method_exists($s->fuente, 'docente') && $s->fuente->docente) {
                            $titulo = ($s->fuente->docente->NombreCompleto ?? $s->fuente->docente->Nombre ?? 'Sesión') . ' - ' . $s->ambiente;
                        }
                        return [
                            'id' => $s->id,
                            'start' => $s->inicio,
                            'end' => $s->fin,
                            'title' => $titulo,
                            'ambiente' => $s->ambiente,
                            'semana' => (int) $s->semana,
                            'fuente_tipo' => $s->fuente_type === CursoMultipleSemestreSeccionDocente::class ? 'seccion' : 'grupo',
                            'fuente_id' => (int) $s->fuente_id,
                        ];
                    })->values()->all();
                }
            }
        }

        $fechaBaseSemana1 = self::FECHA_BASE_SEMANA_1;
        $baseCarbon = Carbon::createFromFormat('Y-m-d', $fechaBaseSemana1)->startOfDay();
        $fechaFinSemanas = $baseCarbon->copy()->addWeeks(16)->format('Y-m-d');

        if (!isset($eventosCalendario)) {
            $eventosCalendario = [];
        }

        return view('medicina.horario.calendario', compact(
            'escuelas',
            'escuela',
            'semestres',
            'semestre',
            'cursos',
            'curso',
            'curso_id',
            'secciones',
            'opcionesDocente',
            'semanas',
            'ambientes',
            'horariosGuardados',
            'eventosCalendario',
            'fechaBaseSemana1',
            'fechaFinSemanas',
            'horasProgramables'
        ));
    }

    /** Fecha base: Lunes 02/03/2026 = Semana 1 (igual que HorarioController). */
    const FECHA_BASE_SEMANA_1 = '2026-04-06';

    /**
     * Guardar slots desde el calendario usando SOLO Sesion.
     * NOTA: no se crean registros por cada hora, sino un bloque continuo por selección y semana.
     * Request: curso_id, docente_asignacion, semanas[], ambiente, slots[] con {dia, hora}.
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'curso_id' => 'required|integer',
            'docente_asignacion' => 'required|string',
            'semanas' => 'required|array',
            'semanas.*' => 'integer|min:1|max:16',
            'ambiente' => 'required|string',
            'slots' => 'required|array',
            'slots.*.dia' => 'required|integer|min:0|max:5',
            'slots.*.hora' => 'required|integer|min:7|max:21',
            'slots.*.minuto' => 'required|integer|min:0|max:59',
            'slots.*.fin_hora' => 'required|integer|min:7|max:22',
            'slots.*.fin_minuto' => 'required|integer|min:0|max:59',
        ]);

        $valor = $request->input('docente_asignacion');
        $semanas = $request->input('semanas');
        $ambiente = $request->input('ambiente');
        $slots = $request->input('slots');
        $cursoId = (int) $request->input('curso_id');

        $esSeccion = strpos($valor, 'seccion-') === 0;
        $esGrupo = strpos($valor, 'grupo-') === 0;
        if (!$esSeccion && !$esGrupo) {
            return response()->json(['ok' => false, 'message' => 'Asignación de docente inválida.'], 422);
        }

        $partes = explode('-', $valor);
        if (count($partes) < 3) {
            return response()->json(['ok' => false, 'message' => 'Asignación de docente inválida.'], 422);
        }

        $fuenteType = null;
        $fuenteId = null;
        $fuenteIdsPorSeccionOGrupo = []; // todos los *Docente de la misma sección o grupo (mismo cursos_multiples_semestre_seccion_id / _grupo_id)

        if ($esSeccion) {
            $seccionDocenteId = (int) $partes[2];
            $seccionDocente = CursoMultipleSemestreSeccionDocente::with('seccion.cursoMultipleSemestre')->find($seccionDocenteId);
            if (!$seccionDocente || !$seccionDocente->seccion || !$seccionDocente->seccion->cursoMultipleSemestre) {
                return response()->json(['ok' => false, 'message' => 'Asignación de sección no válida.'], 422);
            }
            if ((int) $seccionDocente->seccion->cursoMultipleSemestre->curso_id !== $cursoId) {
                return response()->json(['ok' => false, 'message' => 'La sección no pertenece al curso seleccionado.'], 422);
            }
            $fuenteType = CursoMultipleSemestreSeccionDocente::class;
            $fuenteId = $seccionDocenteId;
            $seccionId = $seccionDocente->cursos_multiples_semestre_seccion_id;
            $fuenteIdsPorSeccionOGrupo = CursoMultipleSemestreSeccionDocente::where('cursos_multiples_semestre_seccion_id', $seccionId)->pluck('id')->values()->all();
        }

        if ($esGrupo) {
            $grupoDocenteId = (int) $partes[2];
            $grupoDocente = CursoMultipleSemestreGrupoDocente::with('grupo.seccion.cursoMultipleSemestre')->find($grupoDocenteId);
            if (!$grupoDocente || !$grupoDocente->grupo || !$grupoDocente->grupo->seccion || !$grupoDocente->grupo->seccion->cursoMultipleSemestre) {
                return response()->json(['ok' => false, 'message' => 'Asignación de grupo no válida.'], 422);
            }
            if ((int) $grupoDocente->grupo->seccion->cursoMultipleSemestre->curso_id !== $cursoId) {
                return response()->json(['ok' => false, 'message' => 'El grupo no pertenece al curso seleccionado.'], 422);
            }
            $fuenteType = CursoMultipleSemestreGrupoDocente::class;
            $fuenteId = $grupoDocenteId;
            $grupoId = $grupoDocente->cursos_multiples_semestre_grupo_id;
            $fuenteIdsPorSeccionOGrupo = CursoMultipleSemestreGrupoDocente::where('cursos_multiples_semestre_grupo_id', $grupoId)->pluck('id')->values()->all();
        }

        if ($fuenteType === null || $fuenteId === null) {
            return response()->json(['ok' => false, 'message' => 'Asignación inválida.'], 422);
        }

        // Validación: todos los slots en el mismo día.
        $dias = collect($slots)->pluck('dia')->unique();
        if ($dias->count() !== 1) {
            return response()->json(['ok' => false, 'message' => 'La selección debe ser en un solo día.'], 422);
        }

        $dia = (int) $dias->first();
        $allowedSlotsByKey = collect(self::programableHours())->keyBy(function ($block) {
            return self::slotKey($block['hora'], $block['minuto'], $block['fin_hora'], $block['fin_minuto']);
        });
        $slotsNormalizados = collect($slots)->map(function ($slot) {
            return [
                'dia' => (int) ($slot['dia'] ?? -1),
                'hora' => (int) ($slot['hora'] ?? -1),
                'minuto' => (int) ($slot['minuto'] ?? -1),
                'fin_hora' => (int) ($slot['fin_hora'] ?? -1),
                'fin_minuto' => (int) ($slot['fin_minuto'] ?? -1),
            ];
        });
        if ($slotsNormalizados->isEmpty()) {
            return response()->json(['ok' => false, 'message' => 'Debe seleccionar al menos un bloque horario.'], 422);
        }
        $slotsUnicos = $slotsNormalizados
            ->keyBy(function ($slot) {
                return self::slotKey($slot['hora'], $slot['minuto'], $slot['fin_hora'], $slot['fin_minuto']);
            })
            ->values()
            ->sortBy(function ($slot) {
                return ($slot['hora'] * 60) + $slot['minuto'];
            })
            ->values();
        foreach ($slotsUnicos as $slot) {
            $key = self::slotKey($slot['hora'], $slot['minuto'], $slot['fin_hora'], $slot['fin_minuto']);
            if (!$allowedSlotsByKey->has($key)) {
                return response()->json(['ok' => false, 'message' => 'El bloque seleccionado no está permitido.'], 422);
            }
        }
        for ($i = 1; $i < $slotsUnicos->count(); $i++) {
            $prev = $slotsUnicos[$i - 1];
            $curr = $slotsUnicos[$i];
            $prevFin = ((int) $prev['fin_hora'] * 60) + (int) $prev['fin_minuto'];
            $currInicio = ((int) $curr['hora'] * 60) + (int) $curr['minuto'];
            if ($currInicio !== $prevFin) {
                return response()->json(['ok' => false, 'message' => 'La selección debe ser continua y sin breaks intermedios.'], 422);
            }
        }
        $primerSlot = $slotsUnicos->first();
        $ultimoSlot = $slotsUnicos->last();
        $inicioMinutos = ((int) $primerSlot['hora'] * 60) + (int) $primerSlot['minuto'];
        $finMinutos = ((int) $ultimoSlot['fin_hora'] * 60) + (int) $ultimoSlot['fin_minuto'];
        if ($inicioMinutos >= $finMinutos) {
            return response()->json(['ok' => false, 'message' => 'Rango horario inválido.'], 422);
        }
        $horasNuevoBloque = ($finMinutos - $inicioMinutos) / 60;

        // Sin restricción de máximo de horas por semana.

        $sesionIds = [];
        foreach ($semanas as $numeroSemana) {
            $base = Carbon::createFromFormat('Y-m-d', self::FECHA_BASE_SEMANA_1)->startOfDay();
            $inicio = $base
                ->copy()
                ->addWeeks(((int) $numeroSemana) - 1)
                ->addDays($dia)
                ->setTime((int) $primerSlot['hora'], (int) $primerSlot['minuto'], 0);
            $fin = $inicio->copy()->setTime((int) $ultimoSlot['fin_hora'], (int) $ultimoSlot['fin_minuto'], 0);

            $sesion = Sesion::create([
                'fuente_type' => $fuenteType,
                'fuente_id' => $fuenteId,
                'semana' => (int) $numeroSemana,
                'inicio' => $inicio->format('Y-m-d H:i:s'),
                'fin' => $fin->format('Y-m-d H:i:s'),
                'ambiente' => $ambiente,
                'user_id' => auth()->id(),
            ]);
            $sesionIds[] = $sesion->id;
        }

        return response()->json(['ok' => true, 'sesion_ids' => $sesionIds]);
    }

    /**
     * Eliminar sesiones por id (para eventos cargados desde BD o recién creados).
     */
    public function destroy(Request $request)
    {
        $this->validate($request, [
            'sesion_ids' => 'required|array',
            'sesion_ids.*' => 'integer|min:1',
        ]);

        $ids = $request->input('sesion_ids');
        Sesion::whereIn('id', $ids)->delete();

        return response()->json(['ok' => true]);
    }

    /**
     * Copiar horarios de una semana a otra.
     * Request: curso_id, semana_origen, semana_destino|semana_destinos[].
     * Elimina todas las sesiones de las semanas destino y crea copias de las de la semana origen.
     */
    public function copyWeek(Request $request)
    {
        $this->validate($request, [
            'curso_id' => 'required|integer',
            'semestre' => 'required|string',
            'semana_origen' => 'required|integer|min:1|max:16',
            'semana_destino' => 'sometimes|integer|min:1|max:16',
            'semana_destinos' => 'sometimes|array',
            'semana_destinos.*' => 'integer|min:1|max:16',
        ]);

        $cursoId = (int) $request->input('curso_id');
        $semestre = $request->input('semestre');
        $semanaOrigen = (int) $request->input('semana_origen');
        $semanasDestino = collect($request->input('semana_destinos', []))
            ->map(function ($n) {
                return (int) $n;
            })
            ->filter(function ($n) {
                return $n >= 1 && $n <= 16;
            })
            ->values();

        if ($request->has('semana_destino') && $request->input('semana_destino') !== '') {
            $semanasDestino->push((int) $request->input('semana_destino'));
        }

        $semanasDestino = $semanasDestino
            ->unique()
            ->values();

        if ($semanasDestino->isEmpty()) {
            return response()->json(['ok' => false, 'message' => 'Debe seleccionar al menos una semana destino.'], 422);
        }

        if ($semanasDestino->contains($semanaOrigen)) {
            return response()->json(['ok' => false, 'message' => 'La semana origen y destino deben ser distintas.'], 422);
        }

        $cms = CursoMultipleSemestre::where('semestre_id', $semestre)
            ->where('curso_id', $cursoId)
            ->with('secciones.seccionDocentes', 'secciones.grupos.grupoDocentes')
            ->first();
        if (!$cms) {
            return response()->json(['ok' => false, 'message' => 'Curso no encontrado.'], 422);
        }

        $seccionDocenteIds = $cms->secciones->pluck('seccionDocentes')->flatten(1)->pluck('id')->unique()->values()->all();
        $grupoDocenteIds = $cms->secciones->pluck('grupos')->flatten(1)->pluck('grupoDocentes')->flatten(1)->pluck('id')->unique()->values()->all();

        $sesionesOrigen = Sesion::where('semana', $semanaOrigen)
            ->where(function ($q) use ($seccionDocenteIds, $grupoDocenteIds) {
                $q->where(function ($q2) use ($seccionDocenteIds) {
                    $q2->where('fuente_type', CursoMultipleSemestreSeccionDocente::class)
                        ->whereIn('fuente_id', $seccionDocenteIds);
                })->orWhere(function ($q2) use ($grupoDocenteIds) {
                    $q2->where('fuente_type', CursoMultipleSemestreGrupoDocente::class)
                        ->whereIn('fuente_id', $grupoDocenteIds);
                });
            })
            ->with('fuente.docente')
            ->get();

        $removedSesionIds = [];
        $createdEvents = [];

        $base = Carbon::createFromFormat('Y-m-d', self::FECHA_BASE_SEMANA_1)->startOfDay();
        foreach ($semanasDestino as $semanaDestino) {
            $sesionesDestino = Sesion::where('semana', $semanaDestino)
                ->where(function ($q) use ($seccionDocenteIds, $grupoDocenteIds) {
                    $q->where(function ($q2) use ($seccionDocenteIds) {
                        $q2->where('fuente_type', CursoMultipleSemestreSeccionDocente::class)
                            ->whereIn('fuente_id', $seccionDocenteIds);
                    })->orWhere(function ($q2) use ($grupoDocenteIds) {
                        $q2->where('fuente_type', CursoMultipleSemestreGrupoDocente::class)
                            ->whereIn('fuente_id', $grupoDocenteIds);
                    });
                })
                ->get();

            $removedSesionIds = array_merge($removedSesionIds, $sesionesDestino->pluck('id')->values()->all());

            if (!$sesionesDestino->isEmpty()) {
                Sesion::whereIn('id', $sesionesDestino->pluck('id')->all())->delete();
            }

            foreach ($sesionesOrigen as $s) {
                $inicio = Carbon::parse($s->inicio);
                $fin = Carbon::parse($s->fin);
                $diaSemana = (int) $inicio->dayOfWeek; // 0=Sun, 1=Mon .. 6=Sat
                $duracionMin = $inicio->diffInMinutes($fin);

                $nuevoInicio = $base->copy()
                    ->addWeeks($semanaDestino - 1)
                    ->addDays($diaSemana === 0 ? 6 : $diaSemana - 1)
                    ->setTime((int) $inicio->format('G'), (int) $inicio->format('i'), (int) $inicio->format('s'));
                $nuevoFin = $nuevoInicio->copy()->addMinutes($duracionMin);

                $nueva = Sesion::create([
                    'fuente_type' => $s->fuente_type,
                    'fuente_id' => $s->fuente_id,
                    'semana' => $semanaDestino,
                    'inicio' => $nuevoInicio->format('Y-m-d H:i:s'),
                    'fin' => $nuevoFin->format('Y-m-d H:i:s'),
                    'ambiente' => $s->ambiente,
                    'user_id' => auth()->id(),
                ]);

                $titulo = $s->ambiente;
                if ($s->fuente && method_exists($s->fuente, 'docente') && $s->fuente->docente) {
                    $titulo = ($s->fuente->docente->NombreCompleto ?? $s->fuente->docente->Nombre ?? 'Sesión') . ' - ' . $s->ambiente;
                }
                $createdEvents[] = [
                    'id' => $nueva->id,
                    'start' => $nueva->inicio,
                    'end' => $nueva->fin,
                    'title' => $titulo,
                    'ambiente' => $nueva->ambiente,
                    'semana' => $semanaDestino,
                    'fuente_tipo' => $s->fuente_type === CursoMultipleSemestreSeccionDocente::class ? 'seccion' : 'grupo',
                    'fuente_id' => (int) $s->fuente_id,
                ];
            }
        }

        return response()->json([
            'ok' => true,
            'semanas_destino' => $semanasDestino->values()->all(),
            'created_events' => $createdEvents,
            'removed_sesion_ids' => array_values(array_unique($removedSesionIds)),
        ]);
    }

    /**
     * Parsea fecha_inicio desde BD (compatible con HorarioController).
     */
    protected function parseFechaInicio($value)
    {
        if ($value instanceof \DateTimeInterface) {
            $value = $value->format('Y-m-d H:i:s');
        }
        if (!is_string($value) || $value === '') {
            return null;
        }
        $date = \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', substr($value, 0, 19));
        return $date ?: null;
    }

    protected static function slotKey($hora, $minuto, $finHora, $finMinuto)
    {
        return sprintf('%02d:%02d-%02d:%02d', (int) $hora, (int) $minuto, (int) $finHora, (int) $finMinuto);
    }

    protected static function programableHours()
    {
        $rows = HorarioAlt::select('Horario as id', 'HoraIni as hora_inicio', 'HoraFin as hora_fin', 'Turno as turno')
            ->where('Dia', 'LU')
            ->where('programable', 1)
            ->orderBy('HoraIni')
            ->get();

        return $rows->map(function ($hora) {
            $inicio = Carbon::parse($hora->hora_inicio);
            $fin = Carbon::parse($hora->hora_fin);
            return [
                'id' => (int) $hora->id,
                'turno' => $hora->turno,
                'hora_inicio' => $inicio->format('g:i'),
                'hora_inicio_alt' => $inicio->format('H:i'),
                'hora_fin' => $fin->format('g:ia'),
                'hora_fin_alt' => $fin->format('H:i'),
                'hora' => (int) $inicio->format('G'),
                'minuto' => (int) $inicio->format('i'),
                'fin_hora' => (int) $fin->format('G'),
                'fin_minuto' => (int) $fin->format('i'),
            ];
        })->values()->all();
    }
}
