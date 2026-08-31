@extends('layouts.nifty3.app')
@section('pagetitle', 'Resumen académico - ' . $alumno->codigo)
{{-- Titulo --}}
@section('title')
    <div class="d-md-flex align-items-start">
        <figure class="m-0">
            <div class="d-inline-flex align-items-center position-relative pt-xl-5 mb-3">
                <div class="flex-shrink-0">
                    <img class="img-xl rounded-circle" src="/res/fotos/{{ $alumno->alumno }}.jpg" alt="Profile Picture" loading="lazy"
                         onerror="{{ 'this.src="' . asset('images/av' . (!$alumno->Varon ? '8' : '1') . '.png' . '"') }}">
                </div>
                <div class="flex-grow-1 ms-4">
                    <h3>{{ $alumno->NombreCompleto }}</h3>
                    <p class="text-muted m-0">{{ $alumno->codigo }}</p>
                </div>
            </div>

            <blockquote class="blockquote">
                <p>{{ $alumno->escuela->nombre }}</p>
            </blockquote>
            <figcaption class="blockquote-footer mb-xl-0">
                Facultad de {{ ucwords(strtolower($alumno->escuela->facultad->nombre)) }}
            </figcaption>
        </figure>
        <div class="d-inline-flex justify-content-end pt-xl-5 gap-2 ms-auto">
            <a href="{{ route('alumno.show', $alumno) }}" class="btn btn-light text-nowrap">Ver perfil</a>
            <a href="{{ route('alumno.recomendacion_cursos', $alumno) }}" class="btn btn-outline-primary text-nowrap">Recomendación de cursos</a>
            <a href="{{ route('alumno.matricula.index', $alumno) }}" class="btn btn-primary text-nowrap">Ir a matrícula</a>
        </div>
    </div>
@endsection
{{-- Contenido --}}
@section('content')

    <div class="d-md-flex gap-4">
        <!-- Sidebar -->
        <div class="w-md-250px flex-shrink-0 mb-3">

            <h5>Datos personales</h5>
            <ul class="list-unstyled mb-3">
                <li class="mb-2"><i class="psi-map-marker-2 fs-5 me-3"></i> {{ $alumno->Direccion == '' ? 'Desconocida' : $alumno->Direccion }} </li>
                <li class="mb-2"><i class="psi-envelope-2 fs-5 me-3"></i> {{ $alumno->Email == '' ? 'Desconocida' : $alumno->Email }} </li>
                <li class="mb-2"><i class="psi-mail-with-at-sign fs-5 me-3"></i>
                    {{ $alumno->correo_institucional == '' ? 'Desconocida' : $alumno->correo_institucional }} </li>
                <li class="mb-2"><i class="psi-telephone-2 fs-5 me-3"></i> {{ $alumno->Telefono == '' ? 'Desconocida' : $alumno->Telefono }} </li>
                <li class="mb-2"><i class="psi-telephone fs-5 me-3"></i> {{ $alumno->Celular == '' ? 'Desconocida' : $alumno->Celular }} </li>
                <li class="mb-2"><i class="psi-id-card fs-5 me-3"></i> {{ $alumno->Dni == '' ? 'Desconocida' : $alumno->Dni }} </li>
            </ul>


            <h5 class="mt-5">Estado</h5>
            <div class="d-flex flex-wrap gap-2">
                <a href="#"
                   class="btn btn-xs {{ $alumno->Activo ? 'btn-secondary' : 'btn-outline-light' }} text-nowrap">{{ $alumno->Activo ? 'Activo' : 'Inactivo' }}</a>
                <a href="#"
                   class="btn btn-xs btn-{{ $resumen_academico->color }} text-nowrap">{{ $resumen_academico->condicion_academica }}</a>
                <a href="#" class="btn btn-xs btn-primary text-nowrap">Currícula {{ $alumno->Curricula }}</a>
            </div>
        </div>
        <!-- END : Sidebar -->

        <div class="vr d-none"></div>

        <!-- Content -->
        <div class="flex-fill">
            <div class="row g-3">
                <div class="col-12">
                    <h4 class="mb-0">Resumen académico</h4>
                    <p class="text-muted mb-0">Condición y créditos para el semestre {{ $semestre }}</p>
                </div>

                <div class="col-12 col-md-6 col-xl-4">
                    <div class="row">
                        @include('app.alumno.matricula._widget_stat_matricula_index', [
                            'label' => 'Condición académica',
                            'value' => $resumen_academico->condicion_academica,
                            'color' => $resumen_academico->color,
                            'icon' => 'pli-text-highlight-color fs-1',
                        ])
                    </div>
                </div>
                <div class="col-12 col-md-6 col-xl-4">
                    <div class="row">
                        @include('app.alumno.matricula._widget_stat_matricula_index', [
                            'label' => 'Créditos máximos posibles',
                            'value' => $resumen_academico->creditos_posibles,
                            'color' => 'pink',
                            'icon' => 'pli-upward fs-1',
                        ])
                    </div>
                </div>
                <div class="col-12 col-md-6 col-xl-4">
                    <div class="row">
                        @include('app.alumno.matricula._widget_stat_matricula_index', [
                            'label' => 'Ciclo máximo posible',
                            'value' => $ciclo_maximo ? $ciclo_maximo->nombre : '?',
                            'color' => 'info',
                            'icon' => 'pli-numbering-list fs-1',
                        ])
                    </div>
                </div>
                <div class="col-12 col-md-6 col-xl-4">
                    <div class="row">
                        @include('app.alumno.matricula._widget_stat_matricula_index', [
                            'label' => 'Ciclo actual',
                            'value' => $resumen_academico->ciclo_actual_romano,
                            'color' => 'primary',
                            'icon' => 'pli-calendar-3 fs-1',
                        ])
                    </div>
                </div>
                <div class="col-12 col-md-6 col-xl-4">
                    <div class="row">
                        @include('app.alumno.matricula._widget_stat_matricula_index', [
                            'label' => 'Créditos aprobados',
                            'value' => $resumen_academico->aprobados_total,
                            'color' => 'danger',
                            'icon' => 'pli-check fs-1',
                        ])
                    </div>
                </div>
            </div>

            <div class="row g-3 mt-2">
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
        </div>
        <!-- END : Content -->
    </div>
@endsection

@section('js')
    <script>
        document.getElementById("content_header").classList.add('class', 'rounded-0');
        document.getElementById("content_header").classList.remove('class', 'overlapping');
        document.getElementById("root").classList.add('class', 'sb--pinned');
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
                </div>

                <h5 class="d-flex mt-5 px-3">Enlaces rápidos</h5>
                <div class="list-group list-group-borderless">
                    <a href="{{ route('alumno.show', $alumno) }}" class="list-group-item list-group-item-action text-reset">
                        <span class="d-inline-block bg-primary rounded-circle p-1 me-2"></span>
                        Perfil
                    </a>
                    <a href="{{ route('alumno.matricula.index', $alumno) }}" class="list-group-item list-group-item-action text-reset">
                        <span class="d-inline-block bg-success rounded-circle p-1 me-2"></span>
                        Matrícula
                    </a>
                    <a href="{{ route('alumno.reportes', $alumno) }}" class="list-group-item list-group-item-action text-reset">
                        <span class="d-inline-block bg-info rounded-circle p-1 me-2"></span>
                        Reportes
                    </a>
                </div>

            </div>
        </div>
    </aside>
@endsection
