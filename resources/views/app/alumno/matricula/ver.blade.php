@extends('layouts.nifty3.app')
@section('pagetitle', 'Ficha de matrícula - ' . $alumno->NombreCompleto)

@section('title')
    <div class="d-md-flex">
        <div class="me-auto">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="#">Alumno</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('alumno.show', $alumno) }}">{{ $alumno->NombreCompleto }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('alumno.matricula.index', $alumno) }}">Matrícula</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Ficha</li>
                </ol>
            </nav>
            <h1 class="page-title mb-0 mt-2">
                {{ $validacion ? 'Ficha de matrícula' : 'Proforma de matrícula' }}
                <small>{{ $semestre->Semestre }}</small>
            </h1>
            <p class="lead">
                Revise los cursos del semestre antes de imprimir la ficha.
            </p>
        </div>
        <div class="align-self-center">
            <div class="d-inline-flex justify-content-end pt-xl-5 gap-2 ms-auto">
                @if ($puede_revalidar)
                    <form method="POST" action="{{ route('alumno.matricula.revalidar', [$alumno, $semestre->Semestre]) }}"
                          onsubmit="return confirm('Se generará una nueva constancia con los cursos actuales. ¿Continuar?');">
                        {{ csrf_field() }}
                        <button type="submit" class="btn btn-success hstack gap-2">
                            <i class="pli-check-2 icon-2x fs-4"></i>
                            <span class="vr"></span>
                            {{ $validacion ? 'Revalidar' : 'Validar' }}
                        </button>
                    </form>
                @endif
                @if ($matriculado)
                    <a href="{{ route('alumno.matricula.show', [$alumno, $semestre->Semestre]) }}?pdf=1"
                       class="btn btn-primary hstack gap-2" target="_blank">
                        <i class="pli-printer icon-2x fs-4"></i>
                        <span class="vr"></span>
                        Imprimir
                    </a>
                @elseif ($constancia_disponible)
                    <a href="{{ route('alumno.matricula.show', [$alumno, $semestre->Semestre]) }}?constancia=1"
                       class="btn btn-light hstack gap-2" target="_blank">
                        <i class="pli-file icon-2x fs-4"></i>
                        <span class="vr"></span>
                        Ver constancia archivada
                    </a>
                @endif
            </div>
        </div>
    </div>
@endsection

