@extends('layouts.nifty3.app')
@section('pagetitle', 'Diagnóstico de clases')

@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="#">Docentes</a></li>
            <li class="breadcrumb-item"><a
                   href="{{ route('trabajador.show', $trabajador) }}">{{ $trabajador->NombreCompleto }}</a></li>
            <li class="breadcrumb-item"><a
                   href="{{ route('asistencia.trabajador.reporte.regularizar', $trabajador) }}">Regularizar</a></li>
            <li class="breadcrumb-item active" aria-current="page">Diagnóstico</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Diagnóstico y edición de clases</h1>
    <p class="lead">
        {{ encode($curso->datoscurso->Nombre) }} · Sección {{ $curso->Seccion }}{{ $curso->Grupo ? ' · Grupo '.$curso->Grupo : '' }}
    </p>
@endsection

@section('content')
    <div class="row g-3">
        <div class="col-12">
            @if (session('flash_message'))
                <div class="alert alert-success">{{ session('flash_message') }}</div>
            @endif
            @if (session('flash_error'))
                <div class="alert alert-danger">{{ session('flash_error') }}</div>
            @endif

            <div class="card">
                <div class="card-body">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <h5 class="card-title mb-0">Datos del curso</h5>
                        <a href="{{ route('asistencia.curso.s02.regularizar', [$curso_programado, 'tipo' => $tipo]) }}"
                           class="btn btn-sm btn-outline-secondary">
                            Volver a regularizar
                        </a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm align-middle mb-0" style="font-size: 12px">
                            <tbody>
                            <tr>
                                <th class="bg-light" style="width: 18%">Semestre</th>
                                <td>{{ $curso->Semestre }}</td>
                                <th class="bg-light" style="width: 18%">Créditos</th>
                                <td>{{ encode($curso->datoscurso->NumeroCreditos) }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Docente</th>
                                <td colspan="3">{{ encode($trabajador->NombreCompleto) }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Asignatura</th>
                                <td colspan="3">{{ encode($curso->datoscurso->Nombre) }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Escuela</th>
                                <td>{{ strtoupper($curso->escuela->nombre) }}</td>
                                <th class="bg-light">Grupo</th>
                                <td>{{ $curso->Seccion }} {{ $curso->Grupo }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Facultad</th>
                                <td>{{ $curso->escuela->facultad->nombre }}</td>
                                <th class="bg-light">Matriculados</th>
                                <td>{{ $curso->Matriculado }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Departamento</th>
                                <td colspan="3">{{ $curso->datoscurso->departamento->nombre }}</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-body">
                    <h5 class="card-title">Programación de clases</h5>
                    @if ($clases && $clases->count())
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm align-middle" style="font-size: 12px">
                                <thead>
                                <tr>
                                    <th class="text-center" width="8%">Semana</th>
                                    @foreach ($clases->first() as $clase)
                                        <th class="text-center">
                                            Sesión {{ $clase->sesion_numero }}
                                            @if ($clase->curso_programado->Grupo == null)
                                                | Teoría
                                            @else
                                                | Práctica | Grupo {{ $clase->curso_programado->Grupo }}
                                            @endif
                                            <br>
                                            <span class="small text-muted fw-normal">
                                                {{ $clase->horas }} h
                                            </span>
                                        </th>
                                    @endforeach
                                </tr>
                                </thead>
                                <tbody>
                                @foreach ($clases as $numero_semana => $semanas)
                                    <tr>
                                        <td class="text-center fw-semibold">{{ $numero_semana }}</td>
                                        @foreach ($semanas as $clase)
                                            <td class="align-top">
                                                <div class="small mb-2">
                                                    <div><strong>ID:</strong> {{ $clase->id }}</div>
                                                    <div>
                                                        <strong>Inicio:</strong>
                                                        {{ Carbon::parse($clase->fecha_inicio)->format('d/m/Y H:i') }}
                                                    </div>
                                                    <div>
                                                        <strong>Fin:</strong>
                                                        {{ Carbon::parse($clase->fecha_fin)->format('d/m/Y H:i') }}
                                                    </div>
                                                    <div><strong>N° clases sesión:</strong> {{ $clase->num_clases_sesion }}</div>
                                                    <div>
                                                        <strong>Estado:</strong>
                                                        <span class="badge {{ $clase->estado == 'pendiente' ? 'bg-warning text-dark' : 'bg-success' }}">
                                                            {{ $clase->estado }}
                                                        </span>
                                                    </div>
                                                    @if ($clase->ambiente)
                                                        <div><strong>Ambiente:</strong> {{ $clase->ambiente }}</div>
                                                    @endif
                                                    <div>
                                                        <strong>Validado:</strong> {{ $clase->validado ? 'Sí' : 'No' }}
                                                        · <strong>Regularizado:</strong> {{ $clase->regularizado ? 'Sí' : 'No' }}
                                                    </div>
                                                    <div><strong>Inasistencias:</strong> {{ $clase->num_inasistencias }}</div>
                                                </div>
                                                <div class="d-flex flex-wrap gap-1">
                                                    <a href="{{ route('asistencia.curso.clase.edit', [$curso_programado, $clase->id, 'tipo' => $tipo]) }}"
                                                       class="btn btn-primary btn-sm">
                                                        Editar
                                                    </a>
                                                    <form action="{{ route('asistencia.curso.clase.destroy', [$curso_programado, $clase->id, 'tipo' => $tipo]) }}"
                                                          method="POST"
                                                          class="d-inline form-eliminar-clase">
                                                        {{ csrf_field() }}
                                                        {{ method_field('DELETE') }}
                                                        <button type="submit" class="btn btn-danger btn-sm">
                                                            Eliminar
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-warning mb-0">
                            No hay clases programadas para este curso.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@section('css')
@endsection
@section('js')
    <script>
        document.querySelectorAll('.form-eliminar-clase').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                event.preventDefault();
                var target = this;
                Swal.fire({
                    title: '¿Eliminar esta clase?',
                    text: 'Se eliminarán también inasistencias y reprogramaciones asociadas. Esta operación no se puede revertir.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Sí, eliminar',
                    cancelButtonText: 'Cancelar'
                }).then(function (result) {
                    if (result.isConfirmed) {
                        target.submit();
                    }
                });
            });
        });
    </script>
@endsection
