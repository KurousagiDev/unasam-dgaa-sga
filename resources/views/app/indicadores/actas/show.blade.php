@extends('layouts.nifty3.app')
@section('pagetitle', 'Indicadores de actas ' . $semestre)

@php
    $base = $indicadores->cursos_programados > 0 ? $indicadores->cursos_programados : 1;
    $pctValidadas = round(100 * $indicadores->actas_validadas / $base, 2);
    $pctTransferidas = round(100 * $indicadores->actas_transferidas / $base, 2);
    $pctFormulas = round(100 * $indicadores->formulas / $base, 2);
    $pctSilabos = round(100 * $indicadores->silabos / $base, 2);
    $pendientesValidar = max(0, $indicadores->cursos_programados - $indicadores->actas_validadas);
    $sinActa = max(0, $indicadores->cursos_programados - $indicadores->actas_transferidas);
    $sinFormula = max(0, $indicadores->cursos_programados - $indicadores->formulas);
    $sinSilabo = max(0, $indicadores->cursos_programados - $indicadores->silabos);
@endphp

@section('title')
    <div class="d-md-flex align-items-start">
        <div class="me-auto">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Inicio</a></li>
                    <li class="breadcrumb-item">Actas</li>
                    <li class="breadcrumb-item active" aria-current="page">Indicadores</li>
                </ol>
            </nav>
            <h1 class="page-title mb-0 mt-2">Indicadores de actas</h1>
            <p class="lead mb-0">Cobertura de actas, fórmulas y sílabos · Semestre {{ $semestre }}</p>
        </div>
        <div class="align-self-center pt-3 pt-md-0 d-flex flex-wrap gap-2 align-items-end">
            <div>
                <label for="semestre" class="form-label mb-1">Semestre</label>
                <select class="form-select" id="semestre" aria-label="Semestre"
                        onchange="window.location.href = '/indicadores/actas/' + encodeURIComponent(this.value);">
                    @if (!$semestres->contains('Semestre', $semestre))
                        <option value="{{ $semestre }}" selected>{{ $semestre }}</option>
                    @endif
                    @foreach ($semestres as $item)
                        <option value="{{ $item->Semestre }}" {{ (string) $item->Semestre === (string) $semestre ? 'selected' : '' }}>
                            {{ $item->nombre_completo }}
                        </option>
                    @endforeach
                </select>
            </div>
            <a href="/actas/create?semestre={{ $semestre }}" target="_blank" class="btn btn-info">
                <i class="psi-dolphin me-2 fs-5"></i>
                Ver actas
            </a>
        </div>
    </div>
@endsection

@section('css')
    <style>
        .kpi-indicador .kpi-valor {
            font-size: 1.75rem;
            font-weight: 700;
            line-height: 1.2;
        }

        .chartjs-indicador-canvas {
            position: relative;
            height: 300px;
        }

        .chartjs-dona-canvas {
            height: 340px;
        }

        .dona-resumen {
            font-size: 1.05rem;
        }

        .dona-resumen-num {
            font-size: 1.35rem;
            font-weight: 700;
            color: var(--bs-body-color);
        }

        #semestre {
            min-width: 9rem;
        }
    </style>
@endsection

