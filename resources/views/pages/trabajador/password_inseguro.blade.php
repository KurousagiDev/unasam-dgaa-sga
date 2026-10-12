@extends('layouts.nifty3.app')
@section('pagetitle', 'Advertencia de Seguridad - ' . $trabajador->NombreCompleto)

{{-- Titulo --}}
@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{url('/')}}">Inicio</a></li>
            <li class="breadcrumb-item active" aria-current="page">Advertencia de Seguridad</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Advertencia de Seguridad</h1>
    <p class="lead">
        Se ha detectado un problema de seguridad en su cuenta
    </p>
@endsection

{{-- Content --}}
@section('content')
    <div class="row g-3">
        <div class="col-12 col-lg-8 offset-lg-2">
            <div class="card border-danger border-2">
                <div class="card-header bg-danger text-white">
                    <h5 class="card-title mb-0">
                        <i class="pli-warning-triangle me-2"></i> 
                        Advertencia de Seguridad
                    </h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-danger">
                        <h5 class="alert-heading"><strong>Se ha detectado un problema de seguridad en su cuenta</strong></h5>
                        <p class="mb-0">
                            Se ha detectado un password inseguro o actividad sospechosa en su cuenta. 
                            Por su seguridad, le recomendamos tomar las siguientes acciones de inmediato:
                        </p>
                    </div>

                    <div class="alert alert-warning">
                        <h5 class="alert-heading"><strong>Acciones requeridas:</strong></h5>
                        <ul class="mb-0">
                            <li>
                                <strong>Revisar sus notas ingresadas:</strong> 
                                Verifique que todas las notas registradas en el sistema sean correctas y correspondan a sus actividades académicas.
                            </li>
                            <li>
                                <strong>Cambiar su contraseña:</strong> 
                                Debe cambiar su contraseña inmediatamente por una más segura para proteger su cuenta.
                            </li>
                        </ul>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="card h-100">
                                <div class="card-body text-center">
                                    <i class="pli-key fs-1 text-primary mb-3 d-block"></i>
                                    <h5>Cambiar Contraseña</h5>
                                    <p class="text-muted">Actualice su contraseña por una más segura</p>
                                    <a href="{{ route('auth.password.reset_user_new', $trabajador->Trabajador) }}" 
                                       class="btn btn-primary w-100">
                                        <i class="pli-lock me-2"></i> Cambiar Contraseña
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card h-100">
                                <div class="card-body text-center">
                                    <i class="pli-clipboard-list fs-1 text-info mb-3 d-block"></i>
                                    <h5>Revisar Notas</h5>
                                    <p class="text-muted">Verifique sus notas ingresadas en el sistema</p>
                                    <a href="{{ route('trabajador.nota.index', user()->getId()) }}"
                                       class="btn btn-info w-100">
                                        <i class="pli-list me-2"></i> Ver Mis Notas
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-info mt-3">
                        <i class="pli-information me-2"></i>
                        <strong>Importante:</strong> 
                        Si no reconoce alguna actividad en su cuenta o nota alguna irregularidad, 
                        contacte inmediatamente al administrador del sistema.
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

