@extends('auditoria::layouts.app')

@section('pagetitle', 'Auditoría - Curso programado')
@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="#">Auditoría</a></li>
            <li class="breadcrumb-item active" aria-current="page">Curso programado</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Hub de auditoría</h1>
    <p class="lead">
        Reportes disponibles para el curso programado
        @if ($curso_programado->datoscurso)
            {{ $curso_programado->datoscurso->Nombre }}
        @else
            {{ $curso_programado->Curso }}
        @endif
        — Sección {{ $curso_programado->Seccion }}
    </p>
@endsection

@section('content')
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Identificación del curso</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Escuela:</strong>
                                {{ $curso_programado->datoscurso && $curso_programado->datoscurso->escuela ? $curso_programado->datoscurso->escuela->nombre : ($curso_programado->Escuela ?? '—') }}
                            </p>
                            <p class="mb-1"><strong>Currícula:</strong> {{ $curso_programado->Curricula }}</p>
                            <p class="mb-1"><strong>Código:</strong> {{ $curso_programado->Curso }}</p>
                            <p class="mb-1"><strong>Nombre:</strong>
                                {{ $curso_programado->datoscurso ? $curso_programado->datoscurso->Nombre : '—' }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Sección:</strong> {{ $curso_programado->Seccion }}</p>
                            <p class="mb-1"><strong>Semestre:</strong> {{ $curso_programado->Semestre }}</p>
                            <p class="mb-1"><strong>Docente:</strong>
                                {{ $docente ? $docente->NombreCompleto : ($curso_programado->TrabajadorTeoria ?: '—') }}
                                @if ($curso_programado->TrabajadorTeoria)
                                    <small class="text-muted">({{ $curso_programado->TrabajadorTeoria }})</small>
                                @endif
                            </p>
                            <p class="mb-0"><strong>ID curso programado:</strong> {{ $curso_programado->CursoProgramado }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 mb-3">
            <div class="card h-100">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">Informe técnico</h5>
                    <p class="card-text text-muted flex-grow-1">
                        Historial de sílabo, fórmula, registro de notas y accesos al SGA del docente.
                    </p>
                    <form method="get" action="{{ route('auditoria.curso_programado.informe', $curso_programado->CursoProgramado) }}" class="mb-3">
                        <div class="row g-2 mb-2">
                            <div class="col-6">
                                <label class="form-label form-label-sm">Fecha inicio</label>
                                <input type="date" name="fecha_inicio" class="form-control form-control-sm"
                                    value="{{ $rango['fecha_inicio'] }}">
                            </div>
                            <div class="col-6">
                                <label class="form-label form-label-sm">Fecha fin</label>
                                <input type="date" name="fecha_fin" class="form-control form-control-sm"
                                    value="{{ $rango['fecha_fin'] }}">
                            </div>
                        </div>
                        @if ($rango['duracion'])
                            <p class="small text-muted mb-2">
                                Rango por defecto: duración {{ $rango['duracion']->semestre }}
                                ({{ \Carbon\Carbon::parse($rango['duracion']->fecha_inicio)->format('d/m/Y') }}
                                –
                                {{ \Carbon\Carbon::parse($rango['duracion']->fecha_fin)->format('d/m/Y') }}).
                            </p>
                        @endif
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-sm btn-default">Ver informe</button>
                            <button type="submit" name="print" value="1" class="btn btn-sm btn-primary" formtarget="_blank">PDF</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card h-100">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">Preactas de notas</h5>
                    <p class="card-text text-muted flex-grow-1">
                        Auditoría detallada de iteraciones de preactas y valores por alumno.
                    </p>
                    <div>
                        <a href="{{ url('auditoria/preactas/' . $curso_programado->CursoProgramado) }}"
                            class="btn btn-sm btn-default">Ver preactas</a>
                        <a href="{{ url('auditoria/preactas/' . $curso_programado->CursoProgramado) }}?print=1"
                            class="btn btn-sm btn-primary" target="_blank" rel="noopener">PDF</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card h-100">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">Asistencia del docente</h5>
                    <p class="card-text text-muted flex-grow-1">
                        Matriz de asistencia del docente en el semestre del curso.
                    </p>
                    @if ($curso_programado->TrabajadorTeoria)
                        <div>
                            <a href="{{ route('auditoria.asistencia-docente.reporte', ['semestre' => $curso_programado->Semestre, 'codigo' => $curso_programado->TrabajadorTeoria]) }}"
                                class="btn btn-sm btn-default">Ver reporte</a>
                            <a href="{{ route('auditoria.asistencia-docente.reporte', ['semestre' => $curso_programado->Semestre, 'codigo' => $curso_programado->TrabajadorTeoria, 'print' => 1]) }}"
                                class="btn btn-sm btn-primary" target="_blank" rel="noopener">PDF</a>
                        </div>
                    @else
                        <p class="text-muted mb-0">Sin docente asignado.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
