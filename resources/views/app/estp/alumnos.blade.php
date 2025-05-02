@extends('layouts.nifty3.app')
@section('pagetitle', 'Reporte general de alumnos - ' . $semestre)

{{-- Titulo --}}
@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="#">Reportes</a></li>
            <li class="breadcrumb-item active" aria-current="page">Alumnos</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Alumnos</h1>
    <p class="lead">
        Módulo de reporte de alumnos matriculados en el semestre seleccionado.
    </p>
@endsection

{{-- Content --}}
@section('content')
    <div class="row g-3">
        <div class="col-12 col-md-10 offset-md-1">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Alumnos</h5>
                    <p class="alert alert-dark">
                        Este módulo está diseñado para proporcionar una herramienta eficiente que permita listar y exportar
                        alumnos matriculados en un formato predefinido, facilitando la gestión de la información académica.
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
                        <div class="col-6"></div>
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
                                        <th>Escala Pago</th>
                                        <th>Promedio Ponderado</th>
                                        <th>Periodo Lectivo Ingreso</th>
                                        <th>Primer Periodo Matrícula</th>
                                        <th>Movilidad</th>
                                        <th>Etnia</th>
                                        <th>Correo Institucional</th>
                                        <th>Correo Personal</th>
                                        <th>Teléfono</th>
                                        <th>Celular</th>
                                        <th>Modalidad Estudios</th>
                                        <th>Créditos Totales</th>
                                        <th>Créditos en Currícula</th>
                                        <th>Código</th>
                                        <th>¿Validado?</th>
                                    </tr>
                                </thead>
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
    <link
        href="https://cdn.datatables.net/v/bs5/jq-3.7.0/jszip-3.10.1/dt-1.13.6/b-2.4.1/b-colvis-2.4.1/b-html5-2.4.1/datatables.min.css"
        rel="stylesheet">
@endsection
@section('js')

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> <!-- Asegurar jQuery -->
    <!-- DATATABLES -->

    <script
        src="https://cdn.datatables.net/v/bs5/jq-3.7.0/jszip-3.10.1/dt-1.13.6/b-2.4.1/b-colvis-2.4.1/b-html5-2.4.1/datatables.min.js">
    </script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <script>
        $(document).ready(function() {
            $.ajax({
                url: "/api/estp/alumnos/{{ $semestre }}",
                type: "GET",
                dataType: "json",
                success: function(data) {

                    new DataTable('#tabla_datos', {
                        data: data, // Cargar todos los datos
                        language: {
                            url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json',
                        },
                        buttons: [
                            'copy', 'excelHtml5', 'pdf'
                        ],
                        dom: 'lBfrtip',
                        columns: [
                          /*  'id', 'tipo_documento', 'numero_documento', 'apellido_paterno',
                            'apellido_materno', 'nombres', 'sexo', 'fecha_nacimiento',
                            'discapacidad', 'tipo_discapacidad', 'semestre', 'local',
                            'escuela', 'escala_pago', 'ponderado',
                            'periodo_lectivo_ingreso', 'primer_periodo_matricula',
                            'movilidad', 'etnia', 'correo_institucional', 'correo_personal',
                            'telefono', 'celular', 'modalidad_estudios', 'creditos_total',
                            'creditos_en_curricula', 'codigo'*/
                             { data: 'id' },
                             { data: 'tipo_documento' },
                             { data: 'numero_documento' },
                             { data: 'apellido_paterno' },
                             { data: 'apellido_materno' },
                             { data: 'nombres' },
                             { data: 'sexo' },
                             { data: 'fecha_nacimiento' },
                             { data: 'discapacidad' },
                             { data: 'tipo_discapacidad' },
                             { data: 'semestre' },
                             { data: 'local' },
                             { data: 'escuela' },
                             { data: 'escala_pago' },
                             { data: 'ponderado' },
                             { data: 'periodo_lectivo_ingreso' },
                             { data: 'primer_periodo_matricula' },
                             { data: 'movilidad' },
                             { data: 'etnia' },
                             { data: 'correo_institucional' },
                             { data: 'correo_personal' },
                             { data: 'telefono' },
                             { data: 'celular' },
                             { data: 'modalidad_estudios' },
                             { data: 'creditos_total' },
                             { data: 'creditos_en_curricula' },
                             { data: 'codigo' },
                             { data: 'esta_validado' }
                        ]
                    });
                },
                error: function(xhr, status, error) {
                    console.error("Error loading data: ", error);
                }
            });
        });
    </script>
@endsection
