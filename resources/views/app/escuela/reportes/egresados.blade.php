@extends('layouts.nifty3.app')
@section('pagetitle', 'Estado de egreso - ' . $semestre . ' - ' . $escuela->nombre)

{{-- Titulo --}}
@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="#">Reportes</a></li>
            <li class="breadcrumb-item active" aria-current="page">Riesgo académico</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Egresados</h1>
    <p class="lead">
        Módulo para declarar la condición de egreso o titulación del estudiante.
    </p>
@endsection
@section('content')
    <div class="row g-3">
        <div class="col-12 col-md-10 offset-md-1">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Estado de egreso</h5>
                    <p class="alert alert-dark">
                        Herramienta de selección de la condición de egreso de cada estudiante que ha cumplido con aprobar los créditos requeridos en su plan curricular.
                    </p>
                    <form class="row g-3 align-items-center" id="form_semestre">
                        <div class="col-12 col-sm-3 col-md-3">
                            <div class="form-floating">
                                <select class="form-select" id="semestres" aria-label="Semestre" name="semestre"
                                    onchange="document.getElementById('form_semestre').submit();">
                                    @foreach ($semestres as $s)
                                        <option value="{{ $s->Semestre }}"
                                            {{ $s->Semestre === $semestre ? 'selected' : '' }}>
                                            {{ $s->nombre_completo }}
                                        </option>
                                    @endforeach
                                </select>
                                <label for="semestres">Semestre: </label>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6 col-md-6">
                            <div class="form-floating">
                                <select class="form-select" id="escuelas" aria-label="Escuela" name="escuela"
                                    onchange="document.getElementById('form_semestre').submit();">
                                    @foreach ($escuelas as $e)
                                        <option value="{{ $e->id }}" {{ $e->id === $escuela->id ? 'selected' : '' }}>
                                            {{ $e->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                                <label for="semestres">Escuelas: </label>
                            </div>
                        </div>
                    </form>

                    <hr>
                    <div class="row g-3">
                        <div class="col-6">

                        </div>
                        <div class="col-6 text-end">
                            <button class="btn btn-light" onclick="exportData()">Exportar</button>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            @if (count($egresados) > 0)
                            <table class="table table-bordered table-hover table-sm" id="tabla_datos"
                                style="font-size: 12px" data-page-length='10'>
                                    <thead>
                                        <tr>
                                            <th rowspan="2">Código</th>
                                            <th rowspan="2">Alumno</th>
                                            <th colspan="2" class="text-center">Creditos necesarios</th>
                                            <th colspan="2" class="text-center">Creditos aprobados</th>
                                            <th colspan="2" class="text-center">Promedios</th>
                                            <th class="text-center">Condición</th>
                                        </tr>
                                        <tr>
                                            <th class="text-center">Obligatorios</th>
                                            <th class="text-center">Electivos</th>
                                            <th class="text-center">Obligatorios</th>
                                            <th class="text-center">Electivos</th>
                                            <th class="text-center">Ponderado</th>
                                            <th class="text-center">Semestre</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($egresados as $egresado)
                                            <tr>
                                                <td>{{ $egresado->codigo }}</td>
                                                <td>{{ $egresado->nombre_completo }}</td>
                                                <td class="text-center">{{ $egresado->obligatorios_aprobados }}</td>
                                                <td class="text-center">{{ $egresado->electivos_aprobados }}</td>
                                                <td class="text-center">{{ $egresado->obligatorios_necesarios }}</td>
                                                <td class="text-center">{{ $egresado->electivos_necesarios }}</td>
                                                <td class="text-center">{{ $egresado->promedio_ponderado }}</td>
                                                <td class="text-center">{{ $egresado->promedio_semestre }}</td>
                                                <td class="text-center">
                                                    <select name="condicion" class="form-select">
                                                        <option value="1">Egresado</option>
                                                        <option value="2">Bachiller</option>
                                                        <option value="3">Titulado</option>
                                                    </select>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @else
                                <div class="alert alert-danger">
                                    <p>
                                        No se han encontrado alumnos egresados para este semestre.
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

{{-- Custom Imports --}}
@section('css')
    <link rel="stylesheet" href="{{ asset('css/plugins/datatables.css') }}">
@endsection
@section('js')

    <!-- DATATABLES -->
    <link
        href="https://cdn.datatables.net/v/bs5/jq-3.7.0/jszip-3.10.1/dt-1.13.6/b-2.4.1/b-colvis-2.4.1/b-html5-2.4.1/datatables.min.css"
        rel="stylesheet">
    <script
        src="https://cdn.datatables.net/v/bs5/jq-3.7.0/jszip-3.10.1/dt-1.13.6/b-2.4.1/b-colvis-2.4.1/b-html5-2.4.1/datatables.min.js">
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <script>
        // Function to export data
        function exportData() {
            new DataTable('#tabla_datos', {
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json',
                },
                buttons: [
                    'copy', 'excelHtml5', 'pdf'
                ],
                dom: 'lBfrtip',
            });
        }
    </script>
@endsection