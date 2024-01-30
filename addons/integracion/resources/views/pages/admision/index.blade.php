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
                        <div class="col-12">
                            <h3 class="card-title">Sistema de Admisión Pregrado</h3>
                        </div>
                        <div class="col-12 col-md-6">
                            <h5>Misión</h5>
                            <p>
                                La misión de la Oficina General de Admisión de la UNASAM es:
                            </p>
                            <ul>
                                <li>
                                    Prestar un óptimo servicio a la institución, para cumplir con las expectativas de la universidad en la selección de postulantes de Pregrado y Postgrado a la UNASAM.
                                </li>
                                <li>Asegurar la conservación, protección y actualización de los registros de los postulantes e ingresantes de acuerdo a lo establecido en la Ley Universitaria 30220 y el
                                    Estatuto
                                    de la UNASAM.</li>
                                <li>Contribuir en la selección adecuada de estudiantes, sustentándose en el mejoramiento integral de los procesos y en la selección de una alta calidad humana generando de
                                    esta
                                    forma una cultura de bienestar en la sociedad.</li>
                                <li>
                                    Fortalecer los recursos necesarios para la actualización continua de los SOFTWARES necesarios para mejorar los diferentes procesos de Admisión de la UNASAM.
                                </li>
                            </ul>
                        </div>
                        <div class="col-12 col-md-6">
                            <h5>Visión</h5>
                            <p>Ubicar a la Oficina General de Admisión como la Oficina líder en la Universidad y a la UNASAM en la Región; involucrando al personal docente y administrativo en la práctica
                                de
                                valores universitarios, como: responsabilidad, disciplina, trabajo en equipo y el afán de superación, mejorando en la capacidad técnica al brindar el soporte que se
                                requiere
                                para organizar y conducir los procesos de Admisión de Pregrado, Postgrado y entidades públicas de manera oportuna, transparente y confiable.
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
                                <a class="list-group-item list-group-item-action d-flex justify-content-between" href="{{route('integracion.admision.postulantes')}}">
                                    <h5 class="mb-0"> Listado general de postulantes </h5>
                                    <span class="text-success"> <i class="psi-cloud fs-4"></i> </span>
                                </a>
                                <a class="list-group-item list-group-item-action d-flex justify-content-between" href="{{route('integracion.admision.postulante', 10)}}">
                                    <h5 class="mb-0"> Datos del postulante </h5>
                                    <span class="text-success"> <i class="psi-cloud fs-4"></i> </span>
                                </a>
                                <a class="list-group-item list-group-item-action d-flex justify-content-between" href="{{route('integracion.admision.ingresantes')}}">
                                    <h5 class="mb-0"> Listado general de ingresantes </h5>
                                    <span class="text-success"> <i class="psi-cloud fs-4"></i> </span>
                                </a>
                                <a class="list-group-item list-group-item-action d-flex justify-content-between" href="{{route('integracion.admision.ingresante', 10)}}">
                                    <h5 class="mb-0"> Datos del ingresante </h5>
                                    <span class="text-success"> <i class="psi-cloud fs-4"></i> </span>
                                </a>
                                <a class="list-group-item list-group-item-action d-flex justify-content-between" href="{{route('integracion.admision.vacantes')}}">
                                    <h5 class="mb-0"> Listado de vacantes </h5>
                                    <span class="text-success"> <i class="psi-cloud fs-4"></i> </span>
                                </a>
                                <a class="list-group-item list-group-item-action d-flex justify-content-between" href="{{route('integracion.admision.orden_merito')}}">
                                    <h5 class="mb-0"> Orden de mérito </h5>
                                    <span class="text-danger"> <i class="pli-cloud-remove fs-4"></i> </span>
                                </a>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="list-group">
                                <div class="list-group-item lead text-center text-primary">
                                    Información enviada
                                </div>
                                <a class="list-group-item list-group-item-action d-flex justify-content-between" href="{{route('integracion.api.escuelas')}}">
                                    <h5 class="mb-0"> Listado general de escuelas </h5>
                                    <span class="text-success"> <i class="psi-cloud fs-4"></i> </span>
                                </a>
                                <a class="list-group-item list-group-item-action d-flex justify-content-between" href="{{route('integracion.api.escuela', '02')}}">
                                    <h5 class="mb-0"> Listado general de curriculas </h5>
                                    <span class="text-success"> <i class="psi-cloud fs-4"></i> </span>
                                </a>
                                <a class="list-group-item list-group-item-action d-flex justify-content-between" href="{{route('integracion.api.curriculas')}}">
                                    <h5 class="mb-0"> Datos de la escuela </h5>
                                    <span class="text-success"> <i class="psi-cloud fs-4"></i> </span>
                                </a>
                                <a class="list-group-item list-group-item-action d-flex justify-content-between" href="{{route('integracion.api.curricula', ['25','04'])}}">
                                    <h5 class="mb-0"> Datos de la currícula </h5>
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
