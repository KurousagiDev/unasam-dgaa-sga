@extends('auditoria::layouts.app')

@section('pagetitle', 'Auditoría - Reporte de asistencia por docente')
@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('auditoria.asistencia-docente') }}">Asistencia por docente</a></li>
            <li class="breadcrumb-item active" aria-current="page">Reporte</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Reporte de auditoría de asistencia</h1>
    <p class="lead">
        Docente: {{ $docente ? $docente->NombreCompleto : $codigo }} — Semestre: {{ $semestre }}
        <a href="{{ route('auditoria.asistencia-docente') }}" class="btn btn-sm btn-default">Volver al listado</a>
        <a href="{{ route('auditoria.asistencia-docente.reporte', ['semestre' => $semestre, 'codigo' => $codigo, 'print' => 1]) }}" class="btn btn-sm btn-primary" target="_blank" rel="noopener">Imprimir PDF</a>
    </p>
@endsection

@section('content')
    <div class="row">
        <div class="col-12 col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-12">
                            <h3 class="card-title">Cursos</h3>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-12">
                            <div class="list-group" role="tablist">
                                @foreach ($auditoria as $i => $bloque)
                                    <a href="#curso-{{ $i }}" data-bs-toggle="list" role="tab"
                                        class="list-group-item list-group-item-action d-flex align-items-center {{ $i === 0 ? 'active' : '' }}">
                                        <div class="flex-shrink-0">
                                            <div class="ratio ratio-1x1 rounded-circle m-1 p-3 bg-light d-flex align-items-center justify-content-center">
                                                <span class="fw-bold">{{ $i + 1 }}</span>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 ms-2">
                                            <span class="d-block fw-semibold">{{ $bloque['cabecera']['curso_codigo'] ?? '—' }}</span>
                                            <small class="text-muted text-break">{{ $bloque['cabecera']['curso_nombre'] ?? '—' }}</small>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-9">
            <div class="tab-content">
                @foreach ($auditoria as $i => $bloque)
                    <div class="tab-pane fade {{ $i === 0 ? 'show active' : '' }}" id="curso-{{ $i }}" role="tabpanel">
                        <div class="card">
                            <div class="card-header">
                                <strong>{{ $bloque['cabecera']['escuela_nombre'] ?? '—' }}</strong>
                                · Currícula: {{ $bloque['cabecera']['curricula'] ?? '—' }}
                                · {{ $bloque['cabecera']['curso_codigo'] ?? '—' }} — {{ $bloque['cabecera']['curso_nombre'] ?? '—' }}
                            </div>
                            <div class="card-body">
                                @if (count($bloque['sesiones']) > 0 && count($bloque['semanas']) > 0)
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-hover table-sm mb-0">
                                            <thead class="table-light">
                                                <tr>
                                                    <th class="text-center" style="min-width: 5rem;">Semana</th>
                                                    @foreach ($bloque['sesiones'] as $s)
                                                        <th class="text-center">
                                                            Sesión {{ $s['numero_sesion'] }}
                                                            @if ($s['tipo_sesion'] != $s['numero_sesion'])
                                                                <br><small class="text-muted">{{ $s['tipo_sesion'] }}</small>
                                                            @endif
                                                        </th>
                                                    @endforeach
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($bloque['semanas'] as $numero_semana)
                                                    <tr>
                                                        <td class="text-center fw-bold">{{ $numero_semana }}</td>
                                                        @foreach ($bloque['sesiones'] as $s)
                                                            @php
                                                                $celda = $bloque['matriz'][$numero_semana][$s['numero_sesion']] ?? null;
                                                                $estado = $celda['estado_resumen'] ?? '';
                                                                $situacion = $celda['situacion'] ?? '';
                                                                $colorName = $celda['color'] ?? null;
                                                                $colorLower = strtolower((string) $colorName);
                                                                $badgeClase = null;
                                                                if (in_array($colorLower, ['red'])) {
                                                                    $badgeClase = 'bg-danger';
                                                                } elseif (in_array($colorLower, ['green'])) {
                                                                    $badgeClase = 'bg-success';
                                                                } elseif (in_array($colorLower, ['yellow', 'orange'])) {
                                                                    $badgeClase = 'bg-warning text-dark';
                                                                } elseif (in_array($colorLower, ['blue'])) {
                                                                    $badgeClase = 'bg-info text-dark';
                                                                } elseif (in_array($colorLower, ['gray', 'grey'])) {
                                                                    $badgeClase = 'bg-secondary';
                                                                }
                                                                $badgeStyle = !$badgeClase && $colorName ? 'background-color: ' . e($colorName) . ';' : '';
                                                            @endphp
                                                            <td>
                                                                @if ($celda)
                                                                    <span class="badge {{ $badgeClase ?? '' }}" @if($badgeStyle) style="{{ $badgeStyle }}" @endif>{{ $estado }}</span>
                                                                    @if ($situacion)
                                                                        <br><small class="text-muted">{{ $situacion }}</small>
                                                                    @endif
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
                                @else
                                    <p class="text-muted mb-0">Sin datos de asistencia para este curso.</p>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