@section('content')
    <div class="row g-3">
       

        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="card-title mb-0">Estado de validación</h5>
                </div>
                <div class="card-body">
                    <div class="chartjs-indicador-canvas chartjs-dona-canvas">
                        <canvas id="graficoValidacion" aria-label="Distribución de preactas validadas y pendientes"></canvas>
                    </div>
                    <p class="text-center text-muted mb-0 mt-2 dona-resumen">
                        <span class="dona-resumen-num">{{ $indicadores->actas_validadas }}</span>
                        validadas de
                        <span class="dona-resumen-num">{{ $indicadores->cursos_programados }}</span>
                        cursos
                    </p>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="card-title mb-0">Cobertura por recurso</h5>
                </div>
                <div class="card-body">
                    <div class="chartjs-indicador-canvas">
                        <canvas id="graficoCobertura" aria-label="Cobertura de actas, fórmulas, sílabos y validación"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl">
            <div class="card kpi-indicador h-100">
                <div class="card-body">
                    <p class="text-muted small text-uppercase fw-semibold mb-1">Cursos programados</p>
                    <div class="kpi-valor">{{ $indicadores->cursos_programados }}</div>
                    <p class="text-muted small mb-0">Base del semestre</p>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl">
            <div class="card kpi-indicador h-100">
                <div class="card-body">
                    <p class="text-muted small text-uppercase fw-semibold mb-1">Actas transferidas</p>
                    <div class="kpi-valor">{{ $indicadores->actas_transferidas }}</div>
                    <p class="text-muted small mb-2">{{ $pctTransferidas }}% · {{ $sinActa }} pendientes</p>
                    <div class="progress" role="progressbar" aria-valuenow="{{ $pctTransferidas }}" aria-valuemin="0" aria-valuemax="100">
                        <div class="progress-bar bg-info" style="width: {{ $pctTransferidas }}%"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl">
            <div class="card kpi-indicador h-100">
                <div class="card-body">
                    <p class="text-muted small text-uppercase fw-semibold mb-1">Preactas validadas</p>
                    <div class="kpi-valor">{{ $indicadores->actas_validadas }}</div>
                    <p class="text-muted small mb-2">{{ $pctValidadas }}% · {{ $pendientesValidar }} pendientes</p>
                    <div class="progress" role="progressbar" aria-valuenow="{{ $pctValidadas }}" aria-valuemin="0" aria-valuemax="100">
                        <div class="progress-bar bg-success" style="width: {{ $pctValidadas }}%"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl">
            <div class="card kpi-indicador h-100">
                <div class="card-body">
                    <p class="text-muted small text-uppercase fw-semibold mb-1">Fórmulas registradas</p>
                    <div class="kpi-valor">{{ $indicadores->formulas }}</div>
                    <p class="text-muted small mb-2">{{ $pctFormulas }}% · {{ $sinFormula }} pendientes</p>
                    <div class="progress" role="progressbar" aria-valuenow="{{ $pctFormulas }}" aria-valuemin="0" aria-valuemax="100">
                        <div class="progress-bar bg-primary" style="width: {{ $pctFormulas }}%"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl">
            <div class="card kpi-indicador h-100">
                <div class="card-body">
                    <p class="text-muted small text-uppercase fw-semibold mb-1">Sílabos subidos</p>
                    <div class="kpi-valor">{{ $indicadores->silabos }}</div>
                    <p class="text-muted small mb-2">{{ $pctSilabos }}% · {{ $sinSilabo }} pendientes</p>
                    <div class="progress" role="progressbar" aria-valuenow="{{ $pctSilabos }}" aria-valuemin="0" aria-valuemax="100">
                        <div class="progress-bar bg-warning" style="width: {{ $pctSilabos }}%"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Detalle de cobertura</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm align-middle mb-0">
                            <thead class="table-light">
                            <tr>
                                <th>Recurso</th>
                                <th class="text-center">Registrados</th>
                                <th class="text-center">Pendientes</th>
                                <th class="text-center">Cobertura</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td>Actas transferidas</td>
                                <td class="text-center">{{ $indicadores->actas_transferidas }}</td>
                                <td class="text-center">{{ $sinActa }}</td>
                                <td class="text-center">{{ $pctTransferidas }}%</td>
                            </tr>
                            <tr>
                                <td>Preactas validadas</td>
                                <td class="text-center">{{ $indicadores->actas_validadas }}</td>
                                <td class="text-center">{{ $pendientesValidar }}</td>
                                <td class="text-center">{{ $pctValidadas }}%</td>
                            </tr>
                            <tr>
                                <td>Fórmulas registradas</td>
                                <td class="text-center">{{ $indicadores->formulas }}</td>
                                <td class="text-center">{{ $sinFormula }}</td>
                                <td class="text-center">{{ $pctFormulas }}%</td>
                            </tr>
                            <tr>
                                <td>Sílabos subidos</td>
                                <td class="text-center">{{ $indicadores->silabos }}</td>
                                <td class="text-center">{{ $sinSilabo }}</td>
                                <td class="text-center">{{ $pctSilabos }}%</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script src="{{ asset('js/plugins/chart.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const estilos = getComputedStyle(document.body);
            const mutedRgb = (estilos.getPropertyValue('--bs-muted-color-rgb') || '108, 117, 125').trim();
            const success = (estilos.getPropertyValue('--bs-success') || '#198754').trim();
            const warning = (estilos.getPropertyValue('--bs-warning') || '#ffc107').trim();
            const info = (estilos.getPropertyValue('--bs-info') || '#0dcaf0').trim();
            const tickColor = 'rgb(' + mutedRgb + ')';
            const gridColor = 'rgba(' + mutedRgb + ', .15)';
            const pendienteColor = 'rgba(' + mutedRgb + ', .35)';
            const bodyColor = (estilos.getPropertyValue('--bs-body-color') || '#75868f').trim();
            const fuenteGrafico = 'Poppins, sans-serif';

            const cursos = {{ (int) $indicadores->cursos_programados }};
            const validadas = {{ (int) $indicadores->actas_validadas }};
            const pendientesValidar = {{ (int) $pendientesValidar }};
            const pctValidadas = cursos > 0 ? ((validadas / cursos) * 100).toFixed(1) : '0.0';

            const centroDona = {
                id: 'centroDona',
                afterDraw: function (chart) {
                    const area = chart.chartArea;
                    if (!area) {
                        return;
                    }
                    const ctx = chart.ctx;
                    const x = (area.left + area.right) / 2;
                    const y = (area.top + area.bottom) / 2;
                    ctx.save();
                    ctx.textAlign = 'center';
                    ctx.textBaseline = 'middle';
                    ctx.fillStyle = bodyColor;
                    ctx.font = '700 32px ' + fuenteGrafico;
                    ctx.fillText(pctValidadas + '%', x, y - 12);
                    ctx.fillStyle = tickColor;
                    ctx.font = '600 16px ' + fuenteGrafico;
                    ctx.fillText(validadas + ' / ' + cursos, x, y + 18);
                    ctx.restore();
                }
            };

            new Chart(document.getElementById('graficoValidacion'), {
                type: 'doughnut',
                data: {
                    labels: ['Validadas', 'Pendientes'],
                    datasets: [{
                        data: [validadas, pendientesValidar],
                        backgroundColor: [success, pendienteColor],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '68%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                color: tickColor,
                                font: { size: 16, weight: '600', family: fuenteGrafico },
                                boxWidth: 18,
                                boxHeight: 18,
                                padding: 18,
                                generateLabels: function (chart) {
                                    const dataset = chart.data.datasets[0];
                                    return chart.data.labels.map(function (label, i) {
                                        return {
                                            text: label + '  ' + dataset.data[i],
                                            fillStyle: dataset.backgroundColor[i],
                                            strokeStyle: dataset.backgroundColor[i],
                                            lineWidth: 0,
                                            hidden: false,
                                            index: i
                                        };
                                    });
                                }
                            }
                        },
                        tooltip: {
                            titleFont: { size: 15, family: fuenteGrafico },
                            bodyFont: { size: 15, weight: '600', family: fuenteGrafico },
                            callbacks: {
                                label: function (context) {
                                    const valor = context.parsed;
                                    const pct = cursos > 0 ? ((valor / cursos) * 100).toFixed(1) : '0.0';
                                    return context.label + ': ' + valor + ' (' + pct + '%)';
                                }
                            }
                        }
                    }
                },
                plugins: [centroDona]
            });

            new Chart(document.getElementById('graficoCobertura'), {
                type: 'bar',
                data: {
                    labels: ['Actas transferidas', 'Preactas validadas', 'Fórmulas registradas', 'Sílabos subidos'],
                    datasets: [
                        {
                            label: 'Registrados',
                            data: [
                                {{ (int) $indicadores->actas_transferidas }},
                                {{ (int) $indicadores->actas_validadas }},
                                {{ (int) $indicadores->formulas }},
                                {{ (int) $indicadores->silabos }}
                            ],
                            backgroundColor: info,
                            borderWidth: 0
                        },
                        {
                            label: 'Pendientes',
                            data: [
                                {{ (int) $sinActa }},
                                {{ (int) $pendientesValidar }},
                                {{ (int) $sinFormula }},
                                {{ (int) $sinSilabo }}
                            ],
                            backgroundColor: pendienteColor,
                            borderWidth: 0
                        }
                    ]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { color: tickColor }
                        }
                    },
                    scales: {
                        x: {
                            stacked: true,
                            beginAtZero: true,
                            max: cursos > 0 ? cursos : 1,
                            ticks: { color: tickColor, precision: 0 },
                            grid: { color: gridColor }
                        },
                        y: {
                            stacked: true,
                            ticks: { color: tickColor },
                            grid: { display: false }
                        }
                    }
                }
            });
        });
    </script>
@endsection
