@extends('layouts.nifty3.app')
@section('pagetitle', 'Alumno - ' . $alumno->codigo)
{{-- Titulo --}}
@section('title')
    <div class="d-md-flex align-items-start">
        <figure class="m-0">
            <div class="d-inline-flex align-items-center position-relative pt-xl-5 mb-3">
                <div class="flex-shrink-0">
                    <img class="img-xl rounded-circle" src="/res/fotos/{{ $alumno->alumno }}.jpg" alt="Profile Picture" loading="lazy"
                         onerror="{{ 'this.src="' . asset('images/av' . (!$alumno->Varon ? '6' : '1') . '.png' . '"') }}">
                </div>
                <div class="flex-grow-1 ms-4">
                    <a href="javascript:void(0);" class="h3 btn-link">{{ $alumno->NombreCompleto }}</a>
                    <p class="text-muted m-0">{{ $alumno->codigo }}</p>
                </div>
            </div>

            <blockquote class="blockquote">
                <p>{{ $alumno->escuela->nombre }}</p>
            </blockquote>
            <figcaption class="blockquote-footer mb-xl-0">
                Facultad de {{ ucwords(strtolower($alumno->escuela->facultad->nombre)) }}
            </figcaption>
        </figure>
    </div>
@endsection
{{-- Contenido --}}
@section('content')
    <div class="row">
        <div class="col-12 col-md-8 col-lg-6 offset-md-2 offset-lg-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Actualización de datos del alumno</h5>

                    <form action="{{ route('alumno.actualizar_datos.store', user()) }}" method="POST" class="needs-validation" novalidate>
                        {{ csrf_field() }}
                        <div class="row g-3">
                            <div class="col-12">
                                <div class="alert alert-primary">
                                    <p>
                                        Bienvenido al Sistema de Gestión Académica (SGA UNASAM). Por favor actualize sus datos personales y de contacto solicitados.
                                        Esta información es muy importante para la verificación de datos y trámites de la SUNEDU y otras instituciones, así como
                                        para la recopilación de datos y uso de todos los sistemas de la UNASAM.
                                    </p>
                                    <span class="fw-bold">Tenga mucho cuidado al ingresar su número de documento</span> pues solo contará con
                                    <span class="fw-bold">una (1) oportunidad para hacerlo virtualmente.</span>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6">
                                <label for="dni" class="form-label">DNI: <span class="text-danger">*</span></label>
                                <input class="form-control" id="dni" name="Dni" value="{{ $alumno->Dni }}" minlength="8" maxlength="8" required>
                                <div class="invalid-feedback">El DNI debe tener 8 carácteres.</div>
                            </div>
                            <div class="col-12 col-sm-6">
                                <label for="celular" class="form-label">Celular / Teléfono: <span class="text-danger">*</span></label>
                                <input class="form-control" id="celular" name="Celular" value="{{ $alumno->Celular }}" required>
                                <div class="invalid-feedback">Proporcione un número de celular o teléfono de contacto.</div>
                            </div>
                            <div class="col-12 col-sm-6">
                                <label for="email" class="form-label">Correo personal: <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="email" name="Email" value="{{ $alumno->Email }}" required>
                                <div class="invalid-feedback">El correo personal es obligatorio.</div>
                            </div>
                            <div class="col-12 col-sm-6">
                                <label for="correo_institucional" class="form-label">Correo institucional: </label>
                                <input type="email" class="form-control" id="correo_institucional" name="correo_institucional"
                                       value="{{ $alumno->correo_institucional }}">
                                <div class="invalid-feedback">Debe ingresar un correo válido.</div>
                            </div>
                            <div class="col-12">
                                <div class="form-check">
                                    <input id="leido_y_actualizado" name="leido_y_actualizado" class="form-check-input" type="checkbox" required>
                                    <label for="leido_y_actualizado" class="form-check-label">
                                        He leído y actualizado mi información con datos reales.
                                    </label>
                                    <div class="invalid-feedback">Debe aceptar las condiciones para continuar.</div>
                                </div>
                            </div>
                            @if (count($errors) > 0)
                                <div class="col-12 col-md-8 offset-md-2">
                                    <div class="alert alert-danger pb-0">
                                        <ul>
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            @endif

                            <div class="col-12 text-center">
                                <button type="submit" class="btn btn-primary">Guardar mis datos</button>
                            </div>
                            <div class="col-12">
                                <span class="text-danger">*</span> Campo obligatorio
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
{{-- Custom Imports --}}
@section('css')
    <style>
        #page-title,
        .breadcrumb {
            padding: 0;
            margin: 0;
        }
    </style>
@endsection
@section('js')
    <script>
        document.getElementById("content_header").classList.add('class', 'rounded-0');
        //document.getElementById("root").classList.add('class', 'sb--unite');
        document.getElementById('alumno_show').classList.add('class', 'active');
    </script>
@endsection
