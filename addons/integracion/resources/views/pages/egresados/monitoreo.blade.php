@extends('integracion::layouts.app')
@section('pagetitle', 'Integración API - Seguimiento al Egresado')
{{-- Titulo --}}
@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="#">Seguimiento al Egresado</a></li>
            <li class="breadcrumb-item active" aria-current="page">Inicio</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Seguimiento al Egresado</h1>
    <p class="lead">
        APIs para la integración del Sistema de Seguimiento al Egresado
    </p>
@endsection
{{-- Contenido --}}
@section('content')
    <div class="row">
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-12 text-center mb-3">
                            <h3 class="card-title">Monitoreo de uso de las APIs</h3>
                        </div>
                        <div class="col-6">
                            <div class="list-group">
                                <div class="list-group-item lead text-center text-primary">
                                    Información recibida
                                </div>
                                @include('integracion::widgets.list_monitoreo', [ 'url' => route('integracion.egresados.estudiantes'), 'title' => 'Estudiantes con constancia de egreso', ])
                                @include('integracion::widgets.list_monitoreo', [ 'url' => route('integracion.egresados.bachilleres'), 'title' => 'Bachilleres', ])
                                @include('integracion::widgets.list_monitoreo', [ 'url' => route('integracion.egresados.estudiante', 10), 'title' => 'Datos del egresado', ])
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="list-group">
                                <div class="list-group-item lead text-center text-primary">
                                    Información enviada
                                </div>
                                @include('integracion::widgets.list_monitoreo', [ 'url' => route('integracion.api.egresados'), 'title' => 'Listado de estudiantes con créditos aprobados', ])
                                @include('integracion::widgets.list_monitoreo', [ 'url' => route('integracion.api.egresado', '102.2502.061'), 'title' => 'Datos del alumno', ])
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
