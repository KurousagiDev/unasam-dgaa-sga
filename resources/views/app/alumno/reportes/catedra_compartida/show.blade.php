@extends('layouts.nifty3.app')
@section('pagetitle', 'Cátedra compartida - ' . $alumno->NombreCompleto)

@section('title')
    <div class="d-md-flex align-items-start">
        <div class="me-auto">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('alumno.show', $alumno) }}">Alumno</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('alumno.reportes', ['alumno' => $alumno, 'semestre' => $semestre->Semestre]) }}">Reportes</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Cátedra compartida</li>
                </ol>
            </nav>
            <h1 class="page-title mb-0 mt-2">Resumen de cátedra compartida</h1>
            <p class="lead mb-0">{{ $alumno->NombreCompleto }} · Semestre {{ $semestre->Semestre }}</p>
        </div>
        <div class="align-self-center pt-3 pt-md-0">
            <a href="{{ route('alumno.catedra_compartida.pdf', ['alumno' => $alumno, 'semestre' => $semestre->Semestre]) }}"
               class="btn btn-outline-danger btn-sm">
                <i class="pli-file"></i> Exportar PDF
            </a>
        </div>
    </div>
@endsection

@section('content')
    <div class="row g-3">
        <div class="col-12">
            <div class="card border">
                <div class="card-body">
                    <p class="mb-2 text-muted small text-uppercase fw-semibold">Resumen de cursos (sección y grupo del alumno)</p>
                    @if(!empty($resumenCursos))
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm mb-0">
                                <thead class="table-light">
                                        <tr>
                                        <th>Curso</th>
                                        <th width="8%">Ciclo</th>
                                            <th width="10%">Tipo</th>
                                        <th width="8%">Sección</th>
                                        <th width="8%">Grupo</th>
                                            <th>Docentes</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($resumenCursos as $item)
                                        <tr>
                                            <td><strong>{{ $item['curso_codigo'] }}</strong> · {{ encode($item['curso_nombre']) }}</td>
                                            <td class="text-center">{{ $item['ciclo'] }}</td>
                                                <td class="text-center">{{ $item['tipo'] }}</td>
                                            <td class="text-center">{{ $item['seccion'] }}</td>
                                            <td class="text-center">{{ $item['grupo'] }}</td>
                                                <td class="small">{{ !empty($item['docentes']) ? implode(', ', $item['docentes']) : 'Sin docente' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info mb-0">No registra cursos de cátedra compartida en este semestre.</div>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-12">
            <div class="card border">
                <div class="card-body">
                    <p class="mb-2 text-muted small text-uppercase fw-semibold">Horario por semana</p>
                    @if(!empty($semanasHorario) && !empty($horariosPorSemana))
                        <ul class="nav nav-tabs nav-tabs-card mb-3" role="tablist">
                            @foreach($semanasHorario as $idx => $semana)
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link {{ $idx === 0 ? 'active' : '' }}"
                                            data-bs-toggle="tab"
                                            data-bs-target="#semana-{{ $semana }}"
                                            type="button"
                                            role="tab">
                                        Semana {{ $semana }}
                                    </button>
                                </li>
                            @endforeach
                        </ul>
                        <div class="tab-content">
                            @foreach($semanasHorario as $idx => $semana)
                                @php
                                    $slotsSemana = $horariosPorSemana[$semana] ?? [];
                                    $grid = [];
                                    foreach ($slotsSemana as $s) {
                                        if (!isset($grid[$s['bloque_id']][$s['dia']])) {
                                            $grid[$s['bloque_id']][$s['dia']] = [];
                                        }
                                        $grid[$s['bloque_id']][$s['dia']][] = $s;
                                    }
                                @endphp
                                <div class="tab-pane fade {{ $idx === 0 ? 'show active' : '' }}" id="semana-{{ $semana }}" role="tabpanel">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-sm mb-0">
                                            <thead>
                                                <tr class="table-light">
                                                    <th width="14%" class="text-muted fw-semibold">Hora</th>
                                                    @foreach($diasNombres as $diaNombre)
                                                        <th class="text-muted fw-semibold">{{ $diaNombre }}</th>
                                                    @endforeach
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($bloquesHorario as $bloque)
                                                    <tr>
                                                        <td class="text-center p-1 text-muted">{{ $bloque['rango'] }}</td>
                                                        @foreach(range(0, count($diasNombres) - 1) as $dia)
                                                            <td class="p-1 small">
                                                                @if(isset($grid[$bloque['id']][$dia]))
                                                                    @php
                                                                        $celdasAgrupadas = [];
                                                                        foreach ($grid[$bloque['id']][$dia] as $celda) {
                                                                            $clave = $celda['curso_nombre'] . '|' . $celda['tipo'] . '|' . $celda['ambiente'];
                                                                            if (!isset($celdasAgrupadas[$clave])) {
                                                                                $celdasAgrupadas[$clave] = [
                                                                                    'curso_nombre' => $celda['curso_nombre'],
                                                                                    'tipo' => $celda['tipo'],
                                                                                    'ambiente' => $celda['ambiente'],
                                                                                    'color' => $celda['color'],
                                                                                    'docentes' => [],
                                                                                ];
                                                                            }
                                                                            $celdasAgrupadas[$clave]['docentes'][] = $celda['docente'];
                                                                        }
                                                                    @endphp
                                                                    @foreach($celdasAgrupadas as $celda)
                                                                        <div class="p-1 rounded mb-1" style="background-color: {{ $celda['color'] }}; color: #000;">
                                                                            <div class="fw-semibold">{{ $celda['curso_nombre'] }} ({{ $celda['tipo'] }})</div>
                                                                            <div class="small">{{ implode(', ', array_values(array_unique(array_filter($celda['docentes'])))) }}</div>
                                                                            <div class="small text-muted">{{ $celda['ambiente'] }}</div>
                                                                        </div>
                                                                    @endforeach
                                                                @else
                                                                    <span class="text-muted">—</span>
                                                                @endif
                                                            </td>
                                                        @endforeach
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="alert alert-light mb-0">No hay horarios registrados para este semestre.</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
