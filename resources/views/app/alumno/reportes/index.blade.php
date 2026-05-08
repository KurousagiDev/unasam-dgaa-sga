@extends('layouts.nifty3.app')
@section('pagetitle', 'Alumno - ' . $alumno->codigo)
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
    </div>
@endsection
{{-- Contenido --}}
@section('content')
    {{-- @include('app.alumno._show._pronabec') --}}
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

                <a href="#" class="btn btn-xs btn-primary text-nowrap">Currícula {{ $alumno->Curricula }}</a>
            </div>
        </div>
        <!-- END : Sidebar -->

        <div class="vr d-none"></div>

        <!-- Content -->
        <div class="flex-fill">
            <div class="row">
                @if (session('status'))
                    <div class="col-12">
                        <div class="alert alert-{{ session('alert') }} mt-3" role="alert">
                            {{ session('status') }}
                        </div>
                    </div>
                @endif
            </div>
            <div class="row gy-3">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Reportes</h5>
                            <div class="alert alert-light pb-0">
                                <p>Acá podrá encontrar todos sus reportes académicos y otros. Seleccione el semestre y escoja la opción
                                    correspondiente al reporte que desea obtener. </p>
                                <p>Para los reportes que involucran más de un semestre, el filtro significa el límite superior del semestre a contar en tal reporte.
                                    Ej.
                                    Consolidado de notas <span class="fw-bold">hasta</span> el semestre {{ $semestre->Semestre }}.</p>
                            </div>
                            <div class="row">
                                <div class="col-12 col-sm-6 col-md-6 col-xxl-4">
                                    <form id="form_semestre">
                                        <div class="form-floating mb-3">
                                            <select class="form-select" id="semestres" aria-label="Semestre" name="semestre"
                                                    onchange="document.getElementById('form_semestre').submit();">
                                                    <option value="{{$semestre->Semestre}}" selected>Semestre actual</option>
                                                @foreach ($alumno->semestres_estudiados as $s)
                                                    <option value="{{ $s->id }}">
                                                        {{ $s->nombre }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <label for="semestres">Semestre: </label>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <div class="row g-4">
                                <div class="col-12 col-xl-4">
                                    @if (user()->can('ver_reportes_academicos', $alumno))
                                        <h6 class="text-uppercase text-muted small mb-2">Semestre actual</h6>
                                        <div class="list-group list-group-borderless">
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
                                            @if (!empty($tieneCursosMultiplesSemestre))
                                                <a href="{{ route('alumno.catedra_compartida.show', ['alumno' => $alumno, 'semestre' => $semestre->Semestre]) }}"
                                                   class="list-group-item list-group-item-action d-flex align-items-start mb-3">
                                                    <div class="flex-shrink-0">
                                                        <div class="img-sm bg-info ratio ratio-1x1 text-white rounded-circle m-1 p-4">
                                                            <div class="d-flex align-items-center justify-content-center psi-calendar-3 fs-2"></div>
                                                        </div>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <div class="h6 d-block mb-2 text-decoration-none">Horario (cátedra compartida)</div>
                                                        <div class="badge bg-light text-dark">Horario de cursos de cátedra compartida</div>
                                                    </div>
                                                </a>
                                            @endif
                                            <a href="{{ route('alumno.avance_notas.show', [$alumno, $semestre]) }}"
                                               class="list-group-item list-group-item-action d-flex align-items-start mb-3">
                                                <div class="flex-shrink-0">
                                                    <div class="img-sm bg-pink ratio ratio-1x1 text-white rounded-circle m-1 p-4">
                                                        <div class="d-flex align-items-center justify-content-center psi-mouse fs-2"></div>
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <div class="h6 d-block mb-2 text-decoration-none">Avance de notas</div>
                                                    <div class="badge bg-light text-dark">Notas ingresadas a la preacta docente</div>
                                                </div>
                                            </a>
                                            <a href="{{ route('alumno.boleta_notas.show', [$alumno, $semestre]) }}"
                                               class="list-group-item list-group-item-action d-flex align-items-start mb-3">
                                                <div class="flex-shrink-0">
                                                    <div class="img-sm bg-success ratio ratio-1x1 text-white rounded-circle m-1 p-4">
                                                        <div class="d-flex align-items-center justify-content-center psi-testimonal fs-2"></div>
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <div class="h6 d-block mb-2 text-decoration-none">Boleta de notas</div>
                                                    <div class="badge bg-light text-dark">Notas validadas en el acta final</div>
                                                </div>
                                            </a>
                                        </div>
                                    @endif
                                </div>
                                <div class="col-12 col-xl-4">
                                    <div class="list-group list-group-borderless">

                                        @if (user()->can('ver_reportes_generales', $alumno))
                                            <h6 class="text-uppercase text-muted small mb-2">Generales e históricos</h6>
                                            <a href="{{ route('alumno.rci.show', [$alumno]) }}"
                                               class="list-group-item list-group-item-action d-flex align-items-start mb-3">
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
                                        @endif
                                        @if (user()->can('ver_reportes_academicos', $alumno))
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
                                            <a href="{{ route('alumno.consolidado_notas.show', [$alumno, $semestre, 'tipo' => 'aprobados']) }}"
                                               class="list-group-item list-group-item-action d-flex align-items-start mb-3">
                                                <div class="flex-shrink-0">
                                                    <div class="img-sm bg-indigo ratio ratio-1x1 text-white rounded-circle m-1 p-4">
                                                        <div class="d-flex align-items-center justify-content-center psi-photo-2 fs-2"></div>
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <div class="h6 d-block mb-2 text-decoration-none">Consolidado de aprobados</div>
                                                    <div class="badge bg-light text-dark">Historial de matrículas</div>
                                                </div>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-12 col-xl-4">

                                    @if (user()->can('ver_reportes_academicos', $alumno))
                                        <h6 class="text-uppercase text-muted small mb-2">Seguimiento académico</h6>
                                        <div class="list-group list-group-borderless">
                                            <a href="{{ route('alumno.reporteInasistencias', [$alumno, 'semestre' => $semestre]) }}"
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
                                            <a href="{{ route('alumno.cursos_faltantes.show', [$alumno, $semestre]) }}"
                                               class="list-group-item list-group-item-action d-flex align-items-start mb-3">
                                                <div class="flex-shrink-0">
                                                    <div class="img-sm bg-primary ratio ratio-1x1 text-white rounded-circle m-1 p-4">
                                                        <div class="d-flex align-items-center justify-content-center psi-letter-sent fs-2"></div>
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <div class="h6 d-block mb-2 text-decoration-none">Cursos faltantes</div>
                                                    <div class="badge bg-light text-dark">Habilitados y no habilitados</div>
                                                </div>
                                            </a>
                                            <a href="{{ route('alumno.veces_llevadas.show', [$alumno, $semestre]) }}"
                                               class="list-group-item list-group-item-action d-flex align-items-start mb-3">
                                                <div class="flex-shrink-0">
                                                    <div class="img-sm bg-purple ratio ratio-1x1 text-white rounded-circle m-1 p-4">
                                                        <div class="d-flex align-items-center justify-content-center psi-electricity fs-2"></div>
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <div class="h6 d-block mb-2 text-decoration-none">Veces desaprobadas</div>
                                                    <div class="badge bg-light text-dark">Veces que ha desaprobado un curso</div>
                                                </div>
                                            </a>
                                            <a href="{{ route('alumno.analisis_academico.show', [$alumno->getId(), config('settings.semestre')]) }}"
                                               class="list-group-item list-group-item-action d-flex align-items-start mb-3 disabled">
                                                <div class="flex-shrink-0">
                                                    <div class="img-sm bg-teal ratio ratio-1x1 text-white rounded-circle m-1 p-4">
                                                        <div class="d-flex align-items-center justify-content-center psi-dinosaur fs-2"></div>
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <div class="h6 d-block mb-2 text-decoration-none">Análisis académico integral</div>
                                                    <div class="badge bg-light text-dark">Rendimiento académico - Proximamente</div>
                                                </div>
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 row g-2">
                    
                    <div class="col-12 col-md-6">
                        <div class="card text-center mb-md-0 h-100">
                            <div class="card-body">
                                <div class="h1 my-4"><i class="psi-idea-4 display-3 text-head text-opacity-20"></i></div>
                                <p class="h4">Perfil</p>
                                <p class="text-head fw-semibold">Estudiante</p>
                                <small class="d-block text-muted my-3">Datos generales, procesos y plataformas</small>
                                <a href="{{ route('alumno.show', $alumno) }}" class="btn btn-success mar-ver">Ir a perfil</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="card text-center mb-md-0 h-100">
                            <div class="card-body">
                                <div class="h1 my-4"><i class="psi-pen-4 display-3 text-head text-opacity-20"></i></div>
                                <p class="h4">Editar datos</p>
                                <p class="text-head fw-semibold">Estudiante</p>
                                <small class="d-block text-muted my-3">Cambiar datos personales, de contacto, subir imágenes digitales de mi DNI y cambio de contraseña</small>
                                <a href="{{ route('alumno.edit', $alumno) }}" class="btn btn-success mar-ver">Modificar datos</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- END : Content -->
    </div>
@endsection
{{-- Custom Imports --}}

@section('js')
    <script>
        document.getElementById("content_header").classList.add('class', 'rounded-0');
        document.getElementById("content_header").classList.remove('class', 'overlapping');
        //document.getElementById("root").classList.add('class', 'sb--unite');
    </script>
@endsection
