<?php

namespace App\Http\Controllers\Web\Medicina;

use App\Http\Controllers\Controller;
use App\HorarioAlt;
use App\Models\Sga\CursoMultipleSemestreGrupoDocente;
use App\Models\Sga\CursoMultipleSemestreSeccionDocente;
use App\Trabajador;
use App\Traits\AsignaVariables;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ResumenController extends Controller
{
    use AsignaVariables;

    public function index(Request $request)
    {
        $departamentos = user()->departamentos()->orderBy('nombre')->get();
        $departamento = $request->get('departamento') ?: (!$departamentos->isEmpty() ? $departamentos->first()->id : 0);
        $semestres = $this->listarSemestres();
        $semestre = $this->inicializarSemestre($request);

        $docentes = collect();
        if ($departamento) {
            $docentes = Trabajador::query()
                ->select([
                    'Trabajador.id as trabajador_id',
                    'Trabajador.Trabajador',
                    'Trabajador.NombreCompleto',
                    'Trabajador.Condicion as condicion_codigo',
                    'Condicion.Descripcion as condicion',
                    'Dedicacion.Descripcion as dedicacion',
                    'Categoria.Descripcion as categoria',
                ])
                ->leftJoin('Condicion', 'Trabajador.Condicion', '=', 'Condicion.Condicion')
                ->leftJoin('Dedicacion', 'Trabajador.Dedicacion', '=', 'Dedicacion.Dedicacion')
                ->leftJoin('Categoria', 'Trabajador.Categoria', '=', 'Categoria.Categoria')
                ->where('Trabajador.DepartamentoAcademico', $departamento)
                ->orderBy('Trabajador.NombreCompleto')
                ->get();

            $horasPorDocente = $this->obtenerHorasDocentesPorSemestreDepartamento($departamento, $semestre);
            foreach ($docentes as $doc) {
                $horas = isset($horasPorDocente[$doc->trabajador_id]) ? $horasPorDocente[$doc->trabajador_id] : ['teoria' => 0, 'practica' => 0];
                $doc->horas_teoria = $horas['teoria'];
                $doc->horas_practica = $horas['practica'];
                $doc->horas_totales = $doc->horas_teoria + $doc->horas_practica;
            }
        }

        return view('medicina.resumen.index', compact(
            'departamentos',
            'departamento',
            'semestres',
            'semestre',
            'docentes'
        ));
    }

    public function indexEscuela(Request $request)
    {
        $escuelas = user()->escuelas()->orderBy('nombre')->get();
        $escuela = $request->get('escuela') ?: (!$escuelas->isEmpty() ? $escuelas->first()->escuela_id : 0);
        $semestres = $this->listarSemestres();
        $semestre = $this->inicializarSemestre($request);

        $docentes = collect();
        if ($escuela) {
            $docentes = Trabajador::query()
                ->select([
                    'Trabajador.id as trabajador_id',
                    'Trabajador.Trabajador',
                    'Trabajador.NombreCompleto',
                    'Trabajador.Condicion as condicion_codigo',
                    'Condicion.Descripcion as condicion',
                    'Dedicacion.Descripcion as dedicacion',
                    'Categoria.Descripcion as categoria',
                ])
                ->leftJoin('Condicion', 'Trabajador.Condicion', '=', 'Condicion.Condicion')
                ->leftJoin('Dedicacion', 'Trabajador.Dedicacion', '=', 'Dedicacion.Dedicacion')
                ->leftJoin('Categoria', 'Trabajador.Categoria', '=', 'Categoria.Categoria')
                ->where(function ($query) use ($semestre, $escuela) {
                    $query->whereExists(function ($q) use ($semestre, $escuela) {
                        $q->select(DB::raw(1))
                            ->from('sga.cursos_multiples_semestre_seccion_docentes as sd')
                            ->join('sga.cursos_multiples_semestre_secciones as sec', 'sec.id', '=', 'sd.cursos_multiples_semestre_seccion_id')
                            ->join('sga.cursos_multiples_semestre as cms', 'cms.id', '=', 'sec.cursos_multiples_semestre_id')
                            ->join('Curso as c', 'c.id', '=', 'cms.curso_id')
                            ->whereColumn('sd.docente_id', 'Trabajador.id')
                            ->where('cms.semestre_id', $semestre)
                            ->where('c.Escuela', $escuela);
                    })->orWhereExists(function ($q) use ($semestre, $escuela) {
                        $q->select(DB::raw(1))
                            ->from('sga.cursos_multiples_semestre_grupo_docentes as gd')
                            ->join('sga.cursos_multiples_semestre_grupos as grp', 'grp.id', '=', 'gd.cursos_multiples_semestre_grupo_id')
                            ->join('sga.cursos_multiples_semestre_secciones as sec', 'sec.id', '=', 'grp.cursos_multiples_semestre_seccion_id')
                            ->join('sga.cursos_multiples_semestre as cms', 'cms.id', '=', 'sec.cursos_multiples_semestre_id')
                            ->join('Curso as c', 'c.id', '=', 'cms.curso_id')
                            ->whereColumn('gd.docente_id', 'Trabajador.id')
                            ->where('cms.semestre_id', $semestre)
                            ->where('c.Escuela', $escuela);
                    });
                })
                ->orderBy('Trabajador.NombreCompleto')
                ->get();

            $horasPorDocente = $this->obtenerHorasDocentesPorSemestreEscuela($escuela, $semestre);
            foreach ($docentes as $doc) {
                $horas = isset($horasPorDocente[$doc->trabajador_id]) ? $horasPorDocente[$doc->trabajador_id] : ['teoria' => 0, 'practica' => 0];
                $doc->horas_teoria = $horas['teoria'];
                $doc->horas_practica = $horas['practica'];
                $doc->horas_totales = $doc->horas_teoria + $doc->horas_practica;
            }
        }

        return view('medicina.resumen.index_escuela', compact(
            'escuelas',
            'escuela',
            'semestres',
            'semestre',
            'docentes'
        ));
    }

    public function reporte($trabajador)
    {
        $docente = Trabajador::with('departamento')->where('Trabajador', $trabajador)->first();
        if (!$docente) {
            abort(404, 'Docente no encontrado.');
        }
        $semestre = $this->inicializarSemestre(request());
        $dataReporte = $this->armarDataReporteDocente($docente, $semestre);

        return view('medicina.resumen.reporte', compact(
            'docente',
            'semestre'
        ) + $dataReporte);
    }

    public function reportePdf($trabajador)
    {
        $docente = Trabajador::with('departamento')->where('Trabajador', $trabajador)->first();
        if (!$docente) {
            abort(404, 'Docente no encontrado.');
        }
        $semestre = $this->inicializarSemestre(request());
        $dataReporte = $this->armarDataReporteDocente($docente, $semestre);

        $nombreArchivo = 'Reporte-docente-' . $docente->Trabajador . '-' . $semestre . '.pdf';

        return \PDF::loadView('medicina.resumen.reporte_pdf', compact(
            'docente',
            'semestre'
        ) + $dataReporte)->setPaper('b4')->stream($nombreArchivo);
    }

    private function obtenerHorasDocentesPorSemestreDepartamento($departamento, $semestre)
    {
        return $this->obtenerHorasDocentesPorSemestre($semestre, 'c.DepartamentoAcademico', $departamento);
    }

    private function obtenerHorasDocentesPorSemestreEscuela($escuela, $semestre)
    {
        return $this->obtenerHorasDocentesPorSemestre($semestre, 'c.Escuela', $escuela);
    }

    private function obtenerHorasDocentesPorSemestre($semestre, $campoFiltro, $valorFiltro)
    {
        $teoria = DB::connection('sqlsrv')
            ->table('sga.sesiones as ses')
            ->join('sga.cursos_multiples_semestre_seccion_docentes as sd', 'sd.id', '=', 'ses.fuente_id')
            ->join('sga.cursos_multiples_semestre_secciones as sec', 'sec.id', '=', 'sd.cursos_multiples_semestre_seccion_id')
            ->join('sga.cursos_multiples_semestre as cms', 'cms.id', '=', 'sec.cursos_multiples_semestre_id')
            ->join('Curso as c', 'c.id', '=', 'cms.curso_id')
            ->where('ses.fuente_type', CursoMultipleSemestreSeccionDocente::class)
            ->where('cms.semestre_id', $semestre)
            ->where($campoFiltro, $valorFiltro)
            ->groupBy('sd.docente_id')
            ->select('sd.docente_id', DB::raw('SUM(DATEDIFF(minute, ses.inicio, ses.fin)) as minutos'))
            ->get();

        $practica = DB::connection('sqlsrv')
            ->table('sga.sesiones as ses')
            ->join('sga.cursos_multiples_semestre_grupo_docentes as gd', 'gd.id', '=', 'ses.fuente_id')
            ->join('sga.cursos_multiples_semestre_grupos as grp', 'grp.id', '=', 'gd.cursos_multiples_semestre_grupo_id')
            ->join('sga.cursos_multiples_semestre_secciones as sec', 'sec.id', '=', 'grp.cursos_multiples_semestre_seccion_id')
            ->join('sga.cursos_multiples_semestre as cms', 'cms.id', '=', 'sec.cursos_multiples_semestre_id')
            ->join('Curso as c', 'c.id', '=', 'cms.curso_id')
            ->where('ses.fuente_type', CursoMultipleSemestreGrupoDocente::class)
            ->where('cms.semestre_id', $semestre)
            ->where($campoFiltro, $valorFiltro)
            ->groupBy('gd.docente_id')
            ->select('gd.docente_id', DB::raw('SUM(DATEDIFF(minute, ses.inicio, ses.fin)) as minutos'))
            ->get();

        $resumen = [];
        foreach ($teoria as $fila) {
            $docenteId = (int) $fila->docente_id;
            if (!isset($resumen[$docenteId])) {
                $resumen[$docenteId] = ['teoria' => 0, 'practica' => 0];
            }
            $resumen[$docenteId]['teoria'] = round(((int) $fila->minutos) / 50, 2);
        }
        foreach ($practica as $fila) {
            $docenteId = (int) $fila->docente_id;
            if (!isset($resumen[$docenteId])) {
                $resumen[$docenteId] = ['teoria' => 0, 'practica' => 0];
            }
            $resumen[$docenteId]['practica'] = round(((int) $fila->minutos) / 50, 2);
        }

        return $resumen;
    }

    private function armarDataReporteDocente(Trabajador $docente, $semestre)
    {
        $sesionesTeoria = DB::connection('sqlsrv')
            ->table('sga.sesiones as ses')
            ->join('sga.cursos_multiples_semestre_seccion_docentes as sd', 'sd.id', '=', 'ses.fuente_id')
            ->join('sga.cursos_multiples_semestre_secciones as sec', 'sec.id', '=', 'sd.cursos_multiples_semestre_seccion_id')
            ->join('sga.cursos_multiples_semestre as cms', 'cms.id', '=', 'sec.cursos_multiples_semestre_id')
            ->join('Curso as c', 'c.id', '=', 'cms.curso_id')
            ->leftJoin('Escuela as e', 'e.Escuela', '=', 'c.Escuela')
            ->where('ses.fuente_type', CursoMultipleSemestreSeccionDocente::class)
            ->where('sd.docente_id', $docente->id)
            ->where('cms.semestre_id', $semestre)
            ->select([
                'ses.id as sesion_id',
                'ses.semana',
                'ses.inicio',
                'ses.fin',
                'ses.ambiente',
                'ses.fuente_id',
                'c.Curso as curso',
                'c.Nombre as nombre',
                'c.Ciclo as ciclo',
                'c.NumeroCreditos as numerocreditos',
                DB::raw('ISNULL(e.Descripcion, c.Escuela) as escuelita'),
                'sec.codigo as seccion',
                DB::raw('NULL as grupo'),
                DB::raw("'T' as tipo"),
            ])
            ->get();

        $sesionesPractica = DB::connection('sqlsrv')
            ->table('sga.sesiones as ses')
            ->join('sga.cursos_multiples_semestre_grupo_docentes as gd', 'gd.id', '=', 'ses.fuente_id')
            ->join('sga.cursos_multiples_semestre_grupos as grp', 'grp.id', '=', 'gd.cursos_multiples_semestre_grupo_id')
            ->join('sga.cursos_multiples_semestre_secciones as sec', 'sec.id', '=', 'grp.cursos_multiples_semestre_seccion_id')
            ->join('sga.cursos_multiples_semestre as cms', 'cms.id', '=', 'sec.cursos_multiples_semestre_id')
            ->join('Curso as c', 'c.id', '=', 'cms.curso_id')
            ->leftJoin('Escuela as e', 'e.Escuela', '=', 'c.Escuela')
            ->where('ses.fuente_type', CursoMultipleSemestreGrupoDocente::class)
            ->where('gd.docente_id', $docente->id)
            ->where('cms.semestre_id', $semestre)
            ->select([
                'ses.id as sesion_id',
                'ses.semana',
                'ses.inicio',
                'ses.fin',
                'ses.ambiente',
                'ses.fuente_id',
                'c.Curso as curso',
                'c.Nombre as nombre',
                'c.Ciclo as ciclo',
                'c.NumeroCreditos as numerocreditos',
                DB::raw('ISNULL(e.Descripcion, c.Escuela) as escuelita'),
                'sec.codigo as seccion',
                'grp.codigo as grupo',
                DB::raw("'P' as tipo"),
            ])
            ->get();

        $sesiones = collect($sesionesTeoria)->merge($sesionesPractica)->values();

        $cargasMap = [];
        $totalHoras = 0;
        foreach ($sesiones as $s) {
            $inicio = Carbon::parse($s->inicio);
            $fin = Carbon::parse($s->fin);
            $duracion = round($inicio->diffInMinutes($fin) / 50, 2);
            $grupo = isset($s->grupo) && $s->grupo !== null ? (int) $s->grupo : '—';
            $key = implode('|', [$s->curso, (int) $s->seccion, $grupo]);

            if (!isset($cargasMap[$key])) {
                $cargasMap[$key] = [
                    'curso' => $s->curso,
                    'nombre' => $s->nombre ?: '—',
                    'ciclo' => $s->ciclo ?: '—',
                    'escuelita' => $s->escuelita ?: '—',
                    'numerocreditos' => $s->numerocreditos ?: '—',
                    'seccion' => (int) $s->seccion,
                    'grupo' => $grupo,
                    'horasteoria' => 0.0,
                    'horaspractica' => 0.0,
                    'horasreales' => 0.0,
                    'total' => 0.0,
                ];
            }

            if ($s->tipo === 'T') {
                $cargasMap[$key]['horasteoria'] += $duracion;
            } else {
                $cargasMap[$key]['horaspractica'] += $duracion;
                $cargasMap[$key]['horasreales'] += $duracion;
            }
            $cargasMap[$key]['total'] += $duracion;
            $totalHoras += $duracion;
        }

        $cargas = collect(array_values($cargasMap))
            ->sortBy(function ($x) {
                return $x['curso'] . '-' . $x['seccion'] . '-' . $x['grupo'];
            })
            ->values()
            ->map(function ($item, $index) {
                return (object) [
                    'numero' => str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT),
                    'curso' => $item['curso'],
                    'nombre' => $item['nombre'],
                    'ciclo' => $item['ciclo'],
                    'escuelita' => $item['escuelita'],
                    'numerocreditos' => $item['numerocreditos'],
                    'seccion' => $item['seccion'],
                    'grupo' => $item['grupo'],
                    'horasteoria' => $item['horasteoria'] > 0 ? round($item['horasteoria'], 2) : '—',
                    'horaspractica' => $item['horaspractica'] > 0 ? round($item['horaspractica'], 2) : '—',
                    'horasreales' => $item['horasreales'] > 0 ? round($item['horasreales'], 2) : '—',
                    'total' => $item['total'],
                ];
            });

        $coloresPaleta = ['#d4edda', '#cce5ff', '#fff3cd', '#f8d7da', '#e2d5f1', '#d1ecf1', '#fce8d5'];
        $cursoColores = [];
        $cursoCodigos = $cargas->pluck('curso')->unique()->values()->all();
        foreach ($cursoCodigos as $idx => $codigo) {
            $cursoColores[$codigo] = isset($coloresPaleta[$idx]) ? $coloresPaleta[$idx] : $coloresPaleta[$idx % count($coloresPaleta)];
        }

        $diasNombres = ['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb'];
        $bloquesHorario = $this->obtenerBloquesHorarioProgramables();
        $horariosPorSemana = [];
        foreach ($sesiones as $s) {
            $inicio = Carbon::parse($s->inicio);
            $fin = Carbon::parse($s->fin);
            $dia = (int) $inicio->dayOfWeek - 1;
            if ($dia < 0) {
                $dia = 6;
            }
            if ($dia > 5) {
                continue;
            }
            $cursoColor = isset($cursoColores[$s->curso]) ? $cursoColores[$s->curso] : '#f8f9fa';
            $inicioMin = ((int) $inicio->format('G') * 60) + (int) $inicio->format('i');
            $finMin = ((int) $fin->format('G') * 60) + (int) $fin->format('i');

            foreach ($bloquesHorario as $bloque) {
                if ($bloque['inicio_min'] >= $inicioMin && $bloque['fin_min'] <= $finMin) {
                    $horariosPorSemana[(int) $s->semana][] = [
                        'dia' => $dia,
                        'bloque_id' => $bloque['id'],
                        'rango' => $bloque['rango'],
                        'curso' => $s->curso,
                        'nombre' => $s->nombre ?: $s->curso,
                        'tipo' => $s->tipo,
                        'ambiente' => $s->ambiente ?: '—',
                        'color' => $cursoColor,
                    ];
                }
            }
        }

        $semanasHorario = collect(array_keys($horariosPorSemana))->sort()->values()->all();

        return [
            'cargas' => $cargas,
            'totalHoras' => $totalHoras,
            'semanasHorario' => $semanasHorario,
            'diasNombres' => $diasNombres,
            'bloquesHorario' => $bloquesHorario,
            'horariosPorSemana' => $horariosPorSemana,
            'cursoColores' => $cursoColores,
        ];
    }

    private function obtenerBloquesHorarioProgramables()
    {
        return HorarioAlt::query()
            ->select('Horario as id', 'HoraIni as hora_inicio', 'HoraFin as hora_fin')
            ->where('Dia', 'LU')
            ->where('programable', 1)
            ->orderBy('HoraIni')
            ->get()
            ->map(function ($h) {
                $ini = Carbon::parse($h->hora_inicio);
                $fin = Carbon::parse($h->hora_fin);
                return [
                    'id' => (int) $h->id,
                    'inicio_min' => ((int) $ini->format('G') * 60) + (int) $ini->format('i'),
                    'fin_min' => ((int) $fin->format('G') * 60) + (int) $fin->format('i'),
                    'rango' => $ini->format('H:i') . ' - ' . $fin->format('H:i'),
                ];
            })
            ->values()
            ->all();
    }
}
