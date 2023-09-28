@extends('integracion::layouts.app')
@section('pagetitle', 'Integración API')
{{-- Titulo --}}
@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="#">Integración de APIs</a></li>
            <li class="breadcrumb-item active" aria-current="page">Inicio</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Integración de APIs al SGA</h1>
    <p class="lead">
        APIs para demostración de los sistemas conectados
    </p>
@endsection
{{-- Contenido --}}
@section('content')
    <div class="row">
        <div class="col-12">
            <div class="row text-center">
                <div class="col-12 col-md-6 offset-md-3">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12">
                                    <h3 class="card-title">Sistema Integrado de Acceso </h3>
                                </div>
                                <div class="col-12 text-center">
                                    <div class="h1 my-4"><i class="psi-at-sign display-1 text-head text-opacity-80"></i></div>
                                </div>
                                <div class="col-12">
                                    <div class="d-block text-muted mb-3">
                                        El Sistema Integrado de Acceso permite el ingreso a todas las aplicaciones académicas de la UNASAM mediante un solo usuario y contraseña utilizando las tecnologías
                                        más recientes, estables y poderosas para crear un ambiente de sistemas conectados.
                                    </div>
                                </div>
                                <div class="col-12 text-center">
                                    <a class="btn btn-info" target="_blank" href="https://sia.unasam.dev/dashboard">Ir al sistema integrado de acceso</a>
                                </div>
                                <div class="col-12 text-center">
                                    <div class="d-block text-muted fst-italic mt-2 fs-6">
                                        Debido a la naturaleza de este sistema y sus conexiones, todos los usuarios deberán cambiar sus datos, contraseñas, etc. únicamente desde este sistema.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row g-3 my-4 text-center">
                <h2 class=" pb-2">Sistemas conectados mediante APIs</h2>
                <div class="col-12 col-md-4 d-flex align-items-stretch">
                    @include('integracion::widgets.card_sistema', ['titulo' => 'Campus Virtual de Aprendizaje', 'icon' => 'psi-digital-drawing', 'descripcion' => 'El Campus Virtual de Aprendizaje está conectado al SGA para la migración semestral de datos al inicio de cada semestre. Ahora también está conectado para la
                    obtención de datos estadísticos de uso y cumplimiento. Este es un ejemplo de una conexión bilateral entre los sistemas.', 'url' => route('integracion.campus.departamento.index'), 'link' => 'http://campus.unasam.edu.pe', 'color' => 'success', 'dev' => true]) 
                </div>
            </div>
        </div>
    </div>
@endsection
@section('css')
    <style>
    </style>
@endsection
