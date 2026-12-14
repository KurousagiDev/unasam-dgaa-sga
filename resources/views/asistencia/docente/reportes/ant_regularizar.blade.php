@extends('layouts.nifty3.app')
@section('pagetitle', 'Regularizar asistencia')

@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="#">Docentes</a></li>
            <li class="breadcrumb-item"><a
                   href="{{ route('trabajador.show', $docente) }}">{{ $docente->NombreCompleto }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">Regularizar</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Regularizar asistencia</h1>
    <p class="lead">
        Seleccione el curso para regularizar o reprogramar clases.
    </p>
@endsection

@section('content')
    <div class="row g-3">
        <div class="{{ user()->puedeRegularizarAsistencia() ? 'col-lg-8' : 'col-12' }}">
            <div class="row g-3">
                @forelse ($cursos as $curso)
                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-start gap-3 mb-2">
                                    <span
                                        class="badge rounded-pill {{ ($curso->curso_programado_type ?? '') == 'App\CursoProgramado' ? 'bg-primary' : 'bg-danger' }}">
                                        {{ ($curso->curso_programado_type ?? '') == 'App\CursoProgramado' ? 'T' : 'P' }}
                                    </span>
                                    <div class="min-w-0">
                                        <div class="fw-semibold">{{ $curso->nombre }}</div>
                                        <div class="small text-muted">{{ $curso->nombre_escuela }}</div>
                                    </div>
                                </div>
                                <p class="small text-muted mb-2">
                                    Código: {{ $curso->curso }}
                                    · {{ ($curso->curso_programado_type ?? '') == 'App\CursoProgramado' ? 'Teoría' : 'Práctica' }}
                                    · Sección: {{ $curso->seccion }}
                                </p>
                                @if (!empty($curso->tiene_sesiones))
                                    <span class="badge bg-success mb-3">Con sesiones</span>
                                @else
                                    <span class="badge bg-secondary mb-3">Sin sesiones</span>
                                @endif
                                <div class="d-flex flex-wrap gap-2">
                                    @if ($curso->tipo_integracion != 'H')
                                        @if (user()->puedeRegularizarAsistencia())
                                            <a href="{{ route('asistencia.curso.reprogramacion.index', [$curso->curso_programado_id, 'tipo' => $curso->curso_programado_type, 'tipo_sesion' => $curso->tipo]) }}"
                                               class="btn btn-sm btn-outline-secondary">
                                                Reprogramación
                                            </a>
                                            <a href="{{ route('asistencia.curso.s02.diagnostico', [$curso->curso_programado_id, 'tipo' => $curso->curso_programado_type]) }}"
                                               class="btn btn-sm btn-outline-primary">
                                                Diagnóstico / editar clases
                                            </a>
                                        @endif
                                        <a href="{{ route('asistencia.curso.s02.regularizar', [$curso->curso_programado_id, 'tipo' => $curso->curso_programado_type]) }}"
                                           class="btn btn-sm btn-primary">
                                            Regularizar asistencia
                                        </a>
                                    @else
                                        <div class="w-100">
                                            <p class="small text-muted mb-0">
                                                No puede regularizar las asistencias de un curso hijo. Regularícelas en el curso padre.
                                            </p>
                                            @if (user()->puedeRegularizarAsistencia())
                                                <div class="d-flex flex-wrap gap-1 mt-2">
                                                    <a href="{{ route('asistencia.curso.s02.diagnostico', [$curso->curso_programado_id, 'tipo' => $curso->curso_programado_type]) }}"
                                                       class="btn btn-sm btn-outline-primary py-0 px-2"
                                                       style="font-size: 0.75rem;">
                                                        Diagnóstico / editar clases
                                                    </a>
                                                    <a href="{{ route('asistencia.curso.s02.regularizar', [$curso->curso_programado_id, 'tipo' => $curso->curso_programado_type]) }}"
                                                       class="btn btn-sm btn-primary py-0 px-2"
                                                       style="font-size: 0.75rem;">
                                                        Regularizar asistencia
                                                    </a>
                                                </div>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-info mb-0">No hay cursos para este semestre.</div>
                    </div>
                @endforelse
            </div>
        </div>

        @if (user()->puedeRegularizarAsistencia())
            <div class="col-lg-4">
                @include('asistencia.docente.partials._programar_sesiones')
            </div>
        @endif
    </div>
@endsection

@section('css')
@endsection
@section('js')
@endsection
