@extends('layouts.nifty3.app')

@section('pagetitle', 'Generación digital de horarios - ' . $escuela->abreviatura)

@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent p-0">
            <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none">Inicio</a></li>
            <li class="breadcrumb-item"><a href="{{ url('/escuela') }}" class="text-decoration-none">Escuela</a></li>
            <li class="breadcrumb-item">
                <a href="{{ url('/escuela/' . $escuela->id) }}" class="text-decoration-none">{{ $escuela->nombre }}</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('escuela.horario.index', $escuela) }}" class="text-decoration-none">Programación de horarios</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">Generación digital</li>
        </ol>
    </nav>
    <h1 class="page-title mb-1 mt-3 display-6 fw-bold">Generar digitalmente los horarios</h1>
    <p class="lead">{{ $escuela->nombre }}</p>
@endsection

@section('content')
    <div class="row mb-4">
        <div class="col-lg-8">
            <p class="mb-0 text-muted">
                El sistema buscará la mejor distribución respetando las reglas de la directiva de implementación del semestre.
                El resultado es <strong>una propuesta</strong> que usted podrá modificar o aceptar según su preferencia.
                Elija el método de generación con el que desea continuar.
            </p>
        </div>
    </div>

    {{-- ========== Demos / exploración ========== --}}
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div>
            <h2 class="h5 mb-1 ">Métodos en demostración</h2>
            <p class="text-muted small mb-0">
                Flujos exploratorios para evaluar enfoques alternativos. No sustituyen la generación en producción.
            </p>
        </div>
        <span class="badge bg-secondary">4 demos</span>
    </div>

    <div class="row g-3 mb-5">
        <div class="col-md-6 col-xl-3">
            <div class="card border h-100 border-secondary-subtle">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex align-items-start justify-content-between mb-2 gap-2">
                        <h5 class="card-title mb-0">SQL (demo)</h5>
                        <span class="badge bg-secondary">Demo</span>
                    </div>
                    <p class="text-muted small flex-grow-1 mb-3">
                        Simula el flujo de procedimientos almacenados con mensajes de éxito y error típicos,
                        sin escribir horarios reales.
                    </p>
                    <a href="{{ route('escuela.generador.sql.mock', $escuela) }}" class="btn btn-outline-secondary mt-auto">
                        Abrir demo
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border h-100 border-secondary-subtle">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex align-items-start justify-content-between mb-2 gap-2">
                        <h5 class="card-title mb-0">Programación por ML</h5>
                        <span class="badge bg-secondary">Demo</span>
                    </div>
                    <p class="text-muted small flex-grow-1 mb-3">
                        Inferencia por modelo entrenado con historial: predice ambiente, bloque y confianza
                        por curso.
                    </p>
                    <a href="{{ route('escuela.generador.ml', $escuela) }}" class="btn btn-outline-secondary mt-auto">
                        Abrir demo
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border h-100 border-secondary-subtle">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex align-items-start justify-content-between mb-2 gap-2">
                        <h5 class="card-title mb-0">Plantilla semestre anterior</h5>
                        <span class="badge bg-secondary">Demo</span>
                    </div>
                    <p class="text-muted small flex-grow-1 mb-3">
                        Clona la carga lectiva del semestre previo, reutiliza bloques válidos y marca
                        conflictos o cursos nuevos.
                    </p>
                    <a href="{{ route('escuela.generador.plantilla', $escuela) }}" class="btn btn-outline-secondary mt-auto">
                        Abrir demo
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border h-100 border-secondary-subtle">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex align-items-start justify-content-between mb-2 gap-2">
                        <h5 class="card-title mb-0">Restricciones (CSP)</h5>
                        <span class="badge bg-secondary">Demo</span>
                    </div>
                    <p class="text-muted small flex-grow-1 mb-3">
                        Solver por restricciones duras y suaves: cruces, cupos, bloques prohibidos y
                        preferencias.
                    </p>
                    <a href="{{ route('escuela.generador.csp', $escuela) }}" class="btn btn-outline-secondary mt-auto">
                        Abrir demo
                    </a>
                </div>
            </div>
        </div>
    </div>

    <hr class="mb-4">

    {{-- ========== Producción ========== --}}
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div>
            <h2 class="h5 mb-1">Método en producción</h2>
            <p class="text-muted small mb-0">
                Generación operativa del sistema. Escribe y actualiza la carga lectiva real de la escuela.
            </p>
        </div>
        <span class="badge bg-success">Producción</span>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-6 col-xl-4">
            <div class="card border h-100 border-primary">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex align-items-start justify-content-between mb-2 gap-2">
                        <h5 class="card-title mb-0">Método SQL</h5>
                        <span class="badge bg-success">Producción</span>
                    </div>
                    <p class="text-muted small flex-grow-1 mb-3">
                        Generación basada en procedimientos almacenados de SQL Server.
                        Distribuye cursos, ambientes y docentes según las reglas programadas
                        y persiste la propuesta en la base de datos.
                    </p>
                    <a href="{{ route('escuela.generador.sql', $escuela) }}" class="btn btn-primary mt-auto">
                        Usar método SQL
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="card border h-100 border-primary opacity-75">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex align-items-start justify-content-between mb-2 gap-2">
                        <h5 class="card-title mb-0">Programación por ML</h5>
                    </div>
                    <p class="text-muted small flex-grow-1 mb-3">
                        Generación asistida por un modelo de aprendizaje automático entrenado con
                        historial de programaciones. Predice ambientes, bloques y distribución semanal
                        con nivel de confianza.
                    </p>
                    <button type="button" class="btn btn-primary mt-auto" disabled>
                        Usar programación por ML
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="alert alert-info mb-0" role="alert">
                <strong>Atención:</strong> la generación digital de horarios es experimental y opcional.
                Debe concluir el proceso de validación de horarios antes de publicar.
                Use las demos solo para exploración; para programar de forma efectiva utilice el método en producción.
            </div>
        </div>
    </div>
@endsection
