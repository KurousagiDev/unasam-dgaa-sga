@extends('layouts.nifty3.app')
@section('pagetitle', 'Reporte general de egresados - ' . $semestre)


{{-- Titulo --}}
@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="#">Reportes</a></li>
            <li class="breadcrumb-item active" aria-current="page">Egresados</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Egresados</h1>
    <p class="lead">
        Módulo de reporte de egresados.
    </p>
@endsection

{{-- Content --}}
@section('content')
    <div class="row g-3">
        <div class="col-12 col-md-10 offset-md-1">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Egresados</h5>
                    <p class="alert alert-dark">
                        Este módulo está diseñado para proporcionar una herramienta eficiente que permita listar y exportar
                        egresados en un formato predefinido, facilitando el acceso y gestión de la información de manera
                        estructurada y conforme a los requerimientos institucionales.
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
                        <div class="col-12 table-responsive">
                            <table class="table table-bordered table-hover table-sm" id="tabla_datos"
                                style="font-size: 12px" data-page-length='10'>
                                <thead>
                                    <tr>
                                        <th>N°</th>
                                        <th>Tipo Documento</th>
                                        <th>Número Documento</th>
                                        <th>Apellido Paterno</th>
                                        <th>Apellido Materno</th>
                                        <th>Nombres</th>
                                        <th>Sexo</th>
                                        <th>Fecha Nacimiento</th>
                                        <th>Discapacidad</th>
                                        <th>Tipo Discapacidad</th>
                                        <th>Semestre</th>
                                        <th>Local</th>
                                        <th>Escuela</th>
                                        <th>Promedio Ponderado</th>
                                        <th>Periodo Lectivo Ingreso</th>
                                        <th>Primer Periodo Matrícula</th>
                                        <th>Correo Institucional</th>
                                        <th>Correo Personal</th>
                                        <th>Teléfono</th>
                                        <th>Celular</th>
                                        <th>Código</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($egresados as $key => $egresado)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td class="text-center">DNI</td>
                                            <td class="text-center">{{ $egresado->numero_documento }}</td>
                                            <td>{{ $egresado->apellido_paterno }}</td>
                                            <td>{{ $egresado->apellido_materno }}</td>
                                            <td>{{ $egresado->nombres }}</td>
                                            <td class="text-center">{{ $egresado->sexo }}</td>
                                            <td class="text-center">{{ $egresado->fecha_nacimiento }}</td>
                                            <td class="text-center">NO</td>
                                            <td></td>
                                            <td class="text-center">{{ $semestre }}</td>
                                            <td class="text-center">{{ $egresado->local }}</td>
                                            <td class="text-center">{{ $egresado->escuela }}</td>
                                            <td class="text-center">{{ $egresado->ponderado }}</td>
                                            <td class="text-center">{{ $egresado->periodo_lectivo_ingreso }}</td>
                                            <td class="text-center">{{ $egresado->primer_periodo_matricula }}</td>
                                            <td>{{ $egresado->correo_institucional }}</td>
                                            <td>{{ $egresado->correo_personal }}</td>
                                            <td class="text-center">{{ $egresado->telefono }}</td>
                                            <td class="text-center">{{ $egresado->celular }}</td>
                                            <td class="text-center">{{ $egresado->código }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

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
