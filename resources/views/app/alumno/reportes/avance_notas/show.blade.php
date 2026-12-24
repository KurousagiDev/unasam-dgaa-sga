@extends('layouts.nifty3.app')
@section('pagetitle', 'Avance de notas - ' . $alumno->getId())

@section('title')
    <div class="d-md-flex align-items-start">
        <div class="me-auto">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('alumno.show', $alumno) }}">Alumno</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('alumno.reportes', ['alumno' => $alumno, 'semestre' => $semestre->Semestre]) }}">Reportes</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Avance de notas</li>
                </ol>
            </nav>
            <h1 class="page-title mb-0 mt-2">Avance de notas</h1>
            <p class="lead mb-0">{{ $alumno->NombreCompleto }} · {{ $alumno->getId() }} · Semestre {{ $semestre->Semestre }}</p>
        </div>
        <div class="align-self-center pt-3 pt-md-0 d-flex flex-wrap gap-2">
            <a href="{{ route('alumno.reportes', ['alumno' => $alumno, 'semestre' => $semestre->Semestre]) }}"
               class="btn btn-outline-secondary btn-sm">
                Volver a reportes
            </a>
            <a href="{{ route('alumno.avance_notas.pdf', [$alumno, $semestre]) }}"
               class="btn btn-outline-danger btn-sm"
               target="_blank">
                <i class="pli-file"></i> Impresión PDF
            </a>
        </div>
    </div>
@endsection

