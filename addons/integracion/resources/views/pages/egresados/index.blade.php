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
                        <div class="col-12">
                            <h3 class="card-title">Sistema de Gestión y Seguimiento de Egresados</h3>
                        </div>
                        <div class="col-12 col-md-6">
                            <h5>Misión</h5>
                            <p>
                                Prestar un óptimo servicio y fomentar la vinculación de los egresados con su alma mater, fortaleciendo la comunicación entre ellos y con la institución, en función a la
                                mejora de la comunidad de egresados y graduados de la UNASAM. Asegurar la integración de los egresados a la comunidad de egresados y graduados manteniendo una comunicación
                                directa para la incorporación e inserción a oportunidades laborales, programas y proyectos de mejoramiento a nivel profesional.
                            </p>

                        </div>
                        <div class="col-12 col-md-6">
                            <h5>Visión</h5>
                            <p>
                                La misión de la Dirección de Seguimiento y Certificación a los Egresados tiene como visión la de establecer una amplia red de comunicación nacional e internacional entre
                                egresados y graduados de la Universidad, que permita la constante retroalimentación sobre el quehacer institucional y el desempeño profesional de sus egresados y graduados,
                                fortalecer los recursos necesarios para la actualización continua de la información de los egresados y graduados. con ello brindar beneficios a sus beneficiarios, de tal
                                forma que el sector más numeroso de nuestra comunidad Universitaria, se considere una de las principales fortalezas institucionales a nivel Regional y Nacional.
                            </p>
                        </div>
                        <div class="col-12">
                            <h3 class="card-title">APIs disponibles</h3>
                        </div>
                        <div class="col-6">
                            <div class="list-group">
                                <div class="list-group-item lead text-center text-primary">
                                    Información recibida
                                </div>
                                <a class="list-group-item list-group-item-action d-flex justify-content-between" href="{{ route('integracion.egresados.estudiantes') }}">
                                    <h5 class="mb-0"> Estudiantes con constancia de egreso </h5>
                                    <span class="text-success"> <i class="psi-cloud fs-4"></i> </span>
                                </a>
                                <a class="list-group-item list-group-item-action d-flex justify-content-between" href="{{ route('integracion.egresados.bachilleres') }}">
                                    <h5 class="mb-0"> Bachilleres </h5>
                                    <span class="text-success"> <i class="psi-cloud fs-4"></i> </span>
                                </a>
                                <a class="list-group-item list-group-item-action d-flex justify-content-between" href="{{ route('integracion.egresados.estudiante', 10) }}">
                                    <h5 class="mb-0"> Datos del egresado </h5>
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
                                    <h5 class="mb-0"> Listado de estudiantes con créditos aprobados </h5>
                                    <span class="text-success"> <i class="psi-cloud fs-4"></i> </span>
                                </a>
                                <a class="list-group-item list-group-item-action d-flex justify-content-between" href="{{ route('integracion.api.egresado', '102.2502.061') }}">
                                    <h5 class="mb-0"> Datos del alumno </h5>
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
