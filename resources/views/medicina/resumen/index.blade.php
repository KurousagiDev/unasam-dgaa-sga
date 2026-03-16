@extends('layouts.nifty4.app')

@section('header')
    <div class="content__wrap py-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent p-0">
                <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none">Inicio</a></li>
                <li class="breadcrumb-item"><a href="{{ route('medicina.carga.index') }}" class="text-decoration-none">Medicina - Carga</a></li>
                <li class="breadcrumb-item active" aria-current="page">Resumen</li>
            </ol>
        </nav>
        <h1 class="page-title mb-1 mt-3 display-6 fw-bold">Resumen</h1>
        <p class="lead">Seleccione departamento académico y semestre. Se listan los docentes del departamento.</p>
    </div>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card border-secondary mb-2 border-2">
                <div class="card-header toolbar">
                    <div class="toolbar-start">
                        <h5 class="m-0">Filtros</h5>
                    </div>
                    <div class="toolbar-end">
                        <button type="button" class="btn btn-icon btn-secondary btn-xs" data-bs-toggle="collapse" data-bs-target="#medicina-resumen-filtros" aria-expanded="true" aria-controls="medicina-resumen-filtros">
                            <i class="psi-min"></i>
                        </button>
                    </div>
                </div>
                <div id="medicina-resumen-filtros" class="collapse show">
                    <div class="card-body">
                        <form action="{{ route('medicina.resumen.index') }}" method="GET" class="row g-2 align-items-end">
                            <div class="col-12 col-md-6 col-lg-4">
                                <label for="departamento" class="form-label">Departamento académico</label>
                                <select name="departamento" id="departamento" class="form-select" onchange="this.form.submit()">
                                    @foreach ($departamentos as $dep)
                                        <option value="{{ $dep->id }}" {{ (string) $dep->id === (string) $departamento ? 'selected' : '' }}>
                                            {{ $dep->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-md-6 col-lg-4">
                                <label for="semestre" class="form-label">Semestre</label>
                                <select name="semestre" id="semestre" class="form-select" onchange="this.form.submit()">
                                    @foreach ($semestres as $s)
                                        <option value="{{ $s->Semestre }}" {{ (string) $s->Semestre === (string) $semestre ? 'selected' : '' }}>
                                            {{ $s->nombre ?? $s->Semestre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-lg-2">
                                <button type="submit" class="btn btn-primary">Aplicar</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card border shadow-sm">
                <div class="card-header bg-light d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <h5 class="m-0">Docentes del departamento</h5>
                    @if(!$docentes->isEmpty())
                        <span class="badge bg-primary rounded-pill">{{ $docentes->count() }} docente(s)</span>
                    @endif
                </div>
                <div class="card-body p-0">
                    @if($docentes->isEmpty())
                        <div class="p-5 text-center text-muted">
                            <p class="mb-0">No hay docentes en el departamento seleccionado o no ha seleccionado departamento.</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="text-nowrap ps-3">Código</th>
                                        <th class="text-nowrap">Nombre completo</th>
                                        <th class="text-nowrap">Dedicación</th>
                                        <th class="text-nowrap">Condición</th>
                                        <th class="text-nowrap">Categoría</th>
                                        <th class="text-nowrap text-end">H. Teoría</th>
                                        <th class="text-nowrap text-end">H. Práctica</th>
                                        <th class="text-nowrap text-end">H. Totales</th>
                                        <th class="text-nowrap text-center pe-3">Acción</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($docentes as $doc)
                                        <tr>
                                            <td class="ps-3 fw-medium">{{ $doc->Trabajador }}</td>
                                            <td>{{ $doc->NombreCompleto ?? '—' }}</td>
                                            <td><span class="text-body">{{ $doc->dedicacion ?? '—' }}</span></td>
                                            <td><span class="text-body">{{ $doc->condicion ?? '—' }}</span></td>
                                            <td><span class="text-body">{{ $doc->categoria ?? '—' }}</span></td>
                                            <td class="text-end">{{ isset($doc->horas_teoria) ? $doc->horas_teoria : '—' }}</td>
                                            <td class="text-end">{{ isset($doc->horas_practica) ? $doc->horas_practica : '—' }}</td>
                                            <td class="text-end fw-medium">{{ isset($doc->horas_totales) ? $doc->horas_totales : '—' }}</td>
                                            <td class="text-center pe-3">
                                                <a href="{{ route('medicina.resumen.reporte', $doc->Trabajador) }}" class="btn btn-sm btn-outline-primary" title="Generar reporte">
                                                    <i class="pli-file"></i> Reporte
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