@section('content')
    <div class="row g-3">
        <div class="col-12">
            <div class="alert alert-warning mb-0">
                <strong>Importante:</strong> este documento muestra solo el avance de notas.
                Las notas finales se pueden consultar en la Boleta de notas, después de que el docente valide su preacta.
            </div>
        </div>

        <div class="col-12">
            <ul class="nav nav-tabs nav-tabs-card" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active"
                            id="tab-resumen-btn"
                            data-bs-toggle="tab"
                            data-bs-target="#tab-resumen"
                            type="button"
                            role="tab"
                            aria-controls="tab-resumen"
                            aria-selected="true">
                        Resumen y detalle
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link"
                            id="tab-graficos-btn"
                            data-bs-toggle="tab"
                            data-bs-target="#tab-graficos"
                            type="button"
                            role="tab"
                            aria-controls="tab-graficos"
                            aria-selected="false">
                        Gráficos
                    </button>
                </li>
            </ul>
            <div class="tab-content pt-3">
                <div class="tab-pane fade show active" id="tab-resumen" role="tabpanel" aria-labelledby="tab-resumen-btn">
                    <div class="row g-3">
        <div class="col-12">
            <div class="card border">
                <div class="card-body">
                    <p class="mb-2 text-muted small text-uppercase fw-semibold">Resumen de cursos</p>
                    <p class="text-muted small mb-3">
                        {{ $alumno->escuela->nombre }} · Currícula {{ $alumno->Curricula }}
                    </p>
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm align-middle mb-0">
                            <thead class="table-light">
                            <tr>
                                <th class="text-center" width="12%">Código</th>
                                <th>Curso</th>
                                <th class="text-center" width="8%">Créd.</th>
                                <th class="text-center" width="10%">Avance<br><small class="text-muted">Calc. / Red.</small></th>
                                <th class="text-center" width="10%">Cierre<br><small class="text-muted">Calc. / Red.</small></th>
                                <th class="text-center" width="12%">Pendientes</th>
                                <th class="text-center" width="16%">Estado</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($cursos as $indice => $curso)
                                @php
                                    $visible = $curso->Encuesta || $semestre->Semestre != config('settings.semestre') || guard()=='admin';
                                    $nombreCurso = $curso->datoscurso ? $curso->datoscurso->Nombre : $curso->Curso;
                                    $avance = $curso->avance;
                                    $colorCurso = color_curso($indice);
                                @endphp
                                <tr>
                                    <td class="text-center fw-bold celda-codigo" style="background-color: {{ $colorCurso }};">
                                        <a href="#curso-{{ $indice }}" class="text-decoration-none text-dark">{{ $curso->Curso }}</a>
                                    </td>
                                    <td>{{ $nombreCurso }}</td>
                                    <td class="text-center">{{ $curso->datoscurso ? $curso->datoscurso->NumeroCreditos : '—' }}</td>
                                    @if(!$curso->formulas || $curso->formulas->isEmpty())
                                        <td class="text-center">—</td>
                                        <td class="text-center">—</td>
                                        <td class="text-center">—</td>
                                        <td>Sin fórmula</td>
                                    @elseif(!$visible)
                                        <td class="text-center">—</td>
                                        <td class="text-center">—</td>
                                        <td class="text-center">—</td>
                                        <td>Encuesta pendiente</td>
                                    @else
                                        <td class="text-center fw-bold">
                                            @if($avance['promedio_avance'] !== null)
                                                {{ number_format($avance['promedio_avance'], 2, '.', '') }}
                                                <div class="small text-muted fw-normal">{{ number_format($avance['promedio_avance_redondeado'], 0, '.', '') }}</div>
                                            @else
                                                —
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if($avance['promedio_cierre'] !== null)
                                                {{ number_format($avance['promedio_cierre'], 2, '.', '') }}
                                                <div class="small text-muted">{{ number_format($avance['promedio_cierre_redondeado'], 0, '.', '') }}</div>
                                            @else
                                                —
                                            @endif
                                        </td>
                                        <td class="text-center">{{ $avance['pendientes'] }} de {{ $avance['total_hojas'] }}</td>
                                        <td class="text-center">
                                            @if($avance['completo'] && $avance['promedio_final'] !== null)
                                                <span class="badge {{ $avance['aprobado'] ? 'bg-success' : 'bg-danger' }}">
                                                    {{ $avance['aprobado'] ? 'Aprobado' : 'Desaprobado' }}
                                                    ({{ number_format($avance['promedio_final_calculado'], 2, '.', '') }} / {{ $avance['promedio_final'] }})
                                                </span>
                                            @elseif($avance['pendientes'] > 0)
                                                <span class="badge bg-warning text-dark">En curso</span>
                                            @else
                                                <span class="badge bg-secondary">Completo</span>
                                            @endif
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted">No hay cursos matriculados en este semestre.</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                    <p class="text-muted small mt-3 mb-0">
                        El promedio de avance usa solo las evaluaciones ya ingresadas.
                        El promedio de cierre trata las pendientes como 0, igual que el acta.
                        Una nota pendiente no es un cero.
                        En el resumen y el detalle se muestra el valor calculado y el redondeado.
                        Los gráficos usan solo el valor redondeado.
                    </p>
                </div>
            </div>
        </div>

        @foreach($cursos as $indice => $curso)
            @php
                $visible = $curso->Encuesta || $semestre->Semestre != config('settings.semestre') || guard()=='admin';
                $nombreCurso = $curso->datoscurso ? $curso->datoscurso->Nombre : $curso->Curso;
                $avance = $curso->avance;
                $colorCurso = color_curso($indice);
                $colorCursoFuente = color_curso_fuente($indice);
            @endphp
            <div class="col-12 col-xl-6" id="curso-{{ $indice }}">
                <div class="card border bloque-curso" style="border-left-color: {{ $colorCursoFuente }};">
                    <div class="card-body">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                            <div>
                                <h2 class="h5 mb-1">
                                    <span class="badge-curso me-1" style="background-color: {{ $colorCurso }};">{{ $curso->Curso }}</span>
                                    {{ $nombreCurso }}
                                </h2>
                                <p class="text-muted small mb-0">
                                    @if($curso->datoscurso)
                                        {{ $curso->datoscurso->NumeroCreditos }} créditos
                                    @endif
                                    @if($curso->Seccion)
                                        · Sección {{ $curso->Seccion }}
                                    @endif
                                    @if($curso->Grupo)
                                        · Grupo {{ $curso->Grupo }}
                                    @endif
                                    @if(!empty($curso->Nombredocente))
                                        · {{ $curso->Nombredocente }}
                                    @endif
                                </p>
                            </div>
                            @if($avance && !empty($avance['formula_mathml']))
                                <div class="small text-muted text-md-end formula-math-wrap">Fórmula: {!! $avance['formula_mathml'] !!}</div>
                            @elseif($avance && !empty($avance['formula_texto']))
                                <div class="small text-muted text-md-end">Fórmula: {{ $avance['formula_texto'] }}</div>
                            @endif
                        </div>

                        @if(!$curso->formulas || $curso->formulas->isEmpty())
                            <div class="alert alert-warning mb-0">
                                Este curso todavía no tiene fórmula de evaluación registrada.
                            </div>
                        @elseif(!$visible)
                            <div class="alert alert-info mb-0">
                                Srs. Estudiantes: Se les recuerda y exhorta a cumplir puntualmente las normas de índole
                                académico, por lo que se les pide completar la encuesta al
                                desempeño docente dentro de las fechas establecidas.
                            </div>
                        @else
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm align-middle mb-0">
                                    <thead>
                                    <tr>
                                        <th width="12%" style="background-color: {{ $colorCurso }};">Criterio</th>
                                        <th style="background-color: {{ $colorCurso }};">Descripción</th>
                                        <th width="10%" class="text-end" style="background-color: {{ $colorCurso }};">Peso</th>
                                        <th width="12%" class="text-end" style="background-color: {{ $colorCurso }};">Nota</th>
                                        <th width="14%" style="background-color: {{ $colorCurso }};">Estado</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($avance['criterios'] as $criterio)
                                        <tr class="fila-criterio">
                                            <td>{{ $criterio['variable'] }}</td>
                                            <td>
                                                {{ $criterio['descripcion'] }}
                                                @if(!empty($criterio['formula_mathml']))
                                                    <div class="small text-muted formula-math-wrap">{!! $criterio['formula_mathml'] !!}</div>
                                                @elseif(!empty($criterio['formula_texto']))
                                                    <div class="small text-muted">{{ $criterio['formula_texto'] }}</div>
                                                @endif
                                            </td>
                                            <td class="text-end">{{ $criterio['peso'] }}</td>
                                            <td class="text-end">
                                                {{ $criterio['nota_avance'] !== null ? number_format($criterio['nota_avance'], 2, '.', '') : '—' }}
                                            </td>
                                            <td class="text-center">
                                                @if($criterio['estado'] == 'completo' || $criterio['estado'] == 'ingresada')
                                                    Ingresada
                                                @elseif($criterio['estado'] == 'parcial')
                                                    Parcial
                                                @elseif($criterio['estado'] == 'cero')
                                                    Cero
                                                @elseif($criterio['estado'] == 'sustituida')
                                                    Sustituida
                                                @else
                                                    Pendiente
                                                @endif
                                            </td>
                                        </tr>
                                        @foreach($criterio['detalles'] as $detalle)
                                            <tr class="fila-detalle">
                                                <td>{{ $detalle['variable'] }}</td>
                                                <td>{{ $detalle['descripcion'] }}</td>
                                                <td class="text-end">{{ $detalle['peso'] }}</td>
                                                <td class="text-end">
                                                    {{ $detalle['nota'] !== null ? number_format($detalle['nota'], 2, '.', '') : '—' }}
                                                </td>
                                                <td>
                                                    @if($detalle['estado'] == 'sustituida')
                                                        Sustituida
                                                    @elseif($detalle['estado'] == 'cero')
                                                        Cero
                                                    @elseif($detalle['estado'] == 'ingresada')
                                                        Ingresada
                                                    @else
                                                        Pendiente
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endforeach
                                    </tbody>
                                    <tfoot>
                                    <tr>
                                        <td colspan="3" class="text-end fw-bold">Promedio de avance</td>
                                        <td class="text-end fw-bold">
                                            @if($avance['promedio_avance'] !== null)
                                                {{ number_format($avance['promedio_avance'], 2, '.', '') }}
                                                <div class="small text-muted fw-normal">{{ number_format($avance['promedio_avance_redondeado'], 0, '.', '') }}</div>
                                            @else
                                                —
                                            @endif
                                        </td>
                                        <td>Solo ingresadas</td>
                                    </tr>
                                    <tr>
                                        <td colspan="3" class="text-end fw-bold">Promedio de cierre</td>
                                        <td class="text-end fw-bold">
                                            @if($avance['promedio_cierre'] !== null)
                                                {{ number_format($avance['promedio_cierre'], 2, '.', '') }}
                                                <div class="small text-muted fw-normal">{{ number_format($avance['promedio_cierre_redondeado'], 0, '.', '') }}</div>
                                            @else
                                                —
                                            @endif
                                        </td>
                                        <td>Pendientes = 0</td>
                                    </tr>
                                    @if($curso->sustitutorio)
                                        <tr>
                                            <td colspan="3" class="text-end fw-bold">Sustitutorio</td>
                                            <td class="text-end fw-bold">
                                                {{ $avance['sustitutorio_nota'] !== null ? number_format($avance['sustitutorio_nota'], 2, '.', '') : '—' }}
                                            </td>
                                            <td>
                                                {{ $avance['sustitutorio_variable'] ? $avance['sustitutorio_variable'] : '—' }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="3" class="text-end fw-bold">Promedio sustituido</td>
                                            <td class="text-end fw-bold">
                                                @if($avance['promedio_sustituido'] !== null)
                                                    {{ number_format($avance['promedio_sustituido'], 2, '.', '') }}
                                                    <div class="small text-muted fw-normal">{{ number_format($avance['promedio_sustituido_redondeado'], 0, '.', '') }}</div>
                                                @else
                                                    —
                                                @endif
                                            </td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td colspan="3" class="text-end fw-bold">Aplazado</td>
                                            <td class="text-end fw-bold">
                                                @if(substr($semestre->Semestre, 4, 2) == '-0')
                                                    —
                                                @else
                                                    {{ $avance['aplazado_nota'] !== null ? number_format($avance['aplazado_nota'], 2, '.', '') : '—' }}
                                                @endif
                                            </td>
                                            <td></td>
                                        </tr>
                                    @endif
                                    @if($avance['promedio_final'] !== null)
                                        <tr>
                                            <td colspan="3" class="text-end fw-bold">Promedio final</td>
                                            <td class="text-end fw-bold">
                                                {{ number_format($avance['promedio_final_calculado'], 2, '.', '') }}
                                                <div class="small text-muted fw-normal">{{ $avance['promedio_final'] }}</div>
                                            </td>
                                            <td>{{ $avance['aprobado'] ? 'Aprobado' : 'Desaprobado' }}</td>
                                        </tr>
                                    @endif
                                    </tfoot>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
                    </div>
                </div>

                <div class="tab-pane fade" id="tab-graficos" role="tabpanel" aria-labelledby="tab-graficos-btn">
                    <div class="row g-3">
        <div class="col-12">
            <div class="row g-3">
                <div class="col-6 col-xl-3">
                    <div class="card border border-primary h-100">
                        <div class="card-body text-center">
                            <div class="display-6 fw-semibold text-primary">
                                {{ $tablero['promedio_avance'] !== null ? number_format($tablero['promedio_avance'], 2, '.', '') : '—' }}
                            </div>
                            <div class="small text-muted">
                                Redondeado {{ $tablero['promedio_avance_redondeado'] !== null ? number_format($tablero['promedio_avance_redondeado'], 2, '.', '') : '—' }}
                            </div>
                            <div class="small text-muted">Promedio ponderado de avance</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-xl-3">
                    <div class="card border border-warning h-100">
                        <div class="card-body text-center">
                            <div class="display-6 fw-semibold text-warning">
                                {{ $tablero['promedio_cierre'] !== null ? number_format($tablero['promedio_cierre'], 2, '.', '') : '—' }}
                            </div>
                            <div class="small text-muted">
                                Redondeado {{ $tablero['promedio_cierre_redondeado'] !== null ? number_format($tablero['promedio_cierre_redondeado'], 2, '.', '') : '—' }}
                            </div>
                            <div class="small text-muted">Promedio ponderado de cierre</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-xl-3">
                    <div class="card border border-info h-100">
                        <div class="card-body text-center">
                            <div class="display-6 fw-semibold text-info">
                                {{ $tablero['pct_evaluaciones'] !== null ? number_format($tablero['pct_evaluaciones'], 1, '.', '') . '%' : '—' }}
                            </div>
                            <div class="small text-muted">
                                Evaluaciones ingresadas
                                ({{ $tablero['evaluaciones_ingresadas'] }} de {{ $tablero['evaluaciones_total'] }})
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-xl-3">
                    <div class="card border border-success h-100">
                        <div class="card-body text-center">
                            <div class="display-6 fw-semibold text-success">
                                {{ $tablero['cursos_aprobatorios'] }} / {{ $tablero['cursos_con_avance'] }}
                            </div>
                            <div class="small text-muted">Cursos con avance ≥ 11</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card border">
                <div class="card-body">
                    <h2 class="h6 mb-1">Avance por curso</h2>
                    <p class="text-muted small mb-3">Escala 0–20. La línea marca la nota aprobatoria 11.</p>
                    @foreach($tablero['filas'] as $indice => $fila)
                        <div class="grafico-fila">
                            <div class="grafico-etiqueta">
                                <span class="badge-curso" style="background-color: {{ color_curso($indice) }};">{{ $fila['etiqueta'] }}</span>
                            </div>
                            <div class="grafico-pista">
                                <div class="progress avance-barra">
                                    @if($fila['visible'] && $fila['avance'] !== null)
                                        <div class="progress-bar {{ $fila['avance'] >= 11 ? 'barra-avance-ok' : 'barra-avance-bajo' }}"
                                             style="width: {{ min(100, max(0, $fila['avance'] * 5)) }}%;"></div>
                                    @endif
                                    <span class="barra-umbral"></span>
                                </div>
                            </div>
                            <div class="grafico-valor">
                                @if($fila['visible'] && $fila['avance'] !== null)
                                    {{ number_format($fila['avance'], 0, '.', '') }}
                                @else
                                    —
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card border">
                <div class="card-body">
                    <h2 class="h6 mb-1">Avance y cierre por curso</h2>
                    <p class="text-muted small mb-2">La barra ámbar es el cierre si las pendientes se registran como 0.</p>
                    <div class="d-flex flex-wrap gap-3 small text-muted mb-3">
                        <span><span class="leyenda-muestra barra-avance-ok"></span> Avance ≥ 11</span>
                        <span><span class="leyenda-muestra barra-avance-bajo"></span> Avance &lt; 11</span>
                        <span><span class="leyenda-muestra barra-cierre"></span> Cierre</span>
                    </div>
                    @foreach($tablero['filas'] as $indice => $fila)
                        <div class="grafico-fila grafico-fila-doble">
                            <div class="grafico-etiqueta">
                                <span class="badge-curso" style="background-color: {{ color_curso($indice) }};">{{ $fila['etiqueta'] }}</span>
                            </div>
                            <div class="grafico-pista">
                                <div class="progress avance-barra avance-barra-doble">
                                    @if($fila['visible'] && $fila['avance'] !== null)
                                        <div class="progress-bar {{ $fila['avance'] >= 11 ? 'barra-avance-ok' : 'barra-avance-bajo' }}"
                                             style="width: {{ min(100, max(0, $fila['avance'] * 5)) }}%;"></div>
                                    @endif
                                    <span class="barra-umbral"></span>
                                </div>
                                <div class="progress avance-barra avance-barra-doble">
                                    @if($fila['visible'] && $fila['cierre'] !== null)
                                        <div class="progress-bar barra-cierre"
                                             style="width: {{ min(100, max(0, $fila['cierre'] * 5)) }}%;"></div>
                                    @endif
                                    <span class="barra-umbral"></span>
                                </div>
                            </div>
                            <div class="grafico-valor">
                                @if($fila['visible'])
                                    {{ $fila['avance'] !== null ? number_format($fila['avance'], 0, '.', '') : '—' }}
                                    <br>
                                    {{ $fila['cierre'] !== null ? number_format($fila['cierre'], 0, '.', '') : '—' }}
                                @else
                                    —
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card border">
                <div class="card-body">
                    <h2 class="h6 mb-1">Evaluaciones ingresadas por curso</h2>
                    <p class="text-muted small mb-3">Porcentaje de hojas de la fórmula que ya tienen nota.</p>
                    @foreach($tablero['filas'] as $indice => $fila)
                        <div class="grafico-fila">
                            <div class="grafico-etiqueta">
                                <span class="badge-curso" style="background-color: {{ color_curso($indice) }};">{{ $fila['etiqueta'] }}</span>
                            </div>
                            <div class="grafico-pista">
                                <div class="progress avance-barra">
                                    @if($fila['visible'] && $fila['pct_ingresadas'] !== null)
                                        <div class="progress-bar barra-ingreso"
                                             style="width: {{ min(100, max(0, $fila['pct_ingresadas'])) }}%;"></div>
                                    @endif
                                </div>
                            </div>
                            <div class="grafico-valor">
                                @if($fila['visible'] && $fila['pct_ingresadas'] !== null)
                                    {{ number_format($fila['pct_ingresadas'], 1, '.', '') }}%
                                @else
                                    —
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('css')
    <style>
        .formula-math-wrap math {
            font-size: 1em;
            vertical-align: middle;
        }

        .celda-codigo,
        .badge-curso,
        .tabla-notas thead th,
        table thead th[style*="background-color"] {
            color: #222;
        }

        .badge-curso {
            display: inline-block;
            min-width: 4.5rem;
            padding: 0.15rem 0.45rem;
            border-radius: 0.35rem;
            font-weight: 600;
            font-size: 0.8rem;
            text-align: center;
        }

        .grafico-fila {
            display: grid;
            grid-template-columns: 6.5rem 1fr 3.2rem;
            gap: 0.6rem;
            align-items: center;
            margin-bottom: 0.55rem;
        }

        .grafico-fila-doble {
            align-items: center;
            margin-bottom: 0.85rem;
        }

        .grafico-valor {
            text-align: right;
            font-size: 0.85rem;
            font-variant-numeric: tabular-nums;
        }

        .avance-barra {
            position: relative;
            height: 0.7rem;
            background-color: var(--bs-secondary-bg);
        }

        .avance-barra-doble {
            height: 0.55rem;
            margin-bottom: 0.2rem;
        }

        .barra-avance-ok {
            background-color: #57a663;
        }

        .barra-avance-bajo {
            background-color: #dc7272;
        }

        .barra-cierre {
            background-color: #e29956;
        }

        .barra-ingreso {
            background-color: #5e98cb;
        }

        .leyenda-muestra {
            display: inline-block;
            width: 0.85rem;
            height: 0.55rem;
            margin-right: 0.25rem;
            vertical-align: middle;
            border-radius: 0.15rem;
        }

        .barra-umbral {
            position: absolute;
            top: 0;
            bottom: 0;
            left: 55%;
            width: 1px;
            background: var(--bs-primary);
            z-index: 2;
        }

        .bloque-curso {
            border-left-width: 4px !important;
        }

        .fila-criterio td {
            font-weight: 600;
            background-color: var(--bs-tertiary-bg);
        }

        .fila-detalle td:first-child,
        .fila-detalle td:nth-child(2) {
            padding-left: 1.25rem;
        }

        @media (max-width: 575.98px) {
            .grafico-fila {
                grid-template-columns: 5.2rem 1fr 2.8rem;
            }
        }
    </style>
@endsection
