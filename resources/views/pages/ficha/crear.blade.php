@extends('layouts.nifty3.app')
@section('pagetitle', 'Ficha socioeconómica')

{{-- Cabecera --}}
{{-- Titulo --}}
@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="#">Alumno</a></li>
            <li class="breadcrumb-item"><a href="{{ route('alumno.show', $alumno) }}">{{ $alumno->NombreCompleto }}</a></li>
            <li class="breadcrumb-item active"> <a href="{{ route('alumno.ficha_socioeconomica.create', [$alumno]) }}">Fichas
                    socioeconómicas</a> </li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Ficha socioeconómica</h1>
    <p class="lead">
        Registre su ficha socioeconómica aquí.
    </p>
@endsection

{{-- Content --}}
@section('content')
    <div class="card" id="ficha">
        {{-- Wizard body --}}
        <div class="card-body">
            {{-- Datos generales --}}
            <div id="datos-generales" class="row">
                <h3>Estudiante</h3>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="apellido_paterno" class="control-label">Apellido paterno</label>
                        <input type="text" class="form-control" id="apellido_paterno"
                            value="{{ ucfirst($alumno->ApellidoPaterno) }}" placeholder="Apellido paterno" readonly>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="apellido_materno" class="control-label">Apellido materno</label>
                        <input type="text" class="form-control" id="apellido_materno"
                            value="{{ ucfirst($alumno->ApellidoMaterno) }}" placeholder="Apellido materno" readonly>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="nombre" class="control-label">Nombre</label>
                        <input type="text" class="form-control" id="nombre" placeholder="Nombre"
                            value="{{ ucfirst($alumno->Nombre) }}" readonly>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="facultad" class="control-label">Facultad</label>
                        <input type="text" class="form-control" id="facultad"
                            value="{{ $alumno->escuelas->facultad->nombre }}" placeholder="Facultad" readonly>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="escuela" class="control-label">Escuela</label>
                        <input type="text" class="form-control" id="escuela" placeholder="Escuela"
                            value="{{ $alumno->escuelas->nombre }}" readonly>
                    </div>
                </div>
                @include('pages.ficha.create.datos_generales')
                @include('pages.ficha.create.datos_familia')
                @include('pages.ficha.create.situacion_economica')
                @include('pages.ficha.create.situacion_vivienda')
                @include('pages.ficha.create.situacion_salud')
                @include('pages.ficha.create.observaciones')

            </div>

            <!--Footer button-->
            <div class="card-footer text-center">
                <div class="box-inline">
                    <button type="submit" class="finish btn btn-primary btn-lg">
                        <i class="me-2 pli-save"></i>
                        Finalizar y guardar mi ficha socioeconómica
                    </button>
                </div>
            </div>
        </div>
    @endsection
    {{-- Custom Imports --}}
    @section('css')
    @endsection
    @section('js')
        <script src="{{ elixir('js/ficha.js') }}"></script>
    @endsection
