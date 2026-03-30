@extends('layouts.nifty3.app')
@section('pagetitle', 'Matrícula - ' . $alumno->NombreCompleto)

{{-- Cabecera --}}
@section('title')
    <div class="d-md-flex">
        <div class="me-auto">
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="#">Alumno</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('alumno.show', $alumno) }}">{{ $alumno->NombreCompleto }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Matrícula</li>
                </ol>
            </nav>
            <!-- END : Breadcrumb -->
            <h1 class="page-title mb-0 mt-2">Matrícula <small>{{$alumno->codigo}} • {{$alumno->NombreCompleto}} • {{$alumno->Curricula}} </small></h1>
            <p class="lead">
                Vea el estado de la matrícula del semestre y formalize su proceso de matrícula.
            </p>
        </div>

    </div>

@endsection

{{-- Content --}}
@section('content')

    <div class="row g-3">
        <div class="col-12 col-md-8">
            <div class="card">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12 text-center">
                            @if (
                                $semestre !== config('settings.semestre') ||
                                    !config('settings.matricula') ||
                                    !$proceso ||
                                    (!!$estado_alumno->puede_matricularse && !$estado_alumno->puede_matricularse) ||
                                    !$horario)
                                <div class="h1 text-danger">
                                    No puede matricularse este semestre
                                </div>
                            @else
                                <div class="h1 text-secondary">
                                    Puede matricularse este semestre
                                </div>
                            @endif
                        </div>
                        <div class="col-12 col-md-8">
                            <div class="alert alert-light">
                                A continuación puede revisar los requisitos previos y condiciones de inicio de la matrícula y ver si cumple o no con todo lo
                                necesario para iniciar el proceso de matrícula.
                            </div>
                        </div>

                        <div class="col-12 col-md-4">

                            <div class="row g-2">
                                <div class="col-12 text-center">
                                    @if (user()->can('matricular', $alumno))
                                        <div class="d-grid">
                                            <a href="{{ route('alumno.matricula.create', $alumno) }}" class="btn btn-primary btn-lg" type="button">
                                                Ir a la matrícula {{ config('settings.matricula_extemporanea') ? 'extemporánea' : '' }}
                                                <i class="psi-right-4 ms-3 fs-5"></i>
                                            </a>
                                        </div>
                                    @endif
                                </div>

                                <div class="col-12 text-center">
                                    <div class="btn-group">
                                        <a href="{{ route('alumno.matricula.show', [$alumno, $semestre]) }}" target="_blank"
                                        class="btn btn-outline-secondary border-0 fw-bold text-uppercase rounded-0" type="button">
                                            <i class="psi-diploma me-2 fs-4"></i>
                                            Ver ficha
                                        </a>
                                        @if (!$validacion)
                                            <a href="{{ route('alumno.recibos.index', $alumno) }}" target="_blank"
                                            class="btn btn-outline-info border-0 fw-bold text-uppercase rounded-0" type="button">
                                                Registrar recibos
                                                <i class="psi-dollar ms-2 fs-4"></i>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="col-12 col-md-8">
                            <div class="row g-3">
                                <div class="col-12">
                                    <ul class="list-group">
                                        <li class="list-group-item list-group-item-action">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0 me-2">
                                                    <div
                                                         class="img-sm ratio ratio-1x1 text-{{ $semestre !== config('settings.semestre') ? 'danger' : 'success' }} rounded-circle">
                                                        @if ($semestre === config('settings.semestre'))
                                                            <i class="d-flex align-items-center justify-content-center pli-yes fs-2"></i>
                                                        @else
                                                            <i class="d-flex align-items-center justify-content-center psi-close fs-2"></i>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <h5 class="mb-1">Semestre actual</h5>
                                                    @if ($semestre !== config('settings.semestre'))
                                                        <p class="mb-1">El semestre no está actualmente activo.</p>
                                                    @else
                                                        <p class="mb-1">El semestre seleccionado es el actualmente activo.</p>
                                                    @endif
                                                    @if ($semestre !== config('settings.semestre'))
                                                        <small>
                                                            No puede modificar o eliminar matrículas de otro semestre diferente al actual.
                                                        </small>
                                                    @endif
                                                </div>
                                            </div>
                                        </li>
                                        <li class="list-group-item list-group-item-action {{ !config('settings.semestre') ? '' : '' }}">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0 me-2">
                                                    <div
                                                         class="img-sm ratio ratio-1x1 text-{{ !config('settings.matricula') ? 'danger' : 'success' }} rounded-circle">
                                                        @if (config('settings.matricula'))
                                                            <i class="d-flex align-items-center justify-content-center pli-yes fs-2"></i>
                                                        @else
                                                            <i class="d-flex align-items-center justify-content-center psi-close fs-2"></i>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <h5 class="mb-1">Periodo de matrícula</h5>
                                                    <p class="mb-1">
                                                        El periodo de matrícula {{ !config('settings.matricula') ? 'NO' : '' }} se encuentra dentro de las fechas
                                                        establecidas.
                                                    </p>
                                                    @if (!config('settings.matricula'))
                                                        <small>
                                                            Revise el <a href="/res/cronogramas/{{ $semestre }}.pdf" target="_blank">calendario académico</a> y
                                                            asegúrese que las fechas estan dentro del rango correspondiente.
                                                        </small>
                                                    @endif
                                                </div>
                                            </div>
                                        </li>
                                        <li class="list-group-item list-group-item-action {{ !$proceso ? '' : '' }}">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0 me-2">
                                                    <div class="img-sm ratio ratio-1x1 text-{{ !$proceso ? 'danger' : 'success' }} rounded-circle">
                                                        @if ($proceso)
                                                            <i class="d-flex align-items-center justify-content-center pli-yes fs-2"></i>
                                                        @else
                                                            <i class="d-flex align-items-center justify-content-center psi-close fs-2"></i>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <h5 class="mb-1">Proceso por escuela</h5>
                                                    <p class="mb-1">El proceso de matrícula {{ !$proceso ? 'NO' : '' }} está activo para su escuela.</p>
                                                    @if (!$proceso)
                                                        <small>
                                                            Se ha suspendido el proceso de matrícula para su escuela, esto puede suceder por que el
                                                            <a href="/res/cronogramas/{{ $semestre }}.pdf" target="_blank">calendario académico</a> da una
                                                            fecha
                                                            específica para la matrícula de su escuela.
                                                        </small>
                                                    @endif
                                                </div>
                                            </div>
                                        </li>
                                        @if (!!$estado_alumno)
                                            <li class="list-group-item list-group-item-action">
                                                <div class="d-flex align-items-center">
                                                    <div class="flex-shrink-0 me-2">
                                                        <div
                                                             class="img-sm ratio ratio-1x1 text-{{ !$estado_alumno->puede_matricularse ? 'danger' : 'success' }} rounded-circle">
                                                            @if ($estado_alumno->puede_matricularse)
                                                                <i class="d-flex align-items-center justify-content-center pli-yes fs-2"></i>
                                                            @else
                                                                <i class="d-flex align-items-center justify-content-center psi-close fs-2"></i>
                                                            @endif
                                                        </div>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <h5 class="mb-1">Estado del alumno</h5>
                                                        @if (!$estado_alumno->puede_matricularse)
                                                            <p class="mb-1">Su estado es el siguiente: {{ $estado_alumno->detalle_estado->descripcion }}.</p>
                                                        @else
                                                            <p class="mb-1">Cumple con el estado requerido para iniciar la matrícula.</p>
                                                        @endif
                                                        @if (!$estado_alumno->puede_matricularse)
                                                            <small>
                                                                Si cree que es un error, póngase en contacto con su dirección de escuela o la Oficina General de
                                                                Estudios.
                                                            </small>
                                                        @endif
                                                    </div>
                                                </div>
                                            </li>
                                        @else
                                            <li class="list-group-item list-group-item-action ">
                                                <div class="d-flex align-items-center">
                                                    <div class="flex-shrink-0 me-2">
                                                        <div class="img-sm ratio ratio-1x1 text-danger rounded-circle">
                                                            <i class="d-flex align-items-center justify-content-center psi-close fs-2"></i>
                                                        </div>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <h5 class="mb-1">Estado del alumno</h5>
                                                        <p class="mb-1">No se podido definir su estado durante este semestre</p>
                                                        <small>
                                                            Póngase en contacto con la Oficina General de Estudios para que pueda ser procesado.
                                                        </small>
                                                    </div>
                                                </div>
                                            </li>
                                        @endif
                                        <li class="list-group-item list-group-item-action {{ !$horario ? '' : '' }}">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0 me-2">
                                                    <div class="img-sm ratio ratio-1x1 text-{{ !$horario ? 'danger' : 'success' }} rounded-circle">
                                                        @if ($horario)
                                                            <i class="d-flex align-items-center justify-content-center pli-yes fs-2"></i>
                                                        @else
                                                            <i class="d-flex align-items-center justify-content-center psi-close fs-2"></i>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <h5 class="mb-1">Horarios de clase</h5>
                                                    @if (!$horario)
                                                        <p class="mb-1">Su dirección de escuela no ha concluido con la programación de horarios.</p>
                                                    @else
                                                        <p class="mb-1">Los horarios de su escuela están listos.</p>
                                                    @endif
                                                    @if (!$horario)
                                                        <small>
                                                            Póngase en contacto con su dirección de escuela para que concluya con el proceso de ingreso y validación
                                                            de los
                                                            horarios.
                                                        </small>
                                                    @endif
                                                </div>
                                            </div>
                                        </li>
                                        @if (config('settings.matricula_extemporanea'))
                                            <li class="list-group-item list-group-item-action ">
                                                <div class="d-flex align-items-center">
                                                    <div class="flex-shrink-0 me-2">
                                                        <div class="img-sm ratio ratio-1x1 text-warning rounded-circle">
                                                            <i class="d-flex align-items-center justify-content-center pli-danger fs-2"></i>
                                                        </div>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <h5 class="mb-1">Matrícula extemporánea</h5>
                                                        <p class="mb-1">La matrícula extemporánea se realiza solamente en su dirección de escuela.</p>
                                                        <small>
                                                            Sólo se permiten matrículas nuevas sin modificar lo ya programado y planificado, no se pueden modificar
                                                            matrículas ya realizadas.
                                                        </small>
                                                    </div>
                                                </div>
                                            </li>
                                        @endif
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-4">
                            <div class="row">
                                @include('app.alumno.matricula._widget_stat_matricula_index', [
                                    'label' => 'Condición académica',
                                    'value' => $resumen_academico->condicion_academica,
                                    'color' => $resumen_academico->color,
                                    'icon' => 'pli-text-highlight-color fs-1',
                                ])
                                @include('app.alumno.matricula._widget_stat_matricula_index', [
                                    'label' => 'Créditos máximos posibles',
                                    'value' => $resumen_academico->creditos_posibles,
                                    'color' => 'pink',
                                    'icon' => 'pli-upward fs-1',
                                ])
                                @include('app.alumno.matricula._widget_stat_matricula_index', [
                                    'label' => 'Ciclo máximo posible',
                                    'value' => $ciclo_maximo ? $ciclo_maximo->nombre : '?',
                                    'color' => 'info',
                                    'icon' => 'pli-numbering-list fs-1',
                                ])
                                @include('app.alumno.matricula._widget_stat_matricula_index', [
                                    'label' => 'Ciclo actual',
                                    'value' => $resumen_academico->ciclo_actual_romano,
                                    'color' => 'primary',
                                    'icon' => 'pli-calendar-3 fs-1',
                                ])
                                @include('app.alumno.matricula._widget_stat_matricula_index', [
                                    'label' => 'Créditos aprobados',
                                    'value' => $resumen_academico->aprobados_total,
                                    'color' => 'danger',
                                    'icon' => 'pli-check fs-1',
                                ])
                            </div>
                        </div>
                        @if (user()->administrador() && false)
                            <div class="col-12">
                                <div class="alert alert-danger">
                                    Para el caso de los administradores del SGA. Revise los requisitos previos y condiciones de matrícula para determinar si el
                                    alumno puede o no matricularse.
                                    <br>
                                    <span class="fw-bold">En caso de que un alumno no cumpla con alguno de los requisitos su matrícula no debe proceder.</span>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Más información</h5>
                    <div class="row g-3">
                        <div class="col-12">
                            <h3 class="fw-lighter mb-0">En el último semestre estudiado: <span class="fw-bold">{{ $resumen_academico->semestre_anterior }}</span>
                            </h3>
                        </div>
                        <div class="col-6">
                            <div class="card border-1 border-light mb-3 mb-xl-3">
                                <div class="card-body py-3 d-flex align-items-stretch">
                                    <div class="d-flex align-items-center justify-content-center flex-shrink-0 rounded-start text-warning">
                                        <i class="pli-chimney fs-1"></i>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h5 class="h3 mb-0">{{ $resumen_academico->aprobados_anterior }} de {{ $resumen_academico->creditos_anterior }}</h5>
                                        <p class="mb-0">Créditos aprobados</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="card border-1 border-light mb-3 mb-xl-3">
                                <div class="card-body py-3 d-flex align-items-stretch">
                                    <div class="d-flex align-items-center justify-content-center flex-shrink-0 rounded-start text-blue">
                                        <i class="pli-calculator-2 fs-1"></i>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h5 class="h3 mb-0">{{ $resumen_academico->ponderado_anterior }}</h5>
                                        <p class="mb-0">Promedio ponderado</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 mt-0 fst-italic fs-6 fw-light px-3">
                            Para ser <span class="fw-bold">regular</span> debe aprobar al menos 12 créditos o todos los cursos en los que se matriculó.
                        </div>
                        <div class="col-6 mt-0 fst-italic fs-6 fw-light px-3">
                            Para ser <span class="fw-bold">regular excepcional</span> debe tener un promedio ponderado de al menos 13.
                        </div>
                    </div>
                    <div class="row g-3 mt-3">
                        <div class="col-12">
                            <h3 class="fw-lighter mb-0">Análisis de ciclos consecutivos</h3>
                        </div>
                        <div class="col-12 table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th class="text-center">Ciclo</th>
                                        <th class="text-center">Ofertado</th>
                                        <th class="text-center">Debe cursos</th>
                                        <th class="text-center">Adelanto</th>
                                        <th class="text-center">Consecutivo</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($ciclos_consecutivos as $ciclo)
                                        <tr class="{{ $ciclo->es_contable && $ciclo->orden_contable <= $ciclo_maximo->orden_contable ? 'table-light' : '' }}">
                                            @if ($ciclo->es_obligatorio)
                                                <td class="text-center">{{ $ciclo->nombre }}</td>
                                                <td class="text-center">
                                                    @if ($ciclo->esta_ofertado)
                                                        <i
                                                           class="{{ $ciclo->es_contable && $ciclo->orden_contable <= 3 ? 'psi-yes text-primary' : 'pli-yes text-primary' }}"></i>
                                                    @else
                                                        <i class="pli-close"></i>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    @if (!$ciclo->esta_aprobado)
                                                        <i
                                                           class="{{ $ciclo->es_contable && $ciclo->orden_contable <= 3 ? 'psi-yes text-primary' : 'pli-yes text-primary' }}"></i>
                                                    @else
                                                        <i class="pli-close"></i>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    @if (!$ciclo->es_adelanto)
                                                        <i
                                                           class="{{ !$ciclo->es_adelanto && $ciclo->orden_contable <= 3 ? 'psi-yes text-primary' : 'pli-yes text-primary' }}"></i>
                                                    @else
                                                        <i class="pli-close"></i>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    @if ($ciclo->es_contable && $ciclo->orden_contable <= 3 && !$ciclo->es_ciclo_maximo)
                                                        {{ $ciclo->orden_contable }}
                                                    @endif
                                                    @if ($ciclo->es_ciclo_maximo)
                                                        <h5 class="mb-0">
                                                            <span class="badge bg-primary">{{ $ciclo->orden_contable }}</span>
                                                        </h5>
                                                    @endif
                                                </td>
                                            @else
                                                <td class="text-center">{{ $ciclo->nombre }}</td>
                                                <td class="text-center" colspan="4">
                                                    <div class="badge bg-dark d-block">Ciclo electivo</div>
                                                </td>
                                            @endif
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if (user()->administrador())
        <div class="row g-3 mt-1">
            <div class="col-12 col-md-4">
                <div class="card border-secondary">
                    <div class="card-header bg-light py-2">
                        <span class="fw-semibold">Resumen académico</span>
                        <span class="badge bg-secondary ms-2">Solo administrador</span>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-sm table-striped mb-0 align-middle">
                                <tbody>
                                    <tr>
                                        <th class="text-muted w-60 ps-3" scope="row">Código alumno</th>
                                        <td class="font-monospace">{{ $resumen_academico->alumno_id }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted ps-3" scope="row">Ponderado</th>
                                        <td>{{ $resumen_academico->ponderado }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted ps-3" scope="row">Ponderado anterior</th>
                                        <td>{{ $resumen_academico->ponderado_anterior }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted ps-3" scope="row">Créditos (semestre anterior)</th>
                                        <td>{{ $resumen_academico->creditos_anterior }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted ps-3" scope="row">Aprobados (semestre anterior)</th>
                                        <td>{{ $resumen_academico->aprobados_anterior }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted ps-3" scope="row">Aprobados total</th>
                                        <td>{{ $resumen_academico->aprobados_total }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted ps-3" scope="row">Electivos (aprobados)</th>
                                        <td>{{ $resumen_academico->electivos }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted ps-3" scope="row">Obligatorios (aprobados)</th>
                                        <td>{{ $resumen_academico->obligatorios }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted ps-3" scope="row">Créditos requeridos (plan)</th>
                                        <td>{{ $resumen_academico->requeridos }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted ps-3" scope="row">Obligatorios requeridos</th>
                                        <td>{{ $resumen_academico->obligatorios_requeridos }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted ps-3" scope="row">Electivos requeridos</th>
                                        <td>{{ $resumen_academico->electivos_requeridos }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted ps-3" scope="row">Créditos restantes</th>
                                        <td>{{ $resumen_academico->restantes }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted ps-3" scope="row">ID ciclo actual</th>
                                        <td>{{ $resumen_academico->ciclo_actual_id }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted ps-3" scope="row">Créditos del ciclo</th>
                                        <td>{{ $resumen_academico->creditos_ciclo }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted ps-3" scope="row">Créditos extra</th>
                                        <td>{{ $resumen_academico->creditos_extra }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted ps-3" scope="row">Ciclo actual (romano)</th>
                                        <td>{{ $resumen_academico->ciclo_actual_romano }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted ps-3" scope="row">Ponderado general</th>
                                        <td>{{ $resumen_academico->ponderado_general }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted ps-3" scope="row">Semestre anterior</th>
                                        <td>{{ $resumen_academico->semestre_anterior }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted ps-3" scope="row">Color</th>
                                        <td><span class="badge bg-light text-{{ $resumen_academico->color }} border">{{ $resumen_academico->color }}</span></td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted ps-3" scope="row">Condición académica</th>
                                        <td>{{ $resumen_academico->condicion_academica }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted ps-3 pe-3" scope="row">Créditos máximos posibles</th>
                                        <td>{{ $resumen_academico->creditos_posibles }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-8">
                <div class="card border-secondary h-100">
                    <div class="card-header bg-light py-2">
                        <span class="fw-semibold">Ciclos consecutivos</span>
                        <span class="badge bg-secondary ms-2">Solo administrador</span>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-sm table-striped mb-0 align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th class="text-muted text-nowrap ps-3">Ciclo</th>
                                        <th class="text-muted text-nowrap">ID ciclo</th>
                                        <th class="text-muted text-nowrap">Obl. nec.</th>
                                        <th class="text-muted text-nowrap">Elect. nec.</th>
                                        <th class="text-muted text-nowrap">Obligatorios</th>
                                        <th class="text-muted text-nowrap">Electivos</th>
                                        <th class="text-muted text-nowrap">Desde</th>
                                        <th class="text-muted text-nowrap">Hasta</th>
                                        <th class="text-muted text-nowrap">Obl. cumpl.</th>
                                        <th class="text-muted text-nowrap">Elect. cumpl.</th>
                                        <th class="text-muted text-nowrap">Aprobado</th>
                                        <th class="text-muted text-nowrap">Ofertado</th>
                                        <th class="text-muted text-nowrap">Debe llevar</th>
                                        <th class="text-muted text-nowrap">Contable</th>
                                        <th class="text-muted text-nowrap">Ciclo máx.</th>
                                        <th class="text-muted text-nowrap">Obligatorio</th>
                                        <th class="text-muted text-nowrap">Adelanto</th>
                                        <th class="text-muted text-nowrap pe-3">Máximo</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($ciclos_consecutivos as $ciclo)
                                        <tr>
                                            <td class="ps-3 font-monospace">{{ $ciclo->nombre }}</td>
                                            <td>{{ $ciclo->ciclo_id }}</td>
                                            <td>{{ $ciclo->obligatorios_necesarios }}</td>
                                            <td>{{ $ciclo->electivos_necesarios }}</td>
                                            <td>{{ $ciclo->obligatorios }}</td>
                                            <td>{{ $ciclo->electivos }}</td>
                                            <td>{{ $ciclo->desde }}</td>
                                            <td>{{ $ciclo->hasta }}</td>
                                            <td class="text-center">
                                                @if ($ciclo->obligatorios_cumplidos)
                                                    <i class="psi-yes text-success" title="Sí"></i>
                                                @else
                                                    <i class="psi-close text-danger" title="No"></i>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if ($ciclo->electivos_cumplidos)
                                                    <i class="psi-yes text-success" title="Sí"></i>
                                                @else
                                                    <i class="psi-close text-danger" title="No"></i>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if ($ciclo->esta_aprobado)
                                                    <i class="psi-yes text-success" title="Sí"></i>
                                                @else
                                                    <i class="psi-close text-danger" title="No"></i>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if ($ciclo->esta_ofertado)
                                                    <i class="psi-yes text-success" title="Sí"></i>
                                                @else
                                                    <i class="psi-close text-danger" title="No"></i>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if ($ciclo->debe_llevar)
                                                    <i class="psi-yes text-success" title="Sí"></i>
                                                @else
                                                    <i class="psi-close text-danger" title="No"></i>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if ($ciclo->es_contable)
                                                    <i class="psi-yes text-success" title="Sí"></i>
                                                @else
                                                    <i class="psi-close text-danger" title="No"></i>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if ($ciclo->es_ciclo_maximo)
                                                    <i class="psi-yes text-success" title="Sí"></i>
                                                @else
                                                    <i class="psi-close text-danger" title="No"></i>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if ($ciclo->es_obligatorio)
                                                    <i class="psi-yes text-success" title="Sí"></i>
                                                @else
                                                    <i class="psi-close text-danger" title="No"></i>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if ($ciclo->es_adelanto)
                                                    <i class="psi-yes text-success" title="Sí"></i>
                                                @else
                                                    <i class="psi-close text-danger" title="No"></i>
                                                @endif
                                            </td>
                                            <td class="pe-3">{{ $ciclo->maximo }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

@endsection
{{-- Custom Imports --}}
@section('css')

@endsection
@section('js')
    <script>
        //document.getElementById("root").classList.add('class', 'sb--pinned');
    </script>
@endsection

@section('sidebar')
    <aside class="sidebar">
        <div class="sidebar__inner scrollable-content">
            <div class="sidebar__wrap">

                <h5 class="px-3">Documentos</h5>
                <div class="list-group list-group-borderless">
                    <a href="{{ route('alumno.rci.show', [$alumno]) }}" class="list-group-item list-group-item-action d-flex align-items-start mb-3">
                        <div class="flex-shrink-0">
                            <div class="img-sm bg-teal ratio ratio-1x1 text-white rounded-circle m-1 p-4">
                                <div class="d-flex align-items-center justify-content-center psi-diploma-2 fs-2"></div>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <div class="h6 d-block mb-2 text-decoration-none">RCI</div>
                            <div class="badge bg-light text-dark">Record Curricular Integral</div>
                        </div>
                    </a>
                    <a href="{{ route('alumno.matricula.show', [$alumno, $semestre]) }}"
                       class="list-group-item list-group-item-action d-flex align-items-start mb-3">
                        <div class="flex-shrink-0">
                            <div class="img-sm bg-primary ratio ratio-1x1 text-white rounded-circle m-1 p-4">
                                <div class="d-flex align-items-center justify-content-center psi-id-card fs-2"></div>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <div class="h6 d-block mb-2 text-decoration-none">Ficha de matrícula</div>
                            <div class="badge bg-light text-dark">Cursos matriculados</div>
                        </div>
                    </a>

                    <a href="{{ route('alumno.horario.show', [$alumno, $semestre]) }}"
                       class="list-group-item list-group-item-action d-flex align-items-start mb-3">
                        <div class="flex-shrink-0">
                            <div class="img-sm bg-purple ratio ratio-1x1 text-white rounded-circle m-1 p-4">
                                <div class="d-flex align-items-center justify-content-center psi-calendar-3 fs-2"></div>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <div class="h6 d-block mb-2 text-decoration-none">Horario personalizado</div>
                            <div class="badge bg-light text-dark">Ver cruces de horarios</div>
                        </div>
                    </a>

                    <a href="{{ route('alumno.consolidado_notas.show', [$alumno, $semestre]) }}"
                       class="list-group-item list-group-item-action d-flex align-items-start mb-3">
                        <div class="flex-shrink-0">
                            <div class="img-sm bg-danger ratio ratio-1x1 text-white rounded-circle m-1 p-4">
                                <div class="d-flex align-items-center justify-content-center psi-open-book fs-2"></div>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <div class="h6 d-block mb-2 text-decoration-none">Consolidado histórico</div>
                            <div class="badge bg-light text-dark">Historial de matrículas</div>
                        </div>
                    </a>


                    <a href="{{ route('alumno.reporteInasistencias', [$alumno, $semestre]) }}"
                       class="list-group-item list-group-item-action d-flex align-items-start mb-3">
                        <div class="flex-shrink-0">
                            <div class="img-sm bg-warning ratio ratio-1x1 text-white rounded-circle m-1 p-4">
                                <div class="d-flex align-items-center justify-content-center psi-notepad fs-2"></div>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <div class="h6 d-block mb-2 text-decoration-none">Asistencia</div>
                            <div class="badge bg-light text-dark">Sesiones y semanas</div>
                        </div>
                    </a>


                </div>

                <h5 class="d-flex mt-5 px-3">Enlaces rápidos</h5>
                <div class="list-group list-group-borderless">
                    <a href="/tutoria" class="list-group-item list-group-item-action text-reset">
                        <span class="d-inline-block bg-success rounded-circle p-1 me-2"></span>
                        Tutoría
                    </a>
                    <a href="/tesoreria" class="list-group-item list-group-item-action text-reset">
                        <span class="d-inline-block bg-info rounded-circle p-1 me-2"></span>
                        Tesorería
                    </a>
                    <a href="/sva" class="list-group-item list-group-item-action text-reset">
                        <span class="d-inline-block bg-warning rounded-circle p-1 me-2"></span>
                        Campus (SVA)
                    </a>
                </div>

            </div>
        </div>
    </aside>
@endsection
{{-- 
    
    
<li class="list-group-item list-group-item-action {{ $semestre !== config('settings.semestre') ? '' : '' }}">
    <div class="d-flex w-100 justify-content-between align-items-center">
        <h5 class="mb-1">Semestre actual</h5>
        <div class="text-{{ $semestre !== config('settings.semestre') ? 'danger fw-bold' : 'success' }}">
            {{ $semestre !== config('settings.semestre') ? 'No activo' : 'Actual' }}
        </div>
    </div>
    @if ($semestre !== config('settings.semestre'))
        <p class="mb-1">El semestre no está actualmente activo.</p>
    @else
        <p class="mb-1">El semestre seleccionado es el actualmente activo.</p>
    @endif
    @if ($semestre !== config('settings.semestre'))
        <small>
            No puede modificar o eliminar matrículas de otro semestre diferente al actual.
        </small>
    @endif
</li>    
    
<li class="list-group-item list-group-item-action {{ $semestre !== config('settings.semestre') ? '' : '' }}">
    <div class="d-flex w-100 justify-content-between align-items-center">
        <h5 class="mb-1">Periodo de matrícula</h5>
        <div class="text-{{ !config('settings.matricula') ? 'danger fw-bold' : 'success' }}">
            {{ !config('settings.matricula') ? 'No cumple' : 'Cumple' }}
        </div>
    </div>

    <p class="mb-1">
        El periodo de matrícula {{ !config('settings.matricula') ? 'NO' : '' }} se encuentra dentro de las fechas
        establecidas.
    </p>
    @if (!config('settings.matricula'))
        <small>
            Revise el <a href="/res/cronogramas/{{ $semestre }}.pdf" target="_blank">calendario académico</a> y
            asegúrese que las fechas estan dentro del rango correspondiente.
        </small>
    @endif
</li>
<li class="list-group-item list-group-item-action {{ !$proceso ? '' : '' }}">
                                            <div class="d-flex w-100 justify-content-between align-items-center">
                                                <h5 class="mb-1">Proceso por escuela</h5>
                                                <div class="text-{{ !$proceso ? 'danger fw-bold' : 'success' }}">
                                                    {{ !$proceso ? 'No cumple' : 'Cumple' }}
                                                </div>
                                            </div>
                                            <p class="mb-1">El proceso de matrícula {{ !$proceso ? 'NO' : '' }} está activo para su escuela.</p>
                                            @if (!$proceso)
                                                <small>
                                                    Se ha suspendido el proceso de matrícula para su escuela, esto puede suceder por que el
                                                    <a href="/res/cronogramas/{{ $semestre }}.pdf" target="_blank">calendario académico</a> da una fecha
                                                    específica para la matrícula de su escuela.
                                                </small>
                                            @endif
                                        </li>
                                        @if (!!$estado_alumno)
                                            <li class="list-group-item list-group-item-action">
                                                <div class="d-flex w-100 justify-content-between align-items-center">
                                                    <h5 class="mb-1">Estado del alumno</h5>
                                                    <div class="text-{{ !$estado_alumno->puede_matricularse ? 'danger fw-bold' : 'success' }}">
                                                        {{ !$estado_alumno->puede_matricularse ? 'No cumple' : 'Cumple' }}
                                                    </div>
                                                </div>
                                                @if (!$estado_alumno->puede_matricularse)
                                                    <p class="mb-1">Su estado es el siguiente: {{ $estado_alumno->detalle_estado->descripcion }}.</p>
                                                @else
                                                    <p class="mb-1">Cumple con el estado requerido para iniciar la matrícula.</p>
                                                @endif
                                                @if (!$estado_alumno->puede_matricularse)
                                                    <small>
                                                        Si cree que es un error, póngase en contacto con su dirección de escuela o la Oficina General de Estudios.
                                                    </small>
                                                @endif
                                            </li>
                                        @else
                                            <li class="list-group-item list-group-item-action ">
                                                <div class="d-flex w-100 justify-content-between align-items-center">
                                                    <h5 class="mb-1">Estado del alumno</h5>
                                                    <div class="text-danger fw-bold"> No cumple </div>
                                                </div>
                                                <p class="mb-1">No se podido definir su estado durante este semestre</p>
                                                <small>
                                                    Póngase en contacto con la Oficina General de Estudios para que pueda ser procesado.
                                                </small>
                                            </li>
                                        @endif
                                        <li class="list-group-item list-group-item-action {{ !$horario ? '' : '' }}">
                                            <div class="d-flex w-100 justify-content-between align-items-center">
                                                <h5 class="mb-1">Horarios de clase</h5>
                                                <div class="text-{{ !$horario ? 'danger fw-bold' : 'success' }}">
                                                    {{ !$horario ? 'No validados' : 'Validados' }}
                                                </div>
                                            </div>
                                            @if (!$horario)
                                                <p class="mb-1">Su dirección de escuela no ha concluido con la programación de horarios.</p>
                                            @else
                                                <p class="mb-1">Los horarios de su escuela están listos.</p>
                                            @endif
                                            @if (!$horario)
                                                <small>
                                                    Póngase en contacto con su dirección de escuela para que concluya con el proceso de ingreso y validación de los
                                                    horarios.
                                                </small>
                                            @endif
                                        </li>

--}}
