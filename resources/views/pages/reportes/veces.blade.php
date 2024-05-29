@extends('layouts.nifty3.app')
@section('pagetitle', 'Riesgo académico - ' . $semestre . ' - ' . $escuela->nombre)


{{-- Titulo --}}
@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="#">Reportes</a></li>
            <li class="breadcrumb-item active" aria-current="page">Riesgo académico</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Riesgo académico</h1>
    <p class="lead">
        Módulo de alerta para estudiantes con tres o más desaprobaciones en un mismo curso.
    </p>
@endsection
@section('content')
    <div class="row g-3">
        <div class="col-12 col-md-10 offset-md-1">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Riesgo académico</h5>
                    <p class="alert alert-dark">
                        Herramienta de detección de riesgo académico para identificar y asistir a alumnos que han
                        desaprobado el mismo curso tres veces o más, promoviendo estrategias de apoyo y mejora.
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
                            <table class="table table-bordered table-hover table-sm" id="tabla_datos"
                                style="font-size: 12px" data-page-length='10'>
                                <thead>
                                    <tr>
                                        <th width="5%">N°</th>
                                        <th>Código</th>
                                        <th>Apellidos y Nombres</th>
                                        <th>Curso</th>
                                        <th>Docente</th>
                                        <th>Veces</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($alumnos as $key => $a)
                                        <tr>
                                            <td class="text-center">{{ $key + 1 }}</td>
                                            <td class="text-center">{{ $a->codigo }}</td>
                                            <td>{{ $a->nombre_completo }}</td>
                                            <td>
                                                <h6 class="mb-1">{{ $a->curso->nombre }}</h6>
                                                <small>{{ $a->curso->codigo }}</small>
                                            </td>
                                            <td>{{ $a->docente }}</td>
                                            <td class="text-center">
                                                @if ($a->veces == 3)
                                                    {{ $a->veces }}
                                                @else
                                                    <span class="text-danger">{{ $a->veces }}</span>
                                                @endif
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