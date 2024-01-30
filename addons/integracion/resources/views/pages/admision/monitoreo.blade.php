@extends('integracion::layouts.app')
@section('pagetitle', 'Integración API - Admisión Pregrado')
{{-- Titulo --}}
@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="#">Admisión Pregrado</a></li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Admisión Pregrado</h1>
    <p class="lead">
        APIs para la integración del Sistema de Admisión Pregrado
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
                                @include('integracion::widgets.list_monitoreo', [ 'url' => route('integracion.admision.postulantes'), 'title' => 'Listado general de postulantes', ])
                                @include('integracion::widgets.list_monitoreo', [ 'url' => route('integracion.admision.postulante', 10), 'title' => 'Datos del postulante', ])
                                @include('integracion::widgets.list_monitoreo', [ 'url' => route('integracion.admision.ingresantes'), 'title' => 'Listado general de ingresantes', ])
                                @include('integracion::widgets.list_monitoreo', [ 'url' => route('integracion.admision.ingresante', 10), 'title' => 'Datos del ingresante', ])
                                @include('integracion::widgets.list_monitoreo', [ 'url' => route('integracion.admision.vacantes'), 'title' => 'Listado de vacantes', ])
                              
                                <a class="list-group-item list-group-item-action d-flex justify-content-between" href="{{route('integracion.admision.orden_merito')}}">
                                    <h5 class="mb-0"> Orden de mérito </h5>
                                    <span class="text-danger"> 0  </span>
                                </a>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="list-group">
                                <div class="list-group-item lead text-center text-primary">
                                    Información enviada
                                </div>
                                @include('integracion::widgets.list_monitoreo', [ 'url' => route('integracion.api.escuelas'), 'title' => 'Listado general de escuelas', ])
                                @include('integracion::widgets.list_monitoreo', [ 'url' => route('integracion.api.escuela', '02'), 'title' => 'Listado general de curriculas', ])
                                @include('integracion::widgets.list_monitoreo', [ 'url' => route('integracion.api.curriculas'), 'title' => 'Datos de la escuela', ])
                                @include('integracion::widgets.list_monitoreo', [ 'url' => route('integracion.api.curricula', ['25','04']), 'title' => 'Datos de la currícula', ])
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
