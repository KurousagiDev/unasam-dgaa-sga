@extends('layouts.nifty3.app')
@section('pagetitle', 'Normalizar matrícula')

@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="#">Administración</a></li>
            <li class="breadcrumb-item active" aria-current="page">Normalizar matrícula</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Normalizar matrícula</h1>
    <p class="lead">Ejecuta procedimientos de normalización de inconsistencias de matrícula por semestre.</p>
@endsection

@section('content')
    <div class="row g-3">
        <div class="col-12">
            @if (Session::has('flash_message'))
                <div class="alert alert-success">{{ Session::get('flash_message') }}</div>
            @endif
            @if (Session::has('flash_error'))
                <div class="alert alert-danger">{{ Session::get('flash_error') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <div class="col-12 col-lg-6">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">Normalizar cargas integradas</h5>
                    <p class="text-muted small">
                        Ejecuta <code>sga.kw_inconsistencias_matricula_normalizar_cargas_integradas</code>.
                        Actualiza, elimina e inserta datos de cargas integradas y horarios asociados.
                    </p>
                    <form method="POST" action="{{ route('normalizar_matricula.ejecutar') }}"
                          onsubmit="return confirm('Esta acción modifica datos. ¿Continuar?');">
                        {{ csrf_field() }}
                        <input type="hidden" name="procedimiento" value="cargas_integradas">
                        <div class="mb-3">
                            <label class="form-label" for="semestre_cargas">Semestre <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="semestre_cargas" name="semestre"
                                   value="{{ old('semestre', $semestre) }}" required maxlength="100"
                                   placeholder="Ej. 2025-1">
                        </div>
                        <button type="submit" class="btn btn-warning">Ejecutar</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">Normalizar nombres de docentes en horarios</h5>
                    <p class="text-muted small">
                        Ejecuta <code>sga.kw_inconsistencias_matricula_normalizar_nombres_docentes_en_horarios</code>.
                        Corrige el trabajador en horarios (<code>CargaLectivaZet</code>) según el curso programado.
                    </p>
                    <form method="POST" action="{{ route('normalizar_matricula.ejecutar') }}"
                          onsubmit="return confirm('Esta acción modifica datos. ¿Continuar?');">
                        {{ csrf_field() }}
                        <input type="hidden" name="procedimiento" value="nombres_docentes">
                        <div class="mb-3">
                            <label class="form-label" for="semestre_docentes">Semestre <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="semestre_docentes" name="semestre"
                                   value="{{ old('semestre', $semestre) }}" required maxlength="100"
                                   placeholder="Ej. 2025-1">
                        </div>
                        <button type="submit" class="btn btn-warning">Ejecutar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
