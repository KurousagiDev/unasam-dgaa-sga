@extends('integracion::layouts.app')
@section('pagetitle', 'Integración API - Seguimiento al Egresado')
{{-- Titulo --}}
@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('integracion.egresados.index') }}">Egresados</a></li>
            <li class="breadcrumb-item active" aria-current="page">Inicio</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Listado general de estudiantes con constancia de egreso</h1>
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
                            <h3 class="card-title">Ficha de datos del estudiante</h3>
                            <p>Datos obtenidos desde el Sistema de admisión pregrado</p>
                        </div>
                        <ul class="list-group">
                            @foreach ($inscripcion as $key => $dato)
                                @if (!!$dato)
                                    <li class="list-group-item">
                                        <div class="col-12">
                                            <h5 class="mb-0">{{ $key }}</h5>
                                        </div>
                                        <div class="col-12">
                                            <p class="mb-0">{{ $dato }}</p>
                                        </div>
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script>
        $(document).ready(function() {
            $('#tabla_datos').DataTable({
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json',
                },
                buttons: [
                    'copy', 'excelHtml5', 'pdf'
                ],
                dom: 'lBfrtip',
            });
        });
    </script>
@endsection
