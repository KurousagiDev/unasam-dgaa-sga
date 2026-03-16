<?php

namespace App\Http\Controllers\Web\Medicina;

use App\Curso;
use App\Curricula;
use Carbon\Carbon;
use App\Http\Controllers\Controller;
use App\Models\Maestros\Ambiente;
use App\Models\Sga\CursoMultipleSemestre;
use App\Models\Sga\HorarioGrupo;
use App\Models\Sga\HorarioSeccion;
use App\Traits\AsignaVariables;
use Illuminate\Http\Request;

class HorarioController extends Controller
{
    use AsignaVariables;

    /**
     * Programación de horarios. Selectores: departamento, semestre y curso.
     */
    public function index(Request $request)
    {
        $departamentos = user()->departamentos()->orderBy('nombre')->get();
        $departamento = $request->get('departamento') ?? (!$departamentos->isEmpty() ? $departamentos->first()->id : 0);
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
                ->where('Curso.DepartamentoAcademico', $departamento)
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
                                    'grupo_id' => $grupo->id,
                                    'asignacion_id' => $gd->id,
                                    'docente_id' => $d ? $d->id : null,
                                ];
                            }
                        }
                    }
                }
                $ambientes = Ambiente::select('Ambiente')->orderBy('Ambiente')->get();

                $horariosGuardados = [];
                if ($cms) {
                    $base = \Carbon\Carbon::createFromFormat('Y-m-d', self::FECHA_BASE_SEMANA_1)->startOfDay();
                    foreach ($cms->secciones as $seccion) {
                        foreach ($seccion->horariosSeccion as $h) {
                            $f = $this->parseFechaInicio($h->fecha_inicio);
                            if (!$f) {
                                continue;
                            }
                            $diaNum = (int) $f->dayOfWeek - 1;
                            if ($diaNum < 0) {
                                $diaNum = 6;
                            }
                            if ($diaNum <= 5) {
                                $horariosGuardados[] = [
                                    'tipo' => 'seccion',
                                    'seccion_id' => $seccion->id,
                                    'dia' => $diaNum,
                                    'hora' => (int) $f->format('G'),
                                ];
                            }
                        }
                    }
                    foreach ($cms->secciones as $seccion) {
                        foreach ($seccion->grupos as $grupo) {
                            foreach ($grupo->horariosGrupo as $h) {
                                $f = $this->parseFechaInicio($h->fecha_inicio);
                                if (!$f) {
                                    continue;
                                }
                                $diaNum = (int) $f->dayOfWeek - 1;
                                if ($diaNum < 0) {
                                    $diaNum = 6;
                                }
                                if ($diaNum <= 5) {
                                    $horariosGuardados[] = [
                                        'tipo' => 'grupo',
                                        'grupo_id' => $grupo->id,
                                        'dia' => $diaNum,
                                        'hora' => (int) $f->format('G'),
                                    ];
                                }
                            }
                        }
                    }
                }
            }
        }

        if (!isset($horariosGuardados)) {
            $horariosGuardados = [];
        }

        return view('medicina.horario.index', compact(
            'departamentos',
            'departamento',
            'semestres',
            'semestre',
            'cursos',
            'curso',
            'curso_id',
            'secciones',
            'opcionesDocente',
            'semanas',
            'ambientes',
            'horariosGuardados'
        ));
    }

    /**
     * Fecha base: Lunes 02/03/2026 = Semana 1.
     */
    const FECHA_BASE_SEMANA_1 = '2026-03-02';

    /**
     * Guardar un slot de horario (una hora, un día) para las semanas seleccionadas.
     * Calcula fecha_inicio/fecha_fin desde la fecha base 02/03/2026 (Semana 1, Lunes).
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'curso_id' => 'required|integer',
            'docente_asignacion' => 'required|string',
            'semanas' => 'required|array',
            'semanas.*' => 'integer|min:1|max:16',
            'ambiente' => 'required|string',
            'dia' => 'required|integer|min:0|max:5',
            'hora' => 'required|integer|min:7|max:21',
        ]);

        $valor = $request->input('docente_asignacion');
        $semanas = $request->input('semanas');
        $ambiente = $request->input('ambiente');
        $dia = (int) $request->input('dia');
        $hora = (int) $request->input('hora');
        $cursoId = (int) $request->input('curso_id');

        $esSeccion = strpos($valor, 'seccion-') === 0;
        $esGrupo = strpos($valor, 'grupo-') === 0;
        if (!$esSeccion && !$esGrupo) {
            return response()->json(['ok' => false, 'message' => 'Asignación de docente inválida.'], 422);
        }

        $curso = Curso::find($cursoId);
        $partes = explode('-', $valor);
        if ($esSeccion && count($partes) >= 3) {
            $seccionId = (int) $partes[1];
            $seccion = \App\Models\Sga\CursoMultipleSemestreSeccion::find($seccionId);
            if (!$seccion || $seccion->cursoMultipleSemestre->curso_id != $cursoId) {
                return response()->json(['ok' => false, 'message' => 'Sección no válida.'], 422);
            }
            $maxHoras = $curso && isset($curso->HorasTeoria) ? (int) $curso->HorasTeoria : null;
            if ($maxHoras !== null) {
                $slotsExistentes = $this->contarSlotsDistintosSeccion($seccionId);
                $yaExisteSlot = isset($slotsExistentes[$dia . '-' . $hora]);
                $totalDespues = $yaExisteSlot ? count($slotsExistentes) : count($slotsExistentes) + 1;
                if ($totalDespues > $maxHoras) {
                    return response()->json(['ok' => false, 'message' => 'Se ha alcanzado el máximo de ' . $maxHoras . ' hora(s) de teoría.'], 422);
                }
            }
            foreach ($semanas as $numeroSemana) {
                list($fechaInicio, $fechaFin) = $this->calcularFechasSlot((int) $numeroSemana, $dia, $hora);
                HorarioSeccion::create([
                    'cursos_multiples_semestre_seccion_id' => $seccionId,
                    'numero_semana' => (int) $numeroSemana,
                    'fecha_inicio' => $fechaInicio,
                    'fecha_fin' => $fechaFin,
                    'ambiente_id' => $ambiente,
                    'tipo' => 'teoria',
                ]);
            }
            return response()->json(['ok' => true, 'tipo' => 'seccion']);
        }

        if ($esGrupo && count($partes) >= 3) {
            $grupoId = (int) $partes[1];
            $grupo = \App\Models\Sga\CursoMultipleSemestreGrupo::with('seccion.cursoMultipleSemestre')->find($grupoId);
            if (!$grupo || !$grupo->seccion || !$grupo->seccion->cursoMultipleSemestre) {
                return response()->json(['ok' => false, 'message' => 'Grupo no válido.'], 422);
            }
            if ((int) $grupo->seccion->cursoMultipleSemestre->curso_id !== $cursoId) {
                return response()->json(['ok' => false, 'message' => 'Grupo no pertenece al curso.'], 422);
            }
            $maxHoras = $curso && isset($curso->HorasPractica) ? (int) $curso->HorasPractica : null;
            if ($maxHoras !== null) {
                $slotsExistentes = $this->contarSlotsDistintosGrupo($grupoId);
                $yaExisteSlot = isset($slotsExistentes[$dia . '-' . $hora]);
                $totalDespues = $yaExisteSlot ? count($slotsExistentes) : count($slotsExistentes) + 1;
                if ($totalDespues > $maxHoras) {
                    return response()->json(['ok' => false, 'message' => 'Se ha alcanzado el máximo de ' . $maxHoras . ' hora(s) de práctica.'], 422);
                }
            }
            foreach ($semanas as $numeroSemana) {
                list($fechaInicio, $fechaFin) = $this->calcularFechasSlot((int) $numeroSemana, $dia, $hora);
                HorarioGrupo::create([
                    'cursos_multiples_semestre_grupo_id' => $grupoId,
                    'numero_semana' => (int) $numeroSemana,
                    'fecha_inicio' => $fechaInicio,
                    'fecha_fin' => $fechaFin,
                    'ambiente_id' => $ambiente,
                    'tipo' => 'practica',
                ]);
            }
            return response()->json(['ok' => true, 'tipo' => 'grupo']);
        }

        return response()->json(['ok' => false, 'message' => 'Asignación inválida.'], 422);
    }

    /**
     * Parsea fecha_inicio/fecha_fin desde BD sin usar .000 (evita "Data missing").
     * Acepta string "Y-m-d H:i:s" o instancia DateTimeInterface.
     */
    protected function parseFechaInicio($value)
    {
        if ($value instanceof \DateTimeInterface) {
            $value = $value->format('Y-m-d H:i:s');
        }
        if (!is_string($value) || $value === '') {
            return null;
        }
        $date = Carbon::createFromFormat('Y-m-d H:i:s', substr($value, 0, 19));
        return $date ?: null;
    }

    /**
     * Calcula fecha_inicio y fecha_fin para un slot.
     * Base: 02/03/2026 (Lunes) = Semana 1.
     * @param int $numeroSemana 1-16
     * @param int $dia 0=Lun, 5=Sáb
     * @param int $hora 7-21
     * @return array [Carbon fecha_inicio, Carbon fecha_fin]
     */
    protected function calcularFechasSlot($numeroSemana, $dia, $hora)
    {
        $base = Carbon::createFromFormat('Y-m-d', self::FECHA_BASE_SEMANA_1)->startOfDay();
        $fechaInicio = $base
            ->copy()
            ->addWeeks($numeroSemana - 1)
            ->addDays($dia)
            ->setTime($hora, 0, 0);
        $fechaFin = $fechaInicio->copy()->addHour();
        return [$fechaInicio, $fechaFin];
    }

    /**
     * Devuelve un array asociativo [ "dia-hora" => true ] por cada slot distinto asignado a la sección.
     * dia 0=Lun..5=Sáb (solo días de clase).
     */
    protected function contarSlotsDistintosSeccion($seccionId)
    {
        $horarios = HorarioSeccion::where('cursos_multiples_semestre_seccion_id', $seccionId)->get();
        $slots = [];
        foreach ($horarios as $h) {
            $f = $this->parseFechaInicio($h->fecha_inicio);
            if (!$f) {
                continue;
            }
            $dia = (int) $f->dayOfWeek - 1;
            if ($dia < 0) {
                $dia = 6;
            }
            if ($dia <= 5) {
                $slots[$dia . '-' . (int) $f->format('G')] = true;
            }
        }
        return $slots;
    }

    /**
     * Devuelve un array asociativo [ "dia-hora" => true ] por cada slot distinto asignado al grupo.
     */
    protected function contarSlotsDistintosGrupo($grupoId)
    {
        $horarios = HorarioGrupo::where('cursos_multiples_semestre_grupo_id', $grupoId)->get();
        $slots = [];
        foreach ($horarios as $h) {
            $f = $this->parseFechaInicio($h->fecha_inicio);
            if (!$f) {
                continue;
            }
            $dia = (int) $f->dayOfWeek - 1;
            if ($dia < 0) {
                $dia = 6;
            }
            if ($dia <= 5) {
                $slots[$dia . '-' . (int) $f->format('G')] = true;
            }
        }
        return $slots;
    }

    /**
     * Elimina todos los registros de horario para el slot (dia, hora) y la asignación (sección o grupo).
     */
    public function destroy(Request $request)
    {
        $this->validate($request, [
            'curso_id' => 'required|integer',
            'docente_asignacion' => 'required|string',
            'dia' => 'required|integer|min:0|max:5',
            'hora' => 'required|integer|min:7|max:21',
        ]);

        $valor = $request->input('docente_asignacion');
        $dia = (int) $request->input('dia');
        $hora = (int) $request->input('hora');
        $cursoId = (int) $request->input('curso_id');

        $esSeccion = strpos($valor, 'seccion-') === 0;
        $esGrupo = strpos($valor, 'grupo-') === 0;
        if (!$esSeccion && !$esGrupo) {
            return response()->json(['ok' => false, 'message' => 'Asignación de docente inválida.'], 422);
        }

        $partes = explode('-', $valor);
        if ($esSeccion && count($partes) >= 3) {
            $seccionId = (int) $partes[1];
            $seccion = \App\Models\Sga\CursoMultipleSemestreSeccion::find($seccionId);
            if (!$seccion || $seccion->cursoMultipleSemestre->curso_id != $cursoId) {
                return response()->json(['ok' => false, 'message' => 'Sección no válida.'], 422);
            }
            $horarios = HorarioSeccion::where('cursos_multiples_semestre_seccion_id', $seccionId)->get();
            $eliminados = 0;
            foreach ($horarios as $h) {
                $f = $this->parseFechaInicio($h->fecha_inicio);
                if ($f && (int) $f->dayOfWeek - 1 === $dia && (int) $f->format('G') === $hora) {
                    $h->delete();
                    $eliminados++;
                }
            }
            return response()->json(['ok' => true, 'tipo' => 'seccion', 'eliminados' => $eliminados]);
        }

        if ($esGrupo && count($partes) >= 3) {
            $grupoId = (int) $partes[1];
            $grupo = \App\Models\Sga\CursoMultipleSemestreGrupo::with('seccion.cursoMultipleSemestre')->find($grupoId);
            if (!$grupo || !$grupo->seccion || !$grupo->seccion->cursoMultipleSemestre) {
                return response()->json(['ok' => false, 'message' => 'Grupo no válido.'], 422);
            }
            if ((int) $grupo->seccion->cursoMultipleSemestre->curso_id !== $cursoId) {
                return response()->json(['ok' => false, 'message' => 'Grupo no pertenece al curso.'], 422);
            }
            $horarios = HorarioGrupo::where('cursos_multiples_semestre_grupo_id', $grupoId)->get();
            $eliminados = 0;
            foreach ($horarios as $h) {
                $f = $this->parseFechaInicio($h->fecha_inicio);
                if ($f && (int) $f->dayOfWeek - 1 === $dia && (int) $f->format('G') === $hora) {
                    $h->delete();
                    $eliminados++;
                }
            }
            return response()->json(['ok' => true, 'tipo' => 'grupo', 'eliminados' => $eliminados]);
        }

        return response()->json(['ok' => false, 'message' => 'Asignación inválida.'], 422);
    }
}
