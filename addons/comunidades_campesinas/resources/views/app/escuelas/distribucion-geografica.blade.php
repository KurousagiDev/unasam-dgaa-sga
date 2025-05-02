@extends('comunidades-campesinas::layouts.app')

@section('header')
    <div class="content__wrap">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#/">{{ $tipo == 'resumen' ? 'Resumen general' : $escuela->nombre }}</a></li>
            </ol>
        </nav>
        <h1 class="page-title mb-0 mt-2">Distribución Geográfica de Alumnos</h1>
        <p class="lead">
            Reporte de comunidades campesinas de procedencia de los alumnos ingresantes por cohorte y escuela.
        </p>
    </div>
@endsection

@section('content')
    <div class="row">
        <div class="col-12 col-sm-12 col-md-8">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Comunidades campesinas reportadas</h5>
                    <p class="alert alert-info">
                        {{ $tipo === 'resumen'
                            ? 'Cantidad de alumnos por comunidad campesina en la cohorte seleccionada (todas las escuelas).'
                            : 'Distribución por comunidad de alumnos en la escuela seleccionada.' }}
                    </p>

                    <form class="row g-3 align-items-center" id="form_semestre">
                        <div class="col-12 col-sm-3 col-md-3">
                            <div class="form-floating">
                                <select class="form-select" id="semestres" name="semestre"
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
                                <select class="form-select" id="escuela" name="escuela"
                                        onchange="document.getElementById('form_semestre').submit();">
                                    <option value="resumen">Resumen general</option>
                                    @foreach ($escuelas as $e)
                                        <option value="{{ $e->id }}"
                                                {{ $e->id === ($escuela->id ?? null) ? 'selected' : '' }}>
                                            {{ $e->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                                <label for="escuela">Escuela: </label>
                            </div>
                        </div>
                    </form>

                    <hr>

                    <div class="table-responsive">
                        <table id="tabla-distribucion" class="table table-striped table-bordered table-hover align-middle text-nowrap">
                            <thead>
                                <tr>
                                    <th>Comunidad Campesina</th>
                                    <th class="text-end">Cantidad de Alumnos</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($datos as $fila)
                                    <tr>
                                        <td>{{ $fila->comunidad }}</td>
                                        <td class="text-end">{{ $fila->cantidad }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        @if (count($datos) === 0)
                            <div class="alert alert-warning mt-3">No se encontraron registros para los filtros seleccionados.</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-12 col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Visualización por Comunidad</h5>
                    <canvas id="grafico-comunidades" height="{{ $datos->count() }}00"></canvas>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        $(document).ready(function() {
            new DataTable('#tabla-distribucion', {
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json',
                },
                buttons: ['copy', 'excelHtml5', 'pdf'],
                dom: 'lBfrtip',
            });
        });

        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('grafico-comunidades').getContext('2d');

            const labels = {!! json_encode($datos->pluck('comunidad')) !!};
            const data = {!! json_encode($datos->pluck('cantidad')) !!};

            const colors = [
                'rgba(255, 99, 132, 0.7)', 'rgba(54, 162, 235, 0.7)', 'rgba(255, 206, 86, 0.7)',
                'rgba(75, 192, 192, 0.7)', 'rgba(153, 102, 255, 0.7)'
            ];
            const borderColors = [
                'rgba(255, 99, 132, 1)', 'rgba(54, 162, 235, 1)', 'rgba(255, 206, 86, 1)',
                'rgba(75, 192, 192, 1)', 'rgba(153, 102, 255, 1)'
            ];

            const backgroundColor = data.map((_, i) => colors[i % colors.length]);
            const borderColor = data.map((_, i) => borderColors[i % borderColors.length]);

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Cantidad de Alumnos',
                        data: data,
                        backgroundColor: backgroundColor,
                        borderColor: borderColor,
                        borderWidth: 1
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    scales: {
                        x: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Cantidad'
                            }
                        },
                        y: {
                            title: {
                                display: true,
                                text: 'Comunidad'
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return ` ${context.parsed.x} alumnos`;
                                }
                            }
                        }
                    }
                }
            });
        });
    </script>
@endsection
