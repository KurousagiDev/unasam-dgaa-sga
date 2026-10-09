@extends('layouts.nifty3.app')
@section('pagetitle', 'Registro de asistencia')

@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="#">Docentes</a></li>
            <li class="breadcrumb-item"><a
                   href="{{ route('trabajador.show', $docente) }}">{{ $docente->NombreCompleto }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">Asistencia</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Registro de asistencia de estudiantes</h1>
    <p class="lead">
        Seleccione el curso con clase en este momento para registrar la asistencia.
    </p>
@endsection

@section('content')
    <div class="row g-3">
        <div class="{{ user()->administrador() ? 'col-lg-8' : 'col-12' }}">
            <div class="row g-3">
                @forelse ($cursos->whereInLoose('tipo', ['P', 'N']) as $curso)
                    <div class="col-md-6">
                        <div class="card h-100 border-primary border-opacity-25">
                            <div class="card-body">
                                <div class="d-flex align-items-start gap-3 mb-2">
                                    <span
                                        class="badge rounded-pill {{ $curso->tipo_sesion == 'P' ? 'bg-success' : 'bg-danger' }}">
                                        {{ $curso->tipo_sesion }}
                                    </span>
                                    <div class="min-w-0">
                                        <div class="fw-semibold">{{ $curso->nombre_curso }}</div>
                                        <div class="small text-muted">{{ $curso->nombre_escuela }}</div>
                                    </div>
                                </div>
                                <p class="small text-muted mb-3">
                                    Código: {{ $curso->curso_id }} · Sección: {{ $curso->seccion }}
                                </p>
                                <div class="text-center">
                                    @if ($curso->estado == 'pendiente' || $curso->estado == 'COMPLETADO')
                                        <a href="{{ route('asistencia.trabajador.clase.edit', [
                                            $docente->Trabajador,
                                            $curso->curso_programado_id,
                                            'curso_programado_type' => $curso->curso_programado_type,
                                            'clase_id' => $curso->id,
                                            'tipo' => $curso->tipo,
                                        ]) }}"
                                           class="btn btn-sm btn-primary">
                                            Registrar asistencia
                                        </a>
                                    @else
                                        <div class="alert alert-danger py-2 mb-0">
                                            {{ decode($curso->estado) }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-info mb-0">No hay cursos con clase en este momento.</div>
                    </div>
                @endforelse
            </div>
        </div>

        @if (user()->administrador())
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
