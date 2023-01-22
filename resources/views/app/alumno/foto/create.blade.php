@extends('layouts.nifty3.app')
@section('pagetitle', 'Lista de sílabos - ' . $alumno->NombreCompleto)

{{-- Cabecera --}}
@section('title')
    <div class="d-md-flex">
        <div class="me-auto">
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="#">Alumno</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('alumno.show', $alumno) }}">{{ $alumno->NombreCompleto }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Fotografía</li>
                </ol>
            </nav>
            <!-- END : Breadcrumb -->
            <h1 class="page-title mb-0 mt-2">Fotografía personal</h1>
            <p class="lead">
                Suba y maneje su fotografía personal para el SGA y trámites como la obtención del carnet universitario.
            </p>
        </div>

    </div>

@endsection

{{-- Contenido --}}
@section('content')
    <div class="row">
        <div class="col-12 col-md-8">
            <div class="card" id="app">
                <div class="card-body">
                    <h5 class="card-title">Subir foto</h5>

                    <div class="row">
                        <div class="col-12 col-md-4 text-center">
                            <img src="/res/fotos/{{ $alumno->alumno }}.jpg?{{rand(1,1000)}}"
                                 onerror="{{ 'this.src="' . asset('images/av' . ($alumno->Varon ? '1' : '6') . '.png' . '"') }}"
                                 class="ui-draggable" id="image" width="240" height="280">
                        </div>
                        <div class="col-12 col-md-8">
                            <form id="dni-dropzone" action="{{ route('alumno.foto.store', $alumno) }}"
                                  class="dropzone dz-clickable">
                                {{ csrf_field() }}

                                <div class="dz-default dz-message">
                                    <div class="dz-icon">
                                        <i class="ti-cloud-up icon-5x"></i>
                                    </div>
                                    <div>
                                        <span class="dz-text">Arrastre el archivo para subir</span>

                                        <p class="text-sm text-muted">o haga click para seleccionarlo manualmente</p>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>


                </div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card" id="app">

                <div class="card-body">
                    <h3 class="panel-title">Especificaciones</h3>

                    <div class="alert alert-light">
                        Para que su fotografía sea aceptada para el carnet universitario la imagen debe cumplir con las siguientes especificaciones:
                    </div>

                    <div class="list-group list-group-borderless">
                        <div class="list-group-item active">
                            <h5 class="mb-0">Requisitos</h5>
                        </div>
                        <a class="list-group-item" href="#">Imagen a color con fondo blanco</a>
                        <a class="list-group-item" href="#">Tomada de frente</a>
                        <a class="list-group-item" href="#">No se permiten fotos con gafas o lentes de
                            color oscuro (a excepción de los invidentes)</a>
                        <a class="list-group-item" href="#">No se permiten fotos con gorra.</a>
                        <a class="list-group-item" href="#">La imagen debe enfocarse en el rostro del
                            estudiante a partir de los hombros.</a>
                        <a class="list-group-item" href="#">No mostrar medio cuerpo.</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

{{-- Custom Imports --}}
@section('css')
    <link href="https://unpkg.com/dropzone@6.0.0-beta.1/dist/dropzone.css" rel="stylesheet" type="text/css" />
@endsection
@section('js')
    <script src="https://unpkg.com/dropzone@6.0.0-beta.1/dist/dropzone-min.js"></script>
    <script>
        Dropzone.options.dniDropzone = {
          
            complete: function() {
               location.reload();
            },
        }
        Dropzone.discover();
    </script>
@endsection
