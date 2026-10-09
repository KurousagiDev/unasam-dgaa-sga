@extends('layouts.nifty3.app')
@section('pagetitle', 'Ficha docente - ' . $docente->nombre_completo())

@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Inicio</a></li>
            <li class="breadcrumb-item"><a href="{{ route('trabajador.docente.index', $trabajador) }}">Fichas</a></li>
            <li class="breadcrumb-item active" aria-current="page">Vista previa</li>
        </ol>
    </nav>
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mt-2">
        <div>
            <h1 class="page-title mb-0">{{ $docente->nombre_completo() }}</h1>
            <p class="lead mb-0">
                Vista previa de la ficha — semestre {{ $docente->semestre }}
            </p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('trabajador.docente.show', [$trabajador, $docente, 'op' => 'pdf']) }}"
               class="btn btn-outline-primary"
               target="_blank">
                <i class="pli-file me-1"></i> Ver PDF
            </a>
            <a href="{{ route('trabajador.docente.show', [$trabajador, $docente, 'op' => 'download']) }}"
               class="btn btn-primary">
                <i class="pli-download me-1"></i> Descargar PDF
            </a>
            @if ($docente->semestre == config('settings')->semestre)
                <a href="{{ route('trabajador.docente.edit', [$trabajador, $docente]) }}"
                   class="btn btn-warning">
                    <i class="pli-pencil me-1"></i> Editar
                </a>
            @endif
            <a href="{{ route('trabajador.docente.index', $trabajador) }}"
               class="btn btn-outline-secondary">
                Volver
            </a>
        </div>
    </div>
@endsection

