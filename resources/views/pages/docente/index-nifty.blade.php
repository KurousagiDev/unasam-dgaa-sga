@extends('layouts.nifty3.app')
@section('pagetitle', 'Legajos docentes')
{{-- Titulo --}}
@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="#">Reportes</a></li>
            <li class="breadcrumb-item active" aria-current="page">Legajos docentes</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Legajos docentes</h1>
    <p class="lead">
        Registro digital de legajos de profesores
    </p>
@endsection
{{-- Content --}}
@section('content')
    <div class="row g-3">
        <div class="col-12 col-md-10 offset-md-1">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Legajos docentes</h5>
                    <p class="alert alert-dark">
                        Módulo de gestión para organizar y acceder a los legajos completos de los docentes, facilitando la
                        administración de su información profesional.
                    </p>
                    <form class="row g-3 align-items-center" id="form_semestre">
                        <div class="col-12 col-sm-4">
                            <div class="form-floating">
                                <select class="form-select" id="semestres" aria-label="Semestre" name="semestre"
                                    onchange="document.getElementById('form_semestre').submit();">
                                    @foreach ($semestres as $semestre2)
                                        <option value="{{ $semestre2->semestre }}"
                                            {{ $semestre2->semestre == $semestre ? 'selected' : '' }}>
                                            {{ $semestre2->semestre }}
                                        </option>
                                    @endforeach
                                </select>
                                <label for="semestres">Semestre: </label>
                                <input type="hidden" name="nifty" value="1">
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
                            <table class="table table-bordered table-hover table-sm" id="tabla_datos">
                                <thead>
                                    <tr>
                                        <th>Apellidos y nombres</th>
                                        <th>Dni</th>
                                        <th>Departamento Académico</th>
                                        <th>Email</th>
                                        <th>Celular</th>
                                        <th width="10%">Control</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($fichas as $ficha)
                                        <tr style="page-break-inside: avoid">
                                            <td>
                                                <a href="/trabajador/{{ $ficha->trabajador }}" target="_blank">{{ $ficha->apellido_paterno }}
                                                    {{ $ficha->apellido_materno }} {{ $ficha->nombres }}</a>
                                            </td>
                                            <td>{{ $ficha->dni }}</td>
                                            <td>{{ $ficha->departamento ? $ficha->departamento->nombre : 'No registrado' }}
                                            </td>
                                            <td>{{ $ficha->email }}</td>
                                            <td>{{ $ficha->celular }}</td>
                                            <td class="text-center">
                                                <a href="{{ route('trabajador.docente.show', [$ficha->trabajador, 'docente' => $ficha]) }}"
                                                    target="_blank" style="white-space: nowrap;"
                                                    class="btn btn-outline-primary btn-xs">
                                                    Ver legajo
                                                </a>
                                            </td>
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
