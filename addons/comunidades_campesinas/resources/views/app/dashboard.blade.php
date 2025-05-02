@extends('comunidades-campesinas::layouts.app')

@section('header')
    <div class="content__wrap">
        <h1 class="page-title mb-0 mt-2">Dashboard General</h1>
        <p class="lead">Resumen visual del estado académico de los alumnos ingresantes por comunidad campesina.</p>
    </div>
@endsection

@section('content')
    <div class="row g-4">

        <!-- KPI Cards -->
        <div class="col-md-3">
            <div class="card shadow-sm border-start border-success border-5">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <i class="pli-user fs-3 text-success me-3"></i>
                        <div>
                            <h6 class="mb-0">Total de Alumnos</h6>
                            <div class="fs-4 fw-bold">{{ $totalAlumnos }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-start border-danger border-5">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <i class="pli-spell-check fs-3 text-danger me-3"></i>
                        <div>
                            <h6 class="mb-0">% en Riesgo</h6>
                            <div class="fs-4 fw-bold">{{ number_format(($alumnosConAlertas / max(1, $totalAlumnos)) * 100, 1) }}%</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-start border-warning border-5">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <i class="pli-celsius fs-3 text-warning me-3"></i>
                        <div>
                            <h6 class="mb-0">Escuela más crítica</h6>
                            <div class="fw-bold">{{ $escuelaRiesgo ?? '—' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-start border-info border-5">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <i class="pli-map-marker fs-3 text-info me-3"></i>
                        <div>
                            <h6 class="mb-0">Comunidad más representada</h6>
                            <div class="fw-bold">{{ $comunidadTop ?? '—' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Accesos rápidos -->
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body d-flex flex-wrap gap-3 justify-content-center">
                    <a href="{{ route('comunidades-campesinas.escuelas.ingresantes') }}" class="btn btn-lg btn-outline-primary">
                        <i class="pli-bar-chart fs-5 me-1"></i> Reportes por Escuela
                    </a>
                    <a href="{{ route('comunidades-campesinas.alumnos.index') }}" class="btn btn-lg btn-outline-success">
                        <i class="pli-magnifi-glass fs-5 me-1"></i> Buscar Alumnos
                    </a>
                    <a href="{{ route('comunidades-campesinas.alertas.ppa-critico') }}" class="btn btn-lg btn-outline-danger">
                        <i class="pli-danger fs-5 me-1"></i> Ver Alertas
                    </a>
                </div>
            </div>
        </div>
        <!-- Gráfico: alumnos por escuela -->
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header">
                    Alumnos por Escuela
                </div>
                <div class="card-body">
                    <canvas id="grafico-escuelas" height="300"></canvas>
                </div>
            </div>
        </div>

        <!-- Gráfico: alertas (placeholder) -->
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header bg-danger text-white">
                    Alertas
                </div>
                <div class="card-body">
                    <canvas id="grafico-alertas" height="200"></canvas>
                </div>
            </div>
        </div>



    </div>
@endsection

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const porEscuela = {!! json_encode($porEscuela) !!};

            const labels = porEscuela.map(e => e.escuela);
            const data = porEscuela.map(e => e.total);

            new Chart(document.getElementById('grafico-escuelas'), {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Cantidad de Alumnos',
                        data: data,
                        backgroundColor: 'rgba(54, 162, 235, 0.7)',
                        borderColor: 'rgba(54, 162, 235, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    scales: {
                        x: {
                            beginAtZero: true
                        },
                        y: {
                            ticks: {
                                autoSkip: false
                            }
                        }
                    }
                }
            });

            new Chart(document.getElementById('grafico-alertas'), {
                type: 'bar',
                data: {
                    labels: ['R01', 'R02', 'R03', 'R04'],
                    datasets: [{
                        label: 'Ejemplo de alertas',
                        data: [12, 8, 15, 5],
                        backgroundColor: [
                            'rgba(255, 99, 132, 0.7)',
                            'rgba(255, 159, 64, 0.7)',
                            'rgba(255, 206, 86, 0.7)',
                            'rgba(75, 192, 192, 0.7)'
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        });
    </script>
@endsection