@section('content')
    <div class="row g-3">
        <div class="col-12">
            <div class="card border-success border-2">
                <div class="card-header">
                    <h5 class="card-title mb-0"><i class="pli-male me-2"></i> Datos personales</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <small class="text-muted text-uppercase d-block">Apellido paterno</small>
                            <span class="fw-semibold">{{ $docente->apellido_paterno }}</span>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted text-uppercase d-block">Apellido materno</small>
                            <span class="fw-semibold">{{ $docente->apellido_materno }}</span>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted text-uppercase d-block">Nombres</small>
                            <span class="fw-semibold">{{ $docente->nombres }}</span>
                        </div>
                        <div class="col-md-3">
                            <small class="text-muted text-uppercase d-block">DNI</small>
                            {{ $docente->dni }}
                        </div>
                        <div class="col-md-3">
                            <small class="text-muted text-uppercase d-block">Estado civil</small>
                            {{ $docente->estado_civil ?: '—' }}
                        </div>
                        <div class="col-md-3">
                            <small class="text-muted text-uppercase d-block">Nacionalidad</small>
                            {{ $docente->nacionalidad ?: '—' }}
                        </div>
                        <div class="col-md-3">
                            <small class="text-muted text-uppercase d-block">Fecha de nacimiento</small>
                            {{ $docente->fecha_nacimiento ? \Carbon\Carbon::parse($docente->fecha_nacimiento)->format('d/m/Y') : '—' }}
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted text-uppercase d-block">Email</small>
                            {{ $docente->email ?: '—' }}
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted text-uppercase d-block">Teléfono</small>
                            {{ $docente->telefono ?: '—' }}
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted text-uppercase d-block">Celular</small>
                            {{ $docente->celular ?: '—' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card border-success border-2">
                <div class="card-header">
                    <h5 class="card-title mb-0"><i class="pli-university me-2"></i> Información UNASAM</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <small class="text-muted text-uppercase d-block">Departamento académico</small>
                            {{ $docente->departamento ? $docente->departamento->nombre : '—' }}
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted text-uppercase d-block">Fecha ingreso</small>
                            {{ $docente->fecha_ingreso_unasam ? \Carbon\Carbon::parse($docente->fecha_ingreso_unasam)->format('d/m/Y') : '—' }}
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted text-uppercase d-block">N° resolución</small>
                            {{ $docente->num_resolucion_ingreso ?: '—' }}
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted text-uppercase d-block">Fecha resolución</small>
                            {{ $docente->fecha_resolucion_ingreso ? \Carbon\Carbon::parse($docente->fecha_resolucion_ingreso)->format('d/m/Y') : '—' }}
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted text-uppercase d-block">Dedicación</small>
                            {{ $docente->dedicacion ?: '—' }}
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted text-uppercase d-block">Categoría</small>
                            {{ $docente->categoria ?: '—' }}
                        </div>
                        <div class="col-12">
                            <small class="text-muted text-uppercase d-block">Niveles de docencia</small>
                            @php
                                $niveles = [];
                                if ($docente->docencia_pregrado) $niveles[] = 'Pregrado';
                                if ($docente->docencia_postgrado_maestria) $niveles[] = 'Postgrado-Maestría';
                                if ($docente->docencia_postgrado_doctorado) $niveles[] = 'Postgrado-Doctorado';
                            @endphp
                            {{ count($niveles) ? implode(' · ', $niveles) : '—' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card border-info border-2">
                <div class="card-header">
                    <h5 class="card-title mb-0"><i class="pli-diploma me-2"></i> Formación académica</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <small class="text-muted text-uppercase d-block">Bachiller en</small>
                            {{ $docente->bachiller ?: '—' }}
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted text-uppercase d-block">Título profesional</small>
                            {{ $docente->titulo_profesional ?: '—' }}
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted text-uppercase d-block">Universidad</small>
                            {{ $docente->universidad_titulo ?: '—' }}
                        </div>
                    </div>

                    @if ($docente->grados->count())
                        <h6 class="mb-2">Estudios adicionales</h6>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Nivel</th>
                                        <th>Denominación</th>
                                        <th>Universidad</th>
                                        <th class="text-center">Año</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($docente->grados as $grado)
                                        <tr>
                                            <td>{{ $grado->nivel }}</td>
                                            <td>{{ isset($grado->denominacion) ? $grado->denominacion : $grado->titulo }}</td>
                                            <td>{{ isset($grado->universidad) ? $grado->universidad : $grado->universidad_titulo }}</td>
                                            <td class="text-center">{{ isset($grado->ano) ? $grado->ano : $grado->anio_graduacion }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif

                    @if ($docente->idiomas->count())
                        <h6 class="mb-2 mt-4">Idiomas</h6>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Idioma</th>
                                        <th>Nivel</th>
                                        <th>Institución</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($docente->idiomas as $idioma)
                                        <tr>
                                            <td>{{ $idioma->idioma }}</td>
                                            <td>{{ $idioma->nivel }}</td>
                                            <td>{{ $idioma->lugar }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card border-warning border-2">
                <div class="card-header">
                    <h5 class="card-title mb-0"><i class="pli-suitcase me-2"></i> Experiencia profesional</h5>
                </div>
                <div class="card-body">
                    <h6 class="mb-2">Experiencia docente</h6>
                    @if ($docente->experienciasDocente->count())
                        <div class="table-responsive mb-4">
                            <table class="table table-sm table-bordered align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Institución</th>
                                        <th>Categoría</th>
                                        <th>Régimen</th>
                                        <th>Cursos</th>
                                        <th>Período</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($docente->experienciasDocente as $item)
                                        <tr>
                                            <td>{{ $item->institucion }}</td>
                                            <td>{{ $item->categoria }}</td>
                                            <td>{{ $item->regimen }}</td>
                                            <td>{{ $item->cursos }}</td>
                                            <td class="text-nowrap">
                                                {{ $item->inicio ? \Carbon\Carbon::parse($item->inicio)->format('d/m/Y') : '' }}
                                                —
                                                {{ $item->fin ? \Carbon\Carbon::parse($item->fin)->format('d/m/Y') : '' }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted mb-4">Sin registros.</p>
                    @endif

                    <h6 class="mb-2">Experiencia no docente</h6>
                    @if ($docente->experienciasNoDocente->count())
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Cargo</th>
                                        <th>Institución</th>
                                        <th>Período</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($docente->experienciasNoDocente as $item)
                                        <tr>
                                            <td>{{ $item->cargo }}</td>
                                            <td>{{ $item->institucion }}</td>
                                            <td class="text-nowrap">
                                                {{ $item->inicio ? \Carbon\Carbon::parse($item->inicio)->format('d/m/Y') : '' }}
                                                —
                                                {{ $item->fin ? \Carbon\Carbon::parse($item->fin)->format('d/m/Y') : '' }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted mb-0">Sin registros.</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card border-danger border-2">
                <div class="card-header">
                    <h5 class="card-title mb-0"><i class="pli-lab me-2"></i> Actividades académicas y científicas</h5>
                </div>
                <div class="card-body">
                    @include('pages.trabajador.docente._show_tabla_simple', [
                        'titulo' => 'Publicaciones',
                        'items' => $docente->publicaciones,
                        'campos' => ['denominacion' => 'Denominación', 'institucion' => 'Institución/Revista'],
                        'periodo' => true,
                    ])
                    @include('pages.trabajador.docente._show_tabla_simple', [
                        'titulo' => 'Desarrollo profesional',
                        'items' => $docente->desarrollosProfesionales,
                        'campos' => ['denominacion' => 'Denominación', 'institucion' => 'Institución'],
                        'periodo' => true,
                    ])
                    @include('pages.trabajador.docente._show_tabla_simple', [
                        'titulo' => 'Afiliaciones profesionales',
                        'items' => $docente->afiliaciones,
                        'campos' => ['denominacion' => 'Denominación', 'institucion' => 'Institución'],
                        'periodo' => true,
                    ])
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card border-primary border-2">
                <div class="card-header">
                    <h5 class="card-title mb-0"><i class="pli-trophy me-2"></i> Reconocimientos y responsabilidades</h5>
                </div>
                <div class="card-body">
                    @include('pages.trabajador.docente._show_tabla_simple', [
                        'titulo' => 'Honores y distinciones',
                        'items' => $docente->honores,
                        'campos' => ['denominacion' => 'Denominación', 'institucion' => 'Institución'],
                        'fecha' => true,
                    ])
                    @include('pages.trabajador.docente._show_tabla_simple', [
                        'titulo' => 'Responsabilidades sociales',
                        'items' => $docente->responsabilidadesSociales,
                        'campos' => ['denominacion' => 'Denominación', 'institucion' => 'Institución'],
                        'periodo' => true,
                    ])
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Información adicional</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <small class="text-muted text-uppercase d-block">Integrante de proyecto de investigación</small>
                            {{ $docente->tiene_proyecto ? 'Sí' : 'No' }}
                        </div>
                        @if ($docente->tiene_proyecto)
                            <div class="col-md-6">
                                <small class="text-muted text-uppercase d-block">Fuente de financiamiento</small>
                                {{ $docente->fuente_financiamiento ?: '—' }}
                            </div>
                            <div class="col-12">
                                <small class="text-muted text-uppercase d-block">Título del proyecto</small>
                                {{ $docente->titulo_proyecto ?: '—' }}
                            </div>
                        @endif
                        <div class="col-md-6">
                            <small class="text-muted text-uppercase d-block">Inscrito en el DINA</small>
                            {{ $docente->dina ? 'Sí' : 'No' }}
                        </div>
                        <div class="col-md-6">
                            <small class="text-muted text-uppercase d-block">Cargo administrativo en la UNASAM</small>
                            {{ $docente->tiene_cargo_administrativo ? 'Sí' : 'No' }}
                        </div>
                        @if ($docente->tiene_cargo_administrativo)
                            <div class="col-md-6">
                                <small class="text-muted text-uppercase d-block">Cargo</small>
                                {{ $docente->cargo ?: '—' }}
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted text-uppercase d-block">Dependencia</small>
                                {{ $docente->dependencia ?: '—' }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
