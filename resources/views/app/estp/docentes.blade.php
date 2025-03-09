@extends('layouts.nifty3.app')
@section('pagetitle', 'Reporte general de docentes - ' . $semestre)

{{-- Titulo --}}
@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="#">Reportes</a></li>
            <li class="breadcrumb-item active" aria-current="page">Docentes</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Docentes</h1>
    <p class="lead">
        Módulo de reporte de docentes registrados en el semestre seleccionado.
    </p>
@endsection

{{-- Content --}}
@section('content')
    <div class="row g-3">
        <div class="col-12 col-md-10 offset-md-1">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Docentes</h5>
                    <p class="alert alert-dark">
                        Este módulo está diseñado para proporcionar una herramienta eficiente que permita listar y exportar
                        docentes en un formato predefinido, facilitando la gestión de la información académica.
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
                                        <th>Género</th>
                                        <th>Fecha Nacimiento</th>
                                        <th>Periodo</th>
                                        <th>Tipo Dependencia</th>
                                        <th>Departamento</th>
                                        <th>Facultad</th>
                                        <th>Escuela</th>
                                        <th>Personal Académico</th>
                                        <th>Cargo</th>
                                        <th>Grado Alcanzado</th>
                                        <th>Descripción Grado</th>
                                        <th>Universidad Título</th>
                                        <th>País Título</th>
                                        <th>Condición</th>
                                        <th>Categoría</th>
                                        <th>Dedicación</th>
                                        <th>Es Investigador</th>
                                        <th>Es Docente Pregrado</th>
                                        <th>Es Docente Posgrado</th>
                                        <th>Horas Carga</th>
                                        <th>Horas Otros</th>
                                        <th>Horas Semanales</th>
                                        <th>Fecha Ingreso UNASAM</th>
                                        <th>Identidad Étnica</th>
                                        <th>Correo Institucional</th>
                                        <th>Correo Personal</th>
                                        <th>Teléfono</th>
                                        <th>Celular</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($docentes as $key => $docente)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td class="text-center">DNI</td>
                                            <td class="text-center">{{ $docente->NumeroDocumento }}</td>
                                            <td>{{ $docente->apellido_paterno }}</td>
                                            <td>{{ $docente->apellido_materno }}</td>
                                            <td>{{ $docente->nombres }}</td>
                                            <td class="text-center">{{ $docente->Genero }}</td>
                                            <td class="text-center">{{ $docente->FechaNacimiento }}</td>
                                            <td class="text-center">{{ $semestre }}</td>
                                            <td class="text-center">FACULTAD</td>
                                            <td class="text-center">{{ $docente->Departamento }}</td>
                                            <td class="text-center">{{ $docente->Facultad }}</td>
                                            <td></td>
                                            <td class="text-center">DOCENTE</td>
                                            <td class="text-center">{{ $docente->Cargo }}</td>
                                            <td class="text-center">{{ $docente->GradoAlcanzado }}</td>
                                            <td class="text-center">{{ $docente->DescripcionGrado }}</td>
                                            <td class="text-center">{{ $docente->universidad_titulo }}</td>
                                            <td class="text-center">{{ $docente->pais_titulo }}</td>
                                            <td class="text-center">{{ $docente->Condicion }}</td>
                                            <td class="text-center">{{ $docente->Categoria }}</td>
                                            <td class="text-center">{{ $docente->Dedicacion }}</td>
                                            <td class="text-center">{{ $docente->es_investigador }}</td>
                                            <td class="text-center">SI</td>
                                            <td class="text-center">NO</td>
                                            <td class="text-center">{{ $docente->horas_carga }}</td>
                                            <td class="text-center">{{ $docente->horas_otros }}</td>
                                            <td class="text-center">40</td>
                                            <td class="text-center">{{ $docente->fecha_ingreso_unasam }}</td>
                                            <td class="text-center">OTROS</td>
                                            <td>{{ $docente->correo_institucional }}</td>
                                            <td>{{ $docente->email }}</td>
                                            <td class="text-center">{{ $docente->Telefono }}</td>
                                            <td class="text-center">{{ $docente->Celular }}</td>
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
