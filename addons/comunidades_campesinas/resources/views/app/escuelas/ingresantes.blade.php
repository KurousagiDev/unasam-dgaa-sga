@extends('comunidades-campesinas::layouts.app')

@section('header')
    <div class="content__wrap">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#/">{{ $tipo == 'resumen' ? 'Resumen general' : $escuela->nombre }}</a></li>
            </ol>
        </nav>
        <h1 class="page-title mb-0 mt-2">Alumnos Ingresantes por Escuela</h1>
        <p class="lead">
            Reporte de alumnos ingresantes que se encuentran en comunidades campesinas por escuela y cohorte.
        </p>
    </div>
@endsection

@section('content')
    <div class="row">
        <div class="col-12 col-sm-12 col-md-8">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Alumnos en comunidades campesinas por escuela</h5>
                    <p class="alert alert-info">
                        {{ $tipo === 'resumen'
                            ? 'Cantidad de alumnos ingresantes por cohorte y escuela en condición de pertenecer a una comunidad campesina.'
                            : 'Detalle de alumnos ingresantes en la escuela seleccionada con vínculo a comunidades campesinas.' }}
                    </p>


                    <form class="row g-3 align-items-center" id="form_semestre">

                        <div class="col-12 col-sm-3 col-md-3">
                            <div class="form-floating">
                                <select class="form-select" id="semestres" aria-label="Semestre" name="semestre"
                                        onchange="document.getElementById('form_semestre').submit();">
                                    @foreach ($semestres as $s)
                                        <option value="{{ $s->Semestre }}"
                                                {{ $s->Semestre === $semestre ? 'selected' : '' }}>
                                            {{ $s->Semestre }}
                                        </option>
                                    @endforeach
                                </select>
                                <label for="semestres">Semestre: </label>
                            </div>
                        </div>

                        <div class="col-12 col-sm-6 col-md-6">
                            <div class="form-floating">
                                <select class="form-select" id="escuela" aria-label="Escuela" name="escuela"
                                        onchange="document.getElementById('form_semestre').submit();">
                                    <option value="resumen">Resumen general</option>

                                    @foreach ($escuelas as $e)
                                        <option value="{{ $e->id }}" {{ $e->id === ($escuela ? $escuela->id : null) ? 'selected' : '' }}>
                                            {{ $e->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                                <label for="semestres">Escuelas: </label>
                            </div>
                        </div>
                    </form>
                    <hr>
                    <div class="row">
                        <div class="col-12">
                            <h5 class="card-title">Estudiantes</h5>
                        </div>

                        <div class="col-12 col-sm-10">
                            <div class="table-responsive">
                                @if ($tipo == 'resumen')
                                    <table id="tabla-ingresantes" class="table table-striped table-bordered table-hover align-middle text-nowrap">
                                        <thead>
                                            <tr>
                                                <th>Escuela Profesional</th>
                                                <th class="text-center">Cohorte</th>
                                                <th class="text-end text-wrap">Cantidad de Ingresantes</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($datos as $fila)
                                                <tr>
                                                    <td>{{ $fila->escuela }}</td>
                                                    <td class="text-center">{{ $fila->semestre_ingreso }}</td>
                                                    <td class="text-end">{{ $fila->cantidad }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                @endif
                                @if ($tipo == 'escuela')
                                    <table id="tabla-ingresantes" class="table table-striped table-bordered table-hover align-middle text-nowrap">

                                        <thead>
                                            <tr>
                                                <th>Código</th>
                                                <th>Apellidos y Nombres</th>
                                                <th>Comunidad</th>
                                                <th class="text-center">Semestre</th>
                                                <th>Observaciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($datos as $fila)
                                                <tr>
                                                    <td>{{ $fila->codigo }}</td>
                                                    <td>{{ $fila->nombre }}</td>
                                                    <td>{{ $fila->comunidad }}</td>
                                                    <td class="text-center">{{ $fila->semestre_ingreso }}</td>
                                                    <td class="text-wrap">{{ $fila->observaciones }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                @endif
                                @if (count($datos) == 0)
                                    <div class="alert alert-warning mt-3">No se encontraron registros para los filtros seleccionados.</div>
                                @endif

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if ($tipo == 'resumen')
            <div class="col-12 col-sm-12 col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Visualización de Ingresantes por Escuela</h5>
                        <canvas id="grafico-escuelas" height="1000"></canvas>

                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection

@section('js')
    <script>
        // Function to export data
        $(document).ready(function() {
            new DataTable('#tabla-ingresantes', {
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json',
                },
                buttons: [
                    'copy', 'excelHtml5', 'pdf'
                ],
                dom: 'lBfrtip',
            });
        });

        @if ($tipo == 'resumen')
            document.addEventListener('DOMContentLoaded', function () {
                  const ctx = document.getElementById('grafico-escuelas').getContext('2d');

                  const labels = {!! json_encode($datos->pluck('abreviacion')) !!};
                  const data = {!! json_encode($datos->pluck('cantidad')) !!};

                  // Paleta de colores (se repetirá si hay más de 5 escuelas)
                  const colors = [
                     'rgba(54, 162, 235, 0.7)',
                     'rgba(255, 99, 132, 0.7)',
                     'rgba(255, 206, 86, 0.7)',
                     'rgba(75, 192, 192, 0.7)',
                     'rgba(153, 102, 255, 0.7)',
                  ];

                  const borderColors = [
                     'rgba(54, 162, 235, 1)',
                     'rgba(255, 99, 132, 1)',
                     'rgba(255, 206, 86, 1)',
                     'rgba(75, 192, 192, 1)',
                     'rgba(153, 102, 255, 1)',
                  ];

                  const backgroundColor = data.map((_, i) => colors[i % colors.length]);
                  const borderColor = data.map((_, i) => borderColors[i % borderColors.length]);

                  const chart = new Chart(ctx, {
                     type: 'bar',
                     data: {
                        labels: labels,
                        datasets: [{
                              label: 'Cantidad de Ingresantes',
                              data: data,
                              backgroundColor: backgroundColor,
                              borderColor: borderColor,
                              borderWidth: 1
                        }]
                     },
                     options: {
                        indexAxis: 'y', // barras verticales
                        responsive: true,
                        scales: {
                              y: {
                                 beginAtZero: true,
                                 ticks: {
                                    precision: 0,
                                    stepSize: 1
                                 },
                                 title: {
                                    display: true,
                                    text: 'Cantidad de Alumnos'
                                 }
                              },
                              x: {
                                 title: {
                                    display: true,
                                    text: 'Escuela Profesional'
                                 }
                              }
                        },
                        plugins: {
                              legend: {
                                 display: false
                              },
                              tooltip: {
                                 callbacks: {
                                    label: function (context) {
                                          return ` ${context.parsed.y} ingresantes`;
                                    }
                                 }
                              }
                        }
                     }
                  });
            });
        @endif
    </script>
@endsection
