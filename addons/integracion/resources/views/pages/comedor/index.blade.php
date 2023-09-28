@extends('integracion::layouts.app')
@section('pagetitle', 'Integración API - Comedor Universitario')
{{-- Titulo --}}
@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="#">Comedor Universitario</a></li>
            <li class="breadcrumb-item active" aria-current="page">Inicio</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Sistema de Comedor Universitario</h1>
    <p class="lead">
        APIs para la integración del Sistema de Registro y Control del Comedor Universitario
    </p>
@endsection
{{-- Contenido --}}
@section('content')
    <div class="row">
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-12">
                            <h3 class="card-title">Sistema de Registro y Control del Comedor Universitario</h3>
                        </div>
                       
                        <div class="col-12">
                            <h3 class="card-title">APIs disponibles</h3>
                        </div>
                        <div class="col-6">
                            <div class="list-group">
                                <div class="list-group-item lead text-center text-primary">
                                    Información recibida
                                </div>
                                <a class="list-group-item list-group-item-action d-flex justify-content-between" href="{{ route('integracion.comedor.comensales') }}">
                                    <h5 class="mb-0"> Lista de comensales </h5>
                                    <span class="text-success"> <i class="psi-cloud fs-4"></i> </span>
                                </a>
                                <a class="list-group-item list-group-item-action d-flex justify-content-between" href="{{ route('integracion.comedor.comensal', 10) }}">
                                    <h5 class="mb-0"> Datos del comensal </h5>
                                    <span class="text-success"> <i class="psi-cloud fs-4"></i> </span>
                                </a>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="list-group">
                                <div class="list-group-item lead text-center text-primary">
                                    Información enviada
                                </div>
                                <a class="list-group-item list-group-item-action d-flex justify-content-between" href="{{ route('integracion.api.egresados') }}">
                                    <h5 class="mb-0"> Listado de estudiantes </h5>
                                    <span class="text-success"> <i class="psi-cloud fs-4"></i> </span>
                                </a>
                                <a class="list-group-item list-group-item-action d-flex justify-content-between" href="{{ route('integracion.api.egresado', '102.2502.061') }}">
                                    <h5 class="mb-0"> Datos del estudiante </h5>
                                    <span class="text-success"> <i class="psi-cloud fs-4"></i> </span>
                                </a>
                                <a class="list-group-item list-group-item-action d-flex justify-content-between" href="{{ route('integracion.api.egresado', '102.2502.061') }}">
                                    <h5 class="mb-0"> Promedios por semestre </h5>
                                    <span class="text-success"> <i class="psi-cloud fs-4"></i> </span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
