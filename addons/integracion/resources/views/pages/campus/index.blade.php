@extends('integracion::layouts.app')
@section('pagetitle', 'Integración API - Campus Virtual de Aprendizaje')
{{-- Titulo --}}
@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="#">Campus Virtual de Aprendizaje</a></li>
            <li class="breadcrumb-item active" aria-current="page">Inicio</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Campus Virtual de Aprendizaje</h1>
    <p class="lead">
        APIs para la integración del Campus Virtual de Aprendizaje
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
                            <h3 class="card-title">Campus Virtual de Aprendizaje</h3>
                        </div>

                        <div class="col-12">
                            <h3 class="card-title">APIs disponibles</h3>
                        </div>
                        <div class="col-6">
                            <p> La integración con el Campus Virtual de Aprendizaje, cuenta con interfaces establecidas en el diseño interno del SGA.
                            </p>
                            <p> Estas permiten visualizar la información de manera más eficiente y es parte de los módulos de indicadores del Sistema de Gestión Académica</p>
                        </div>
                        <div class="col-6">
                            <div class="list-group list-group-borderless">
                                <a href="/departamento/52/sva/2022-1" class="list-group-item list-group-item-action d-flex align-items-start mb-3">
                                    <div class="flex-shrink-0">
                                        <div class="img-sm bg-teal ratio ratio-1x1 text-white rounded-circle m-1 p-4">
                                            <div class="d-flex align-items-center justify-content-center psi-printer fs-2"></div>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="h6 d-block mb-2 text-decoration-none">Consultar el uso del SVA por docente</div>
                                        <div class="badge bg-light text-dark">Uso del Sistema Virtual de Aprendizaje por docente</div>
                                    </div>
                                </a>
                                <a href="/sva/uso/departamento/2022-1" class="list-group-item list-group-item-action d-flex align-items-start mb-3">
                                    <div class="flex-shrink-0">
                                        <div class="img-sm bg-danger ratio ratio-1x1 text-white rounded-circle m-1 p-4">
                                            <div class="d-flex align-items-center justify-content-center psi-big-data fs-2"></div>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="h6 d-block mb-2 text-decoration-none">Consultar el uso del SVA por Departamento Académico</div>
                                        <div class="badge bg-light text-dark">Uso del Sistema Virtual de Aprendizaje por Departamento Académico</div>
                                    </div>
                                </a>
                                <a href="/escuela/25/sva/2022-1" class="list-group-item list-group-item-action d-flex align-items-start mb-3">
                                    <div class="flex-shrink-0">
                                        <div class="img-sm bg-info ratio ratio-1x1 text-white rounded-circle m-1 p-4">
                                            <div class="d-flex align-items-center justify-content-center psi-data-sharing fs-2"></div>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="h6 d-block mb-2 text-decoration-none">Consultar el uso del SVA por curso</div>
                                        <div class="badge bg-light text-dark">Uso del Sistema Virtual de Aprendizaje por curso</div>
                                    </div>
                                </a>
                                <a href="/sva/uso/2022-1" class="list-group-item list-group-item-action d-flex align-items-start mb-3">
                                    <div class="flex-shrink-0">
                                        <div class="img-sm bg-success ratio ratio-1x1 text-white rounded-circle m-1 p-4">
                                            <div class="d-flex align-items-center justify-content-center psi-data-cloud fs-2"></div>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="h6 d-block mb-2 text-decoration-none">Consultar el uso del SVA por escuela</div>
                                        <div class="badge bg-light text-dark">Uso del Sistema Virtual de Aprendizaje por escuela</div>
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
