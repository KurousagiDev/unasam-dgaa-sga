@extends('comunidades-campesinas::layouts.app')

@section('header')
    <div class="content__wrap">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Resumen general</a></li>
            </ol>
        </nav>
        <h1 class="page-title mb-0 mt-2">Alertas Académicas</h1>
        <p class="lead">
            Alumnos en condición de riesgo académico por cohorte y escuela.
        </p>
    </div>
@endsection

@section('content')
    <div class="row">
        <div class="col-12 col-sm-12 col-md-8">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Resumen de alertas por escuela</h5>
                    <p class="alert alert-info">
                        Este reporte identifica a los alumnos de comunidades campesinas que presentan condiciones de riesgo académico, agrupadas por escuela
                        profesional. Se consideran las siguientes alertas:
                    <ul>
                        <li><strong>PPA Bajo</strong> (Promedio Ponderado Académico menor a 11), </li>
                        <li><strong>Sin Matrícula</strong> (sin registros en el semestre actual), y </li>
                        <li><strong>Créditos Bajos</strong> (acumulado menor a 50 créditos). Estas alertas permiten priorizar intervenciones académicas o de apoyo
                            institucional.</li>


                    </ul>
                    </p>


                    <form class="row g-3 align-items-center" id="form_semestre">
                        <div class="col-12 col-sm-4 col-md-4">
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
                    </form>

                    <hr>

                    <div class="table-responsive">
                        <table id="tabla-alertas" class="table table-striped table-bordered table-hover align-middle text-nowrap">
                            <thead>
                                <tr>
                                    <th>Escuela</th>
                                    <th>Cohorte</th>
                                    <th class="text-end">PPA Bajo</th>
                                    <th class="text-end">Sin Matrícula</th>
                                    <th class="text-end">Créditos Bajos</th>
                                    <th class="text-end">Total Alumnos con Alerta</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($datos as $fila)
                                    <tr>
                                        <td>{{ $fila->escuela }}</td>
                                        <td class="text-center">{{ $fila->cohorte }}</td>
                                        <td class="text-end">{{ $fila->ppa_bajo }}</td>
                                        <td class="text-end">{{ $fila->sin_matricula }}</td>
                                        <td class="text-end">{{ $fila->creditos_bajos }}</td>
                                        <td class="text-end">{{ $fila->total }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        @if ($datos->isEmpty())
                            <div class="alert alert-warning mt-3">No se encontraron registros para el semestre seleccionado.</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-12 col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Distribución de Alertas</h5>
                    <canvas id="grafico-alertas" height="{{ $datos->count() * 50 }}"></canvas>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        $(document).ready(function() {
            new DataTable('#tabla-alertas', {
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json',
                },
                buttons: ['copy', 'excelHtml5', 'pdf'],
                dom: 'lBfrtip',
            });
        });

        document.addEventListener('DOMContentLoaded', function() {
            const raw = {!! json_encode($datos) !!};

            const labels = raw.map(e => e.abreviacion);
            const ppa = raw.map(e => e.ppa_bajo);
            const sinMatricula = raw.map(e => e.sin_matricula);
            const creditos = raw.map(e => e.creditos_bajos);

            const ctx = document.getElementById('grafico-alertas').getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                            label: 'PPA Bajo',
                            data: ppa,
                            backgroundColor: 'rgba(255, 99, 132, 0.7)',
                            borderColor: 'rgba(255, 99, 132, 1)',
                            borderWidth: 1
                        },
                        {
                            label: 'Sin Matrícula',
                            data: sinMatricula,
                            backgroundColor: 'rgba(255, 206, 86, 0.7)',
                            borderColor: 'rgba(255, 206, 86, 1)',
                            borderWidth: 1
                        },
                        {
                            label: 'Créditos Bajos',
                            data: creditos,
                            backgroundColor: 'rgba(54, 162, 235, 0.7)',
                            borderColor: 'rgba(54, 162, 235, 1)',
                            borderWidth: 1
                        },
                    ]
                },
                options: {
                    responsive: true,
                    indexAxis: 'y',
                    scales: {
                        x: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Cantidad de Alumnos'
                            }
                        },
                        y: {
                            title: {
                                display: true,
                                text: 'Escuela'
                            }
                        }
                    }
                }
            });
        });
    </script>
@endsection
