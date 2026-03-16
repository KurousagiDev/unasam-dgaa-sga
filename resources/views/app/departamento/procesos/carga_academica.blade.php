@extends('layouts.nifty3.app')

@section('pagetitle', 'Distribución de carga académica - ' . $departamento->nombre)

@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent p-0">
            <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none">Inicio</a></li>
            <li class="breadcrumb-item"><a href="{{ url('/departamento') }}" class="text-decoration-none">Departamento</a></li>
            <li class="breadcrumb-item active" aria-current="page">Distribución de carga académica — {{ $departamento->nombre }}</li>
        </ol>
    </nav>
    <h1 class="page-title mb-1 mt-3 display-6 fw-bold">Distribución de carga académica</h1>
    <p class="lead">{{ $departamento->nombre }}</p>
@endsection

@section('content')
    <div class="row g-3">
        <div class="col-md-4">
            <div class="card border h-100">
                <div class="card-body text-center d-flex flex-column">
                    <div class="my-3 text-primary"><i class="pli-tablet fs-1"></i></div>
                    <h5 class="card-title fw-bold">Consultar requerimientos de materias</h5>
                    <p class="card-text text-muted small flex-grow-1">Consultar e imprimir los requerimientos de materias realizados por las direcciones de escuela.</p>
                    <a href="{{ route('departamento.requerimiento_materia.index', $departamento->id) }}" class="btn btn-primary mt-2">Ver ahora</a>
                </div>
            </div>
        </div>
        @if (user()->can('registrar_carga', user()->departamentos->first()))
            <div class="col-md-4">
                <div class="card border h-100">
                    <div class="card-body text-center d-flex flex-column">
                        <div class="my-3 text-primary"><i class="pli-notepad fs-1"></i></div>
                        <h5 class="card-title fw-bold">Asignar carga académica</h5>
                        <p class="card-text text-muted small flex-grow-1">Ir al módulo de programación de carga para asignar e imprimir la carga a los docentes.</p>
                        <div class="d-flex flex-column gap-2 mt-2">
                            <a href="{{ route('departamento.cargas.create', $departamento->id) }}" class="btn btn-primary">Ir ahora</a>
                            @if (user()->administrador())
                                <a href="{{ route('departamento.carga.create', $departamento->id) }}" class="btn btn-outline-secondary btn-sm">Ir ahora (antiguo módulo)</a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endif
        <div class="col-md-4">
            <div class="card border h-100">
                <div class="card-body text-center d-flex flex-column">
                    <div class="my-3 text-primary"><i class="pli-printer fs-1"></i></div>
                    <h5 class="card-title fw-bold">Imprimir carga académica</h5>
                    <p class="card-text text-muted small flex-grow-1">Consultar e imprimir el reporte de carga académica y horarios docentes.</p>
                    <a href="{{ route('departamento.carga.index', $departamento->id) }}" class="btn btn-primary mt-2">Ver ahora</a>
                </div>
            </div>
        </div>
        @if (user()->can('cambiarDocenteEnCarga', 'App\DepartamentoAcademico'))
            <div class="col-md-4">
                <div class="card border h-100">
                    <div class="card-body text-center d-flex flex-column">
                        <div class="my-3 text-primary"><i class="pli-printer fs-1"></i></div>
                        <h5 class="card-title fw-bold">Cambio de carga académica</h5>
                        <p class="card-text text-muted small flex-grow-1">Cambiar el docente asignado a la carga académica.</p>
                        <a href="{{ route('departamentos.carga.cambios.index') }}" class="btn btn-primary mt-2">Ir ahora</a>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection
