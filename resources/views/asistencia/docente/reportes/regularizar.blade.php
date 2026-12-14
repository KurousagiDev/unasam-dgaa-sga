@extends('layouts.nifty3.app')
@section('pagetitle', 'Regularizar asistencia')

@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="#">Docentes</a></li>
            <li class="breadcrumb-item"><a
                   href="{{ route('trabajador.show', $trabajador) }}">{{ $trabajador->NombreCompleto }}</a></li>
            <li class="breadcrumb-item"><a
                   href="{{ route('asistencia.trabajador.reporte.regularizar', $trabajador) }}">Regularizar</a></li>
            <li class="breadcrumb-item active" aria-current="page">Clases</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Regularización de asistencia</h1>
    <p class="lead">
        {{ encode($curso->datoscurso->Nombre) }} · Sección {{ $curso->Seccion }}{{ $curso->Grupo ? ' · Grupo '.$curso->Grupo : '' }}
    </p>
@endsection

@section('content')
    <div class="row g-3">
        <div class="{{ user()->puedeRegularizarAsistencia() ? 'col-lg-8' : 'col-12' }}">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Datos del curso</h5>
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

            @if (user()->puedeRegularizarAsistencia())
                <div class="mt-3">
                    <a href="{{ route('asistencia.curso.s02.diagnostico', [$curso_programado, 'tipo' => $tipo]) }}"
                       class="btn btn-outline-primary btn-sm">
                        Diagnóstico / editar clases
                    </a>
                </div>
            @endif

            <div class="card mt-3">
                <div class="card-body">
                    <h5 class="card-title">Programación de clases</h5>
                    @if ($clases && $clases->count())
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm align-middle" style="font-size: 12px">
                                <thead>
                                <tr>
                                    <th class="text-center" width="10%">Semana</th>
                                    @foreach ($clases->first() as $clase)
                                        <th class="text-center">
                                            Sesión {{ $clase->sesion }}
                                            @if ($clase->curso_programado->Grupo == null)
                                                | Teoría
                                            @else
                                                | Práctica | Grupo {{ $clase->curso_programado->Grupo }}
                                            @endif
                                            <br>
                                            <span class="small text-muted fw-normal">
                                                {{ utf8_decode(ucfirst(Carbon::parse($clase->fecha_inicio)->formatLocalized('%A'))) }}
                                                {{ Carbon::parse($clase->fecha_inicio)->format('H:i') }}–{{ Carbon::parse($clase->fecha_fin)->format('H:i') }}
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
                                            <td class="text-center">
                                                @unless (Carbon::parse($clase->fecha_inicio)->isFuture())
                                                    @if ($clase->estado != 'pendiente')
                                                        <a href="{{ route('asistencia.trabajador.clase.regularizar', [
                                                                $trabajador->Trabajador,
                                                                $clase->curso_programado->getId(),
                                                                'curso_programado_type' => get_class($clase->curso_programado),
                                                                'clase_id' => $clase->id,
                                                                'tipo' => $clase->curso_programado->tipo ?: 'N',
                                                            ]) }}"
                                                           class="btn btn-success btn-sm"
                                                           target="_blank">
                                                            Asistencia regularizada
                                                        </a>
                                                        @if (in_array($curso->escuela->id, ['18','24','27','26','29','21','34','19','28']))
                                                            <a href="{{ route('asistencia.curso.s02_padre', [
                                                                    $trabajador->Trabajador,
                                                                    'clase_id' => $clase->id,
                                                                    'curso_programado_type' => get_class($clase->curso_programado),
                                                                    'curso_programado_id' => $clase->curso_programado->getId(),
                                                                    'tipo' => $clase->curso_programado->tipo ?: 'N',
                                                                ]) }}"
                                                               class="btn btn-sm btn-outline-secondary"
                                                               title="Imprimir">
                                                                <i class="pli-printer"></i>
                                                            </a>
                                                        @endif
                                                    @else
                                                        <a href="{{ route('asistencia.trabajador.clase.regularizar', [
                                                                $trabajador->Trabajador,
                                                                $clase->curso_programado->getId(),
                                                                'curso_programado_type' => get_class($clase->curso_programado),
                                                                'clase_id' => $clase->id,
                                                                'tipo' => $clase->curso_programado->tipo ?: 'N',
                                                            ]) }}"
                                                           class="btn btn-danger btn-sm"
                                                           target="_blank">
                                                            Regularización pendiente
                                                        </a>
                                                    @endif
                                                @endunless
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
                            @if (user()->puedeRegularizarAsistencia())
                                Use el panel <strong>Programar sesiones</strong> para generarlas.
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>

        @if (user()->puedeRegularizarAsistencia())
            <div class="col-lg-4">
                @include('asistencia.docente.partials._programar_sesion_curso', [
                    'trabajador' => $trabajador,
                    'curso_programado_id' => $curso_programado,
                    'curso_programado_type' => $tipo,
                    'fecha_inicio_default' => $fecha_inicio_default,
                    'tiene_sesiones' => $tiene_sesiones,
                    'nombre_curso' => encode($curso->datoscurso->Nombre),
                ])
            </div>
        @endif
    </div>
@endsection

@section('css')
@endsection
@section('js')
@endsection
