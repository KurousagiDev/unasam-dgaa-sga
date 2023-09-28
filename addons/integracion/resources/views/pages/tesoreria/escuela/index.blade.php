@extends('integracion::layouts.app')
@section('pagetitle', 'Integración API - Tesorería')
{{-- Titulo --}}
@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="#">Tesorería</a></li>
            <li class="breadcrumb-item active" aria-current="page">Inicio</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Tesorería</h1>
    <p class="lead">
        APIs para la integración del Tesorería
    </p>
@endsection
{{-- Contenido --}}
@section('content')
    <div class="row">
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card">
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-12">
                            <h3 class="card-title">Tesorería</h3>
                        </div>
                        <div class="col-12 text-center">
                            La integración con tesorería se hace a 2 niveles: Dirección de escuela y estudiante.
                        </div>
                        <div class="col-2"></div>
                        <form class="col-8 mt-3">
                            <div class="form-floating mb-3">
                                <select class="form-select" id="floatingSelect" name="escuela_id" onchange="this.closest('form').submit()">
                                    @foreach (user()->escuelas as $escuela)
                                        <option value="{{ $escuela->id }}" {{ $escuela->id == $escuela_id ? 'selected' : '' }}>{{ $escuela->nombre }}</option>
                                    @endforeach
                                </select>
                                <label for="floatingSelect">Escuela</label>
                            </div>
                        </form>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6">
                            <h5>Dirección de escuela</h5>
                            <p>En la dirección de escuela, está la vinculación y obtención de datos para la validación de matrícula</p>
                        </div>
                        <div class="col-6">
                            <h5>Estudiantes</h5>
                            <p>Para los estudiantes existe conexión en la obtención automática de sus recibos de pago, así como el cálculo de los montos de pago para certificados y matrícula</p>
                        </div>
                        <div class="col-6">
                            <div class="list-group list-group-borderless">
                                <a href="/escuela/{{$escuela_id}}/validacion_matricula" class="list-group-item list-group-item-action d-flex align-items-start mb-3">
                                    <div class="flex-shrink-0">
                                        <div class="img-sm bg-success ratio ratio-1x1 text-white rounded-circle m-1 p-4">
                                            <div class="d-flex align-items-center justify-content-center psi-check fs-2"></div>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="h6 d-block mb-2 text-decoration-none">Validación de matrícula</div>
                                        <div class="badge bg-light text-dark">Ver la integración de recibos con la validación de matrícula</div>
                                    </div>
                                </a>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