@section('content')
    <div class="row g-3">
        <div class="col-12 col-xl-10 offset-xl-1">
            @if (session('status'))
                <div class="alert alert-{{ session('alert') ? session('alert') : 'success' }}">
                    {{ session('status') }}
                </div>
            @endif
            @if ($validacion_sin_matricula)
                <div class="alert alert-danger">
                    <h4 class="alert-heading mb-2">Validación sin matrícula vigente</h4>
                    <p class="mb-2">
                        Existe una validación de matrícula del semestre {{ $semestre->Semestre }}, pero el alumno ya no tiene cursos matriculados.
                        Esta ficha no corresponde a una matrícula activa.
                    </p>
                    <p class="mb-0">
                        La validación registró <strong>{{ $validacion->cursos }}</strong>
                        {{ (int) $validacion->cursos === 1 ? 'curso' : 'cursos' }}
                        @if ($validacion->validador)
                            y fue realizada por <strong>{{ $validacion->validador->NombreCompleto }}</strong>
                        @endif
                        @if ($validacion->fecha_validacion)
                            el <strong>{{ Carbon::parse($validacion->fecha_validacion)->format('d/m/Y h:i A') }}</strong>
                        @endif.
                    </p>
                </div>
            @elseif (!$matriculado)
                <div class="alert alert-warning">
                    <h4 class="alert-heading mb-2">Sin cursos matriculados</h4>
                    <p class="mb-0">No hay cursos en el semestre {{ $semestre->Semestre }} para generar la ficha de matrícula.</p>
                </div>
            @elseif (!$validacion)
                <div class="alert alert-warning mb-3">
                    Esta es una proforma. La matrícula todavía no ha sido validada por la dirección de escuela.
                </div>
            @elseif ($cursos_distintos)
                <div class="alert alert-warning">
                    La validación registró <strong>{{ $validacion->cursos }}</strong> cursos y actualmente figuran
                    <strong>{{ $cursos->count() }}</strong>. La impresión usa los cursos actuales, no la constancia archivada.
                </div>
            @else
                <div class="alert alert-success">
                    Matrícula validada
                    @if ($validacion->validador)
                        por <strong>{{ $validacion->validador->NombreCompleto }}</strong>
                    @endif
                    @if ($validacion->fecha_validacion)
                        el {{ Carbon::parse($validacion->fecha_validacion)->format('d/m/Y h:i A') }}
                    @endif
                    , con {{ $validacion->cursos }} curso(s) registrados.
                </div>
            @endif

            @if ($estado_alumno && !$estado_alumno->puede_matricularse)
                <div class="alert alert-danger">
                    Motivo: {{ $estado_alumno->detalle_estado ? encode($estado_alumno->detalle_estado->descripcion) : 'El alumno no puede matricularse en este semestre.' }}
                </div>
            @endif

            <div class="card">
                <div class="card-body">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-3">
                        <div>
                            <h5 class="card-title mb-1">{{ $alumno->NombreCompleto }}</h5>
                            <p class="mb-0 text-muted">
                                {{ $alumno->getId() }}
                                · {{ $alumno->escuela->nombre }}
                                · Currícula {{ $alumno->Curricula }}
                            </p>
                        </div>
                        <div class="text-md-end">
                            @if ($validacion_sin_matricula)
                                <span class="badge bg-danger">No matriculado</span>
                            @elseif ($validacion)
                                <span class="badge bg-success">Validada</span>
                            @else
                                <span class="badge bg-warning text-dark">No validada</span>
                            @endif
                            @if ($cursos->first())
                                <div class="small text-muted mt-2">
                                    Fecha de matrícula: {{ $cursos->first()->fecha_creacion }}
                                    @if ($cursos->first()->usuario_creacion)
                                        <br>{{ $cursos->first()->usuario_creacion }}
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>

                    @if ($matriculado)
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th class="text-center" width="5%">N°</th>
                                        <th>Curso</th>
                                        <th class="text-center" width="10%">Grupo</th>
                                        <th class="text-center" width="8%">Ciclo</th>
                                        <th class="text-center" width="8%">Créditos</th>
                                        <th class="text-center" width="8%">Vez</th>
                                        <th class="text-end" width="10%">Costo</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($cursos as $key => $curso)
                                        <tr>
                                            <td class="text-center">{{ $key + 1 }}</td>
                                            <td>
                                                {{ $curso->nombre }}
                                                <div class="small text-muted">{{ $curso->curricula }} {{ $curso->codigo }}</div>
                                            </td>
                                            <td class="text-center">{{ $curso->seccion }} - {{ $curso->grupo }}</td>
                                            <td class="text-center">{{ $curso->ciclo->romano }}</td>
                                            <td class="text-center">{{ $curso->numero_creditos }}</td>
                                            <td class="text-center">{{ $curso->vez }}</td>
                                            <td class="text-end">{{ number_format($curso->costo_creditos, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="3"></td>
                                        <td class="fw-bold text-end">Créditos</td>
                                        <td class="fw-bold text-center">{{ $cursos->sum('numero_creditos') }}</td>
                                        <td class="fw-bold text-end">Costo</td>
                                        <td class="fw-bold text-end">S/ {{ number_format($cursos->sum('costo_creditos'), 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="5" class="fw-bold text-end">Costo por matrícula</td>
                                        <td colspan="2" class="fw-bold text-end">
                                            S/ {{ number_format($alumno->getCostoMatricula($semestre->Semestre), 2) }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="5" class="fw-bold text-end">
                                            Costo total{{ $semestre->tipo && $semestre->tipo->costo_fijo ? ' **' : '' }}
                                        </td>
                                        <td colspan="2" class="fw-bold text-end">
                                            S/ {{ number_format($cursos->sum('costo_creditos') + $alumno->getCostoMatricula($semestre->Semestre), 2) }}
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        @if ($semestre->tipo && $semestre->tipo->costo_fijo)
                            <p class="small text-muted mt-3 mb-0">
                                ** Monto referencial. El monto real puede aumentar dependiendo del número de alumnos matriculados en el semestre.
                            </p>
                        @endif
                    @endif

                    @if ($validacion && $validacion->uuid && !$validacion_sin_matricula)
                        <div class="row g-3 align-items-center mt-2">
                            <div class="col-md-8">
                                <p class="small text-muted mb-1">
                                    Puede verificar la validez de esta constancia en
                                    <a href="{{ config('app.url') . '/constancias/verificar/' . $validacion->uuid }}">
                                        {{ config('app.url') . '/constancias/verificar/' . $validacion->uuid }}
                                    </a>
                                </p>
                                @if (!$constancia_disponible)
                                    <p class="small text-danger mb-0">La constancia archivada no está disponible. Es necesario revalidar esta ficha para generar el archivo oficial.</p>
                                @endif
                            </div>
                            <div class="col-md-4 text-md-end">
                                {!! QrCode::errorCorrection('M')->margin(0)->size(120)->generate(config('app.url') . '/constancias/verificar/' . $validacion->uuid) !!}
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
