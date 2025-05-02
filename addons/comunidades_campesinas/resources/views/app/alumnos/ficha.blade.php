@extends('comunidades-campesinas::layouts.app')

@section('header')
    <div class="content__wrap py-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent p-0">
                <li class="breadcrumb-item"><a href="#" class="text-decoration-none">Seguimiento individual</a></li>
                <li class="breadcrumb-item active fw-semibold" aria-current="page">{{ $alumno->nombre }}</li>
            </ol>
        </nav>
        <h1 class="page-title mb-1 mt-3 display-6 fw-bold">Ficha Consolidada del Alumno</h1>
        <p class="lead text-muted">Resumen académico y estado actual del alumno proveniente de comunidad campesina.</p>
    </div>
@endsection

@section('content')
    <div class="row g-4">

        <!-- Datos personales -->
        <div class="col-12">
            <div class="card shadow-sm border-0 rounded-3 overflow-hidden">
                <div class="card-header bg-light d-flex align-items-center py-3">
                    <i class="bi bi-person-fill fs-5 me-2"></i>
                    <span class="fw-bold">Datos del Alumno</span>
                </div>
                <div class="card-body py-4">
                    <div class="row g-3">
                        <div class="col-md-4"><span class="fw-semibold text-secondary">Código:</span> <span
                                  class="ms-1 badge bg-light text-dark border">{{ $alumno->codigo }}</span></div>
                        <div class="col-md-8"><span class="fw-semibold text-secondary">Nombre:</span> <span class="ms-1 fw-bold">{{ $alumno->nombre }}</span></div>
                        <div class="col-md-4"><span class="fw-semibold text-secondary">Cohorte:</span> <span class="ms-1">{{ $alumno->cohorte }}</span></div>
                        <div class="col-md-8"><span class="fw-semibold text-secondary">Escuela:</span> <span class="ms-1">{{ $alumno->escuela }}</span></div>
                        <div class="col-md-12">
                            <span class="fw-semibold text-secondary">Comunidad:</span>
                            @if ($alumno->comunidad)
                                <span class="ms-1 badge bg-success bg-opacity-10 text-success">{{ $alumno->comunidad }}</span>
                            @else
                                <span class="ms-1 text-muted fst-italic">No asignada</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6">
            <div class="card shadow-sm">
                <div class="card-body" style="max-height: 200px;">
                    <h6 class="card-subtitle mb-3 text-muted">Evolución del Promedio</h6>
                    <canvas id="grafico-promedio" height="80"></canvas>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6">
            <div class="card shadow-sm">
                <div class="card-body" style="max-height: 200px;">
                    <h6 class="card-subtitle mb-3 text-muted">Créditos por Semestre</h6>
                    <canvas id="grafico-creditos" height="80"></canvas>
                </div>
            </div>
        </div>
        <!-- Historial académico -->
        <div class="col-12 col-md-6">
            <div class="card shadow-sm border-0 rounded-3 overflow-hidden">
                <div class="card-header bg-primary text-white d-flex align-items-center py-3">
                    <i class="bi bi-calendar-check fs-5 me-2"></i>
                    <span class="fw-bold">Historial Académico</span>
                </div>
                @if ($historial->isEmpty())
                    <div class="card-body p-4">
                        <div class="alert alert-info d-flex align-items-center mb-0">
                            <i class="bi bi-info-circle me-2"></i>
                            <div>No se han registrado datos académicos.</div>
                        </div>

                    </div>
                @else
                    <div class="table-responsive mt-4">
                        <table class="table table-hover table-bordered align-middle text-nowrap">
                            <thead class="table-light">
                                <tr>
                                    <th class="bg-light">Semestre</th>
                                    <th class="bg-light text-end">Promedio</th>
                                    <th class="bg-light text-end">Créditos</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($historial as $h)
                                    <tr>
                                        <td><span class="badge bg-secondary bg-opacity-10 text-secondary px-2">{{ $h->Semestre }}</span></td>
                                        <td class="text-end fw-semibold">{{ number_format($h->promedio, 2) }}</td>
                                        <td class="text-end">{{ $h->creditos }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <!-- Alertas activas -->
        <div class="col-12 col-md-6">
            <div class="card shadow-sm border-0 rounded-3 overflow-hidden">
                <div class="card-header bg-danger text-white d-flex align-items-center py-3">
                    <i class="bi bi-exclamation-triangle fs-5 me-2"></i>
                    <span class="fw-bold">Alertas Académicas Activas</span>
                </div>
                <div class="card-body p-4">
                    @if (empty($alertas))
                        <div class="alert alert-success d-flex align-items-center mb-0">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            <div>Sin alertas activas registradas.</div>
                        </div>
                    @else
                        <div class="list-group list-group-flush">
                            @foreach ($alertas as $alerta)
                                <div class="list-group-item list-group-item-action list-group-item-danger d-flex align-items-center px-3 py-3">
                                    <i class="bi bi-exclamation-circle-fill text-danger me-2"></i>
                                    <span>{{ $alerta }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

    </div>
@endsection

@section('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const historial = {!! json_encode($historial) !!};

            if (historial.length === 0) return;

            const labels = historial.map(h => h.Semestre);
            const promedios = historial.map(h => parseFloat(h.promedio));
            const creditos = historial.map(h => parseInt(h.creditos));

            new Chart(document.getElementById('grafico-promedio'), {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Promedio Ponderado',
                        data: promedios,
                        borderColor: 'rgba(13, 110, 253, 0.8)',
                        backgroundColor: 'rgba(13, 110, 253, 0.1)',
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true,
                        pointBackgroundColor: 'rgba(13, 110, 253, 1)',
                        pointRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: false,
                            suggestedMin: Math.min(...promedios) - 1,
                            suggestedMax: Math.max(...promedios) + 1
                        }
                    }
                }
            });

            new Chart(document.getElementById('grafico-creditos'), {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Créditos por Semestre',
                        data: creditos,
                        backgroundColor: 'rgba(253, 126, 20, 0.7)',
                        borderColor: 'rgba(253, 126, 20, 1)',
                        borderWidth: 1,
                        borderRadius: 5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                drawBorder: false
                            }
                        }
                    }
                }
            });
        });
    </script>
@endsection
