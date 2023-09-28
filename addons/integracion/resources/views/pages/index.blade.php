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
                    @include('integracion::widgets.card_sistema', ['titulo' => 'Sistema de Admisión Pregrado', 'icon' => 'psi-university', 'descripcion' => 'El Sistema de Admisión Pregrado se ha conectado al SGA para la obtención y envío de datos relevantes, haciendo más fácil la comunicación y procesamiento de datos de
                    los postulantes e ingresantes para la obtención de reportes y migración de datos.', 'url' => route('integracion.admision.index'), 'link' => 'https://admision.unasam.edu.pe'])
                </div>
                <div class="col-12 col-md-4 d-flex align-items-stretch">
                    @include('integracion::widgets.card_sistema', ['titulo' => 'Sistema de Gestión y Seguimiento de Egresados', 'icon' => 'psi-diploma-2', 'descripcion' => 'El Sistema de Gestión y Seguimiento de Egresados se ha conectado al SGA, para que puedan tener los datos más actualizados de la base de datos y trabajen con ellos
                    de manera más rápida y eficiente con el fin de disminuir los tiempos de espera que se daban por falta de datos.', 'url' => route('integracion.egresados.index'), 'link' => 'https://egresados.unasam.edu.pe']) 
                </div>
                <div class="col-12 col-md-4 d-flex align-items-stretch">
                    @include('integracion::widgets.card_sistema', ['titulo' => 'Sistema de Registro y Control del Comedor Universitario', 'icon' => 'psi-wine-glass', 'icon2' => 'psi-pizza', 'descripcion' => 'El Sistema de Registro y Control del Comedor Universitario se ha conectado al SGA para contar con un acceso único usando un solo usuario para la plataforma y que
                    los datos de cada estudiante sean compartidos entre este sistema y el SGA.', 'url' => route('integracion.comedor.index'), 'link' => 'https://siscom.unasam.edu.pe/auth/login']) 
                </div>
                <div class="col-12 col-md-4 d-flex align-items-stretch">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12">
                                    <h3 class="card-title">Sistema de fichas socioeconómicas</h3>
                                </div>
                                <div class="col-12 text-center">
                                    <div class="h1 my-4">
                                        <i class="psi-medicine display-2 text-head text-opacity-20"></i>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="d-block text-muted mb-3">
                                        El Sistema de fichas socioeconómicas e historias clínicas DBU UNASAM se creó con la conexión al SGA en mente. Los datos son enviados y recibidos de forma segura
                                        mediante token de acceso y API REST.
                                    </div>
                                </div>
                                <div class="col-12 text-center">
                                    <a class="btn btn-outline-primary" target="_blank" href="{{ route('integracion.egresados.index') }}">Ver APIs</a>
                                    <a class="btn btn-primary" target="_blank" href="https://dbufichas.unasam.edu.pe/home">Ir al sistema</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-4 d-flex align-items-stretch">
                    @include('integracion::widgets.card_sistema', ['titulo' => 'Campus Virtual de Aprendizaje', 'icon' => 'psi-digital-drawing', 'descripcion' => 'El Campus Virtual de Aprendizaje está conectado al SGA para la migración semestral de datos al inicio de cada semestre. Ahora también está conectado para la
                    obtención de datos estadísticos de uso y cumplimiento. Este es un ejemplo de una conexión bilateral entre los sistemas.', 'url' => route('integracion.campus.index'), 'link' => 'http://campus.unasam.edu.pe', 'color' => 'success']) 
                </div>
                <div class="col-12 col-md-4 d-flex align-items-stretch">
                    @include('integracion::widgets.card_sistema', ['titulo' => 'Tesorería', 'icon' => 'psi-bank', 'descripcion' => 'El sistema de tesorería está vinculado al SGA a nivel de los estudiantes y directores de escuela. Tienen comunicación constante para la obtención de datos del
                    historial académico de los estudiantes y la obtención de los recibos de pago de matrícula, certificados y otros', 'url' => route('integracion.tesoreria.index'), 'link' => 'https://sisrecaudacion.unasam.edu.pe', 'color' => 'warning']) 
                </div>
            </div>
            <div class="row">
                <div class="col-12 col-md-4 offset-md-4 d-flex align-items-stretch">
                    <div class="card text-center">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12">
                                    <h3 class="card-title">Otras APIs</h3>
                                </div>
                                <div class="col-12 text-center">
                                    <div class="h1 my-4">
                                        <i class="psi-link display-1 text-head text-opacity-20"></i>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="d-block text-muted mb-3">
                                        El Sistema de Gestión Académica cuenta con muchas otras APIs que cubren diversos requerimientos de otros sistemas y usuarios independientes, convirtiéndose así en
                                        la plataforma central de conexión de información de la universidad.
                                    </div>
                                </div>
                                <div class="col-12 text-center">
                                    <a class="btn btn-danger" target="_blank" href="/indicadores/api">Ver APIs</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('css')
    <style>
    </style>
@endsection
