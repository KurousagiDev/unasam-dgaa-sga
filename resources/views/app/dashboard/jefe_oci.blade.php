@extends('layouts.nifty3.app')
@section('pagetitle', 'Legajos docentes')
{{-- Titulo --}}
@section('title')
    <div class="text-center">
        <h1 class="page-title mb-3 mt-4">Sistema de Gestión Académica</h1>
        <p>Universidad Nacional Santiago Antúnez de Mayolo</p>
    </div>
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-6">
            <div class="card">
                <div class="card-body text-center">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0 p-3">
                            <div class="h3 display-3">{{ $datos->alumnos_matriculados + $datos->docentes + 101 }}</div>
                            <span class="h6">Usuarios del SGA</span>
                        </div>
                        <div class="flex-grow-1 text-center ms-3">
                            <p class="text-muted">Indicadores de gestión generales de la Universidad. <br> En el
                                semestre {{ config('settings.semestre') }}</p>
                            <button class="btn btn-sm btn-danger">Ver indicadores</button>

                            <div class="mt-4 pt-3 d-flex justify-content-around border-top">
                                <div class="text-center">
                                    <h4 class="mb-1">{{ $datos->escuelas_con_cursos }}</h4>
                                    <small class="text-muted">Escuelas</small>
                                </div>
                                <div class="text-center">
                                    <h4 class="mb-1">11</h4>
                                    <small class="text-muted">Facultades</small>
                                </div>
                                <div class="text-center">
                                    <h4 class="mb-1">{{ $datos->cursos_aperturados }}</h4>
                                    <small class="text-muted">Cursos ofertados</small>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-3">
            <div class="card bg-success text-white overflow-hidden mb-3">
                <div class="p-3 pb-2">
                    <h5 class="mb-3"><i class="psi-students text-reset text-opacity-75 fs-3 me-2"></i> Matriculas
                    </h5>
                    <div class="list-group list-group-borderless">
                        <a class="list-group-item text-reset d-flex justify-content-between align-items-start"
                            href="{{ route('escuela.alumnos.index', [user()->escuelas()->first()->id]) }}">
                            <div>
                                <i class="pli-students icon-lg icon-fw"></i>
                                Alumnos
                            </div>
                            <span class="pull-right fw-bold">{{ $datos->alumnos_matriculados }}</span>
                        </a>
                        <a class="list-group-item text-reset d-flex justify-content-between align-items-start"
                            href="">
                            <div>
                                <i class="pli-books icon-lg icon-fw"></i>
                                Cursos
                            </div>
                            <span class="pull-right fw-bold">{{ $datos->cursos_aperturados }}</span>
                        </a>
                        <a class="list-group-item text-reset d-flex justify-content-between align-items-start"
                            href="{{ route('escuela.index') }}">
                            <div>
                                <i class="pli-building icon-lg icon-fw"></i>
                                Escuelas
                            </div>
                            <span class="pull-right fw-bold">{{ $datos->escuelas_con_cursos }}</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-3">
            <div class="card bg-info text-white overflow-hidden mb-3">
                <div class="p-3 pb-2">
                    <h5 class="mb-3"><i class="psi-professor text-reset text-opacity-75 fs-3 me-2"></i> Docentes
                    </h5>
                    <div class="list-group list-group-borderless">
                        <a class="list-group-item text-reset d-flex justify-content-between align-items-start"
                            href="{{ route('escuela.alumnos.index', [user()->escuelas()->first()->id]) }}">
                            <div>
                                <i class="pli-students icon-lg icon-fw"></i>
                                Total
                            </div>
                            <span class="pull-right fw-bold">{{ $datos->docentes }}</span>
                        </a>
                        <a class="list-group-item text-reset d-flex justify-content-between align-items-start"
                            href="">
                            <div>
                                <i class="pli-books icon-lg icon-fw"></i>
                                Nombrados
                            </div>
                            <span class="pull-right fw-bold">{{ $datos->docentes_nombrados }}</span>
                        </a>
                        <a class="list-group-item text-reset d-flex justify-content-between align-items-start"
                            href="{{ route('escuela.index') }}">
                            <div>
                                <i class="pli-building icon-lg icon-fw"></i>
                                Contratados
                            </div>
                            <span class="pull-right fw-bold">{{ $datos->docentes_contratados }}</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row mt-3">
        <div class="col-sm-5 col-12">
            <div class="card">
                <div class="card-body">
                    <h3 class="card-title">Procesos y reportes</h3>
                </div>
                <div class="list-group bg-trans">
                    {{-- Caraa --}}
                    @include('app.dashboard._menu_item', [
                        'icon' => 'psi-bar-chart',
                        'title' => 'Distribución de carga académica',
                        'description' => 'Programar la carga académica a los docentes en este semestre.',
                        'url' => route('departamento.carga.create', user()->departamentos->first()->id),
                        'color' => 'purple',
                    ])
                    {{-- Cumplimiento --}}
                    @include('app.dashboard._menu_item', [
                        'icon' => 'psi-check', // Assuming 'psi-check-mark' is a suitable replacement for 'ti-check-box'
                        'title' => 'Cumplimiento de ingreso de recursos al SGA',
                        'description' => 'Resumen general de docentes que ingresaron datos al SGA',
                        'url' => route('departamento.cumplimiento.index', user()->departamentos->first()->id),
                        'color' => 'success', // Assuming the 'bg-success' class corresponds to a green color
                    ])
                    {{-- Revision --}}
                    @include('app.dashboard._menu_item', [
                        'icon' => 'psi-spell-check', // Assuming 'psi-document' is a suitable replacement for 'ti-pencil-alt'
                        'title' => 'Ver sílabos',
                        'description' => 'Ver y descargar sílabos docentes',
                        'url' => route('departamento.silabos.index', user()->departamentos->first()->id),
                        'color' => 'primary', // Assuming the 'bg-primary' class corresponds to a blue color
                    ])
                    {{-- Carga y horarios --}}
                    @include('app.dashboard._menu_item', [
                        'icon' => 'psi-calendar', // Assuming 'psi-calendar' is a suitable replacement for 'fa fa-table'
                        'title' => 'Consultar carga y horarios',
                        'description' => 'Carga académica del semestre actual.',
                        'url' => route('departamento.carga.index', user()->departamentos()->first()->id),
                        'color' => 'warning', // Assuming the 'bg-warning' class corresponds to a yellow color
                    ])
                    {{-- Registro de asistencia --}}
                    @include('app.dashboard._menu_item', [
                        'icon' => 'psi-fax', // Asumiendo que 'psi-fax' es un reemplazo adecuado para 'pli pli-fax'
                        'title' => 'Consultar el uso del registro de asistencia',
                        'description' => 'Uso del registro de asistencia por docente',
                        'url' => route('departamento.asistencia.show', [
                            user()->departamentos->first()->id,
                            $semestre,
                        ]),
                        'color' => 'danger', // Asumiendo que 'bg-danger' se corresponde con un color rojo
                    ])
                    {{-- Uso de asistencia --}}
                    @include('app.dashboard._menu_item', [
                        'icon' => 'psi-folder', // Asumiendo que 'psi-folder' es un reemplazo adecuado para 'pli pli-folder-block'
                        'title' => 'Consultar el uso del registro de asistencia por Departamento Académico',
                        'description' => 'Uso del registro de asistencia por Departamento Académico',
                        'url' => route('departamento.asistencia.index', [$semestre]),
                        'color' => 'info', // Asumiendo que 'bg-success' se corresponde con un color verde
                    ])
                </div>
            </div>
        </div>
        <div class="col-sm-5 col-12">
            <div class="card">
                <div class="card-body">
                    <h3 class="card-title">Reportes</h3>
                </div>
                <div class="list-group bg-trans">
                    
                    {{-- Uso de SVA --}}
                    @include('app.dashboard._menu_item', [
                        'icon' => 'psi-printer', // Asumiendo que 'psi-printer' es un reemplazo adecuado para 'pli pli-printer'
                        'title' => 'Consultar el uso del SVA',
                        'description' => 'Uso del Sistema Virtual de Aprendizaje',
                        'url' => route('departamento.sva.show', [user()->departamentos->first()->id, $semestre]),
                        'color' => 'success', // Asumiendo que 'bg-info' se corresponde con un color azul claro
                    ])
                    {{-- SVA por departamento --}}
                    @include('app.dashboard._menu_item', [
                        'icon' => 'psi-big-data', // Asumiendo que 'psi-big-data' es un reemplazo adecuado para 'pli pli-big-data'
                        'title' => 'Consultar el uso del SVA por Departamento Académico',
                        'description' => 'Uso del Sistema Virtual de Aprendizaje por Departamento Académico',
                        'url' => route('departamento.sva.index', [$semestre]),
                        'color' => 'dark', // Asumiendo que 'bg-dark' se corresponde con un color negro o muy oscuro
                    ])
                    {{-- Consultar el uso del SVA por materia --}}
                    @include('app.dashboard._menu_item', [
                        'icon' => 'psi-data-sharing', // Asumiendo que 'psi-data-sharing' es un reemplazo adecuado para 'pli pli-data-sharing'
                        'title' => 'Consultar el uso del SVA por materia',
                        'description' => 'Uso del Sistema Virtual de Aprendizaje por cada materia',
                        'url' => route('escuela.sva.show', [user()->escuelas->first()->id, $semestre]),
                        'color' => 'warning', // Asumiendo que 'bg-warning' se corresponde con un color amarillo
                    ])
                    {{-- Consultar el uso del SVA por materia --}}
                    @include('app.dashboard._menu_item', [
                        'icon' => 'psi-data-cloud', // Asumiendo que 'psi-data-cloud' es un reemplazo adecuado para 'pli pli-data-cloud'
                        'title' => 'Consultar el uso del SVA por Escuela Profesional',
                        'description' => 'Uso del Sistema Virtual de Aprendizaje por Escuela Profesional',
                        'url' => route('escuela.sva.index', [$semestre]),
                        'color' => 'info', // Asumiendo que 'bg-info' se corresponde con un color azul claro
                    ])
                    {{-- Consultar el uso del SVA por materia --}}
                    @include('app.dashboard._menu_item', [
                        'icon' => 'psi-spell-check', // Asumiendo que 'psi-spell-check' es un reemplazo adecuado para 'pli pli-spell-check'
                        'title' => 'Consultar cruces de horario por Escuela Profesional',
                        'description' => 'Reporte de estudiantes y matrículas con cruces de horarios por escuela',
                        'url' => route('escuela.horario.cruces.index', [$semestre, 'estudiantes']),
                        'color' => 'danger', // Asumiendo que 'bg-danger' se corresponde con un color rojo
                    ])

                </div>
            </div>
        </div>

    </div>
@endsection
