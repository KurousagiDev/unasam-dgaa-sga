@extends('layouts.nifty3.app')
@section('pagetitle', 'Predicción prematrícula - ' . $semestre . ' - ' . $escuela->nombre)

{{-- Titulo --}}
@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="#">Reportes</a></li>
            <li class="breadcrumb-item active" aria-current="page">Predicción prematrícula</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Predicción prematrícula</h1>
    <p class="lead">
        Módulo de predicción de prematrícula por escuela y semestre.
    </p>
@endsection

{{-- Content --}}
@section('content')
    <div class="row g-3">
        <div class="col-12 col-md-10 offset-md-1">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Predicción prematrícula</h5>
                    <p class="alert alert-dark">
                        Seleccione escuela y semestre para consultar la predicción de prematrícula.
                    </p>
                    <form class="row g-3 align-items-center" id="form_prediccion" method="GET"
                        action="{{ route('escuela.prediccion_prematricula.index') }}">
                        <div class="col-12 col-sm-3 col-md-3">
                            <div class="form-floating">
                                <select class="form-select" id="semestres" aria-label="Semestre" name="semestre"
                                    onchange="document.getElementById('form_prediccion').submit();">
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
                        <div class="col-12 col-sm-5 col-md-5">
                            <div class="form-floating">
                                <select class="form-select" id="escuelas" aria-label="Escuela" name="escuela"
                                    onchange="document.getElementById('form_prediccion').submit();">
                                    @foreach ($escuelas as $e)
                                        <option value="{{ $e->id }}" {{ $e->id == $escuela->id ? 'selected' : '' }}>
                                            {{ $e->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                                <label for="escuelas">Escuela: </label>
                            </div>
                        </div>
                        <div class="col-12 col-sm-4 col-md-4">
                            <div class="form-floating">
                                <select class="form-select" id="perfil" name="perfil" aria-label="Perfil"
                                    onchange="document.getElementById('form_prediccion').submit();">
                                    <option value="realista" {{ (isset($perfil) && $perfil === 'realista') ? 'selected' : '' }}>Realista</option>
                                    <option value="conservador" {{ (isset($perfil) && $perfil === 'conservador') ? 'selected' : '' }}>Conservador</option>
                                    <option value="pesimista" {{ (isset($perfil) && $perfil === 'pesimista') ? 'selected' : '' }}>Pesimista</option>
                                </select>
                                <label for="perfil">Perfil predicción</label>
                            </div>
                        </div>
                    </form>

                    <hr>
                    @if (session('status'))
                        <div class="alert alert-{{ session('alert') }} mt-3" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if ($datos->isEmpty())
                        <p class="text-muted">No hay datos para el semestre seleccionado.</p>
                    @else
                        <ul class="nav nav-tabs mb-3" id="prediccionTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="tab-docentes" data-bs-toggle="tab" data-bs-target="#pane-docentes"
                                    type="button" role="tab" aria-controls="pane-docentes" aria-selected="true">Docentes</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="tab-nombrados" data-bs-toggle="tab" data-bs-target="#pane-nombrados"
                                    type="button" role="tab" aria-controls="pane-nombrados" aria-selected="false">Nombrados</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="tab-contratados" data-bs-toggle="tab" data-bs-target="#pane-contratados"
                                    type="button" role="tab" aria-controls="pane-contratados" aria-selected="false">Contratados</button>
                            </li>
                        </ul>
                        <div class="tab-content" id="prediccionTabsContent">
                            {{-- Tab Docentes --}}
                            <div class="tab-pane fade show active" id="pane-docentes" role="tabpanel" aria-labelledby="tab-docentes">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover table-sm align-middle">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Departamento</th>
                                                @foreach ($columnasSemestre as $sem)
                                                    @php $bloque = $datos->first()->{$sem}; $esPrediccion = $bloque->prediccion; @endphp
                                                    <th class="text-center">{{ $sem }}@if($esPrediccion) <span class="badge bg-info" title="Pronóstico">P</span> @endif</th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($datos as $fila)
                                                <tr>
                                                    <td>{{ $fila->departamento }}</td>
                                                    @foreach ($columnasSemestre as $sem)
                                                        @php
                                                            $b = $fila->{$sem};
                                                            $v = is_numeric($b->docentes) ? (float)$b->docentes : 0;
                                                            if ($b->prediccion) { $v = $v * $factorPerfil; }
                                                        @endphp
                                                        <td class="text-center">{{ $b->prediccion ? round($v, 0) : (is_numeric($fila->{$sem}->docentes) ? round($fila->{$sem}->docentes, 0) : $fila->{$sem}->docentes) }}</td>
                                                    @endforeach
                                                </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot class="table-secondary">
                                            <tr class="fw-bold">
                                                <td>Total</td>
                                                @foreach ($columnasSemestre as $sem)
                                                    @php
                                                        $suma = 0;
                                                        $bFirst = $datos->first()->{$sem};
                                                        foreach ($datos as $f) {
                                                            $v = is_numeric($f->{$sem}->docentes) ? (float)$f->{$sem}->docentes : 0;
                                                            $suma += $bFirst->prediccion ? ($v * $factorPerfil) : $v;
                                                        }
                                                    @endphp
                                                    <td class="text-center">{{ $bFirst->prediccion ? round($suma, 0) : round($suma, 0) }}</td>
                                                @endforeach
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                                <ul class="nav nav-tabs mt-3" id="chartTabs-docentes" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active" id="chart-tab-resumen-docentes" data-bs-toggle="tab" data-bs-target="#chart-pane-resumen-docentes" type="button" role="tab">Resumen</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="chart-tab-detalle-docentes" data-bs-toggle="tab" data-bs-target="#chart-pane-detalle-docentes" type="button" role="tab">Por departamento</button>
                                    </li>
                                </ul>
                                <div class="tab-content border border-top-0 p-3 bg-white">
                                    <div class="tab-pane fade show active" id="chart-pane-resumen-docentes" role="tabpanel">
                                        <div class="chart-container" style="position: relative; height: 260px;">
                                            <canvas id="chart-docentes"></canvas>
                                        </div>
                                        <div class="small text-muted mt-1"><span class="badge bg-secondary me-2">Dato real</span><span class="badge bg-info">Pronóstico</span></div>
                                    </div>
                                    <div class="tab-pane fade" id="chart-pane-detalle-docentes" role="tabpanel">
                                        <div class="chart-container" style="position: relative; height: 480px;">
                                            <canvas id="chart-line-docentes"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{-- Tab Nombrados --}}
                            <div class="tab-pane fade" id="pane-nombrados" role="tabpanel" aria-labelledby="tab-nombrados">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover table-sm align-middle">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Departamento</th>
                                                @foreach ($columnasSemestre as $sem)
                                                    @php $bloque = $datos->first()->{$sem}; $esPrediccion = $bloque->prediccion; @endphp
                                                    <th class="text-center">{{ $sem }}@if($esPrediccion) <span class="badge bg-info" title="Pronóstico">P</span> @endif</th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($datos as $fila)
                                                <tr>
                                                    <td>{{ $fila->departamento }}</td>
                                                    @foreach ($columnasSemestre as $sem)
                                                        @php
                                                            $b = $fila->{$sem};
                                                            $v = is_numeric($b->nombrados) ? (float)$b->nombrados : 0;
                                                            if ($b->prediccion) { $v = $v * $factorPerfil; }
                                                        @endphp
                                                        <td class="text-center">{{ $b->prediccion ? round($v, 0) : (is_numeric($fila->{$sem}->nombrados) ? round($fila->{$sem}->nombrados, 0) : $fila->{$sem}->nombrados) }}</td>
                                                    @endforeach
                                                </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot class="table-secondary">
                                            <tr class="fw-bold">
                                                <td>Total</td>
                                                @foreach ($columnasSemestre as $sem)
                                                    @php
                                                        $suma = 0;
                                                        $bFirst = $datos->first()->{$sem};
                                                        foreach ($datos as $f) {
                                                            $v = is_numeric($f->{$sem}->nombrados) ? (float)$f->{$sem}->nombrados : 0;
                                                            $suma += $bFirst->prediccion ? ($v * $factorPerfil) : $v;
                                                        }
                                                    @endphp
                                                    <td class="text-center">{{ round($suma, 0) }}</td>
                                                @endforeach
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                                <ul class="nav nav-tabs mt-3" id="chartTabs-nombrados" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active" id="chart-tab-resumen-nombrados" data-bs-toggle="tab" data-bs-target="#chart-pane-resumen-nombrados" type="button" role="tab">Resumen</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="chart-tab-detalle-nombrados" data-bs-toggle="tab" data-bs-target="#chart-pane-detalle-nombrados" type="button" role="tab">Por departamento</button>
                                    </li>
                                </ul>
                                <div class="tab-content border border-top-0 p-3 bg-white">
                                    <div class="tab-pane fade show active" id="chart-pane-resumen-nombrados" role="tabpanel">
                                        <div class="chart-container" style="position: relative; height: 260px;">
                                            <canvas id="chart-nombrados"></canvas>
                                        </div>
                                        <div class="small text-muted mt-1"><span class="badge bg-secondary me-2">Dato real</span><span class="badge bg-info">Pronóstico</span></div>
                                    </div>
                                    <div class="tab-pane fade" id="chart-pane-detalle-nombrados" role="tabpanel">
                                        <div class="chart-container" style="position: relative; height: 480px;">
                                            <canvas id="chart-line-nombrados"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{-- Tab Contratados --}}
                            <div class="tab-pane fade" id="pane-contratados" role="tabpanel" aria-labelledby="tab-contratados">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover table-sm align-middle">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Departamento</th>
                                                @foreach ($columnasSemestre as $sem)
                                                    @php $bloque = $datos->first()->{$sem}; $esPrediccion = $bloque->prediccion; @endphp
                                                    <th class="text-center">{{ $sem }}@if($esPrediccion) <span class="badge bg-info" title="Pronóstico">P</span> @endif</th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($datos as $fila)
                                                <tr>
                                                    <td>{{ $fila->departamento }}</td>
                                                    @foreach ($columnasSemestre as $sem)
                                                        @php
                                                            $b = $fila->{$sem};
                                                            $v = is_numeric($b->contratados) ? (float)$b->contratados : 0;
                                                            if ($b->prediccion) { $v = $v * $factorPerfil; }
                                                        @endphp
                                                        <td class="text-center">{{ $b->prediccion ? round($v, 0) : (is_numeric($fila->{$sem}->contratados) ? round($fila->{$sem}->contratados, 0) : $fila->{$sem}->contratados) }}</td>
                                                    @endforeach
                                                </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot class="table-secondary">
                                            <tr class="fw-bold">
                                                <td>Total</td>
                                                @foreach ($columnasSemestre as $sem)
                                                    @php
                                                        $suma = 0;
                                                        $bFirst = $datos->first()->{$sem};
                                                        foreach ($datos as $f) {
                                                            $v = is_numeric($f->{$sem}->contratados) ? (float)$f->{$sem}->contratados : 0;
                                                            $suma += $bFirst->prediccion ? round(($v * $factorPerfil), 0) : $v;
                                                        }
                                                    @endphp
                                                    <td class="text-center">{{ round($suma, 0) }}</td>
                                                @endforeach
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                                <ul class="nav nav-tabs mt-3" id="chartTabs-contratados" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active" id="chart-tab-resumen-contratados" data-bs-toggle="tab" data-bs-target="#chart-pane-resumen-contratados" type="button" role="tab">Resumen</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="chart-tab-detalle-contratados" data-bs-toggle="tab" data-bs-target="#chart-pane-detalle-contratados" type="button" role="tab">Por departamento</button>
                                    </li>
                                </ul>
                                <div class="tab-content border border-top-0 p-3 bg-white">
                                    <div class="tab-pane fade show active" id="chart-pane-resumen-contratados" role="tabpanel">
                                        <div class="chart-container" style="position: relative; height: 260px;">
                                            <canvas id="chart-contratados"></canvas>
                                        </div>
                                        <div class="small text-muted mt-1"><span class="badge bg-secondary me-2">Dato real</span><span class="badge bg-info">Pronóstico</span></div>
                                    </div>
                                    <div class="tab-pane fade" id="chart-pane-detalle-contratados" role="tabpanel">
                                        <div class="chart-container" style="position: relative; height: 480px;">
                                            <canvas id="chart-line-contratados"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @php
                            $chartLabels = $columnasSemestre;
                            $chartPrediccion = [];
                            $chartDocentes = [];
                            $chartNombrados = [];
                            $chartContratados = [];
                            foreach ($columnasSemestre as $sem) {
                                $bFirst = $datos->first()->{$sem};
                                $chartPrediccion[] = $bFirst->prediccion ? true : false;
                                $sD = $sN = $sC = 0;
                                foreach ($datos as $f) {
                                    $v = is_numeric($f->{$sem}->docentes) ? (float)$f->{$sem}->docentes : 0;
                                    $sD += $bFirst->prediccion ? ($v * $factorPerfil) : $v;
                                    $v = is_numeric($f->{$sem}->nombrados) ? (float)$f->{$sem}->nombrados : 0;
                                    $sN += $bFirst->prediccion ? ($v * $factorPerfil) : $v;
                                    $v = is_numeric($f->{$sem}->contratados) ? (float)$f->{$sem}->contratados : 0;
                                    $sC += $bFirst->prediccion ? ($v * $factorPerfil) : $v;
                                }
                                $chartDocentes[] = round($sD, 0);
                                $chartNombrados[] = round($sN, 0);
                                $chartContratados[] = round($sC, 0);
                            }
                            $chartDepartamentos = [];
                            foreach ($datos as $fila) {
                                $docentes = []; $nombrados = []; $contratados = [];
                                foreach ($columnasSemestre as $sem) {
                                    $b = $fila->{$sem};
                                    $vd = is_numeric($b->docentes) ? (float)$b->docentes : 0;
                                    $vn = is_numeric($b->nombrados) ? (float)$b->nombrados : 0;
                                    $vc = is_numeric($b->contratados) ? (float)$b->contratados : 0;
                                    if ($b->prediccion) { $vd *= $factorPerfil; $vn *= $factorPerfil; $vc *= $factorPerfil; }
                                    $docentes[] = round($vd, 0);
                                    $nombrados[] = round($vn, 0);
                                    $contratados[] = round($vc, 0);
                                }
                                $chartDepartamentos[] = [
                                    'nombre' => $fila->departamento,
                                    'docentes' => $docentes,
                                    'nombrados' => $nombrados,
                                    'contratados' => $contratados
                                ];
                            }
                        @endphp
                        <script>
                            window.prediccionChartData = {
                                labels: {!! json_encode($chartLabels) !!},
                                prediccion: {!! json_encode($chartPrediccion) !!},
                                docentes: {!! json_encode($chartDocentes) !!},
                                nombrados: {!! json_encode($chartNombrados) !!},
                                contratados: {!! json_encode($chartContratados) !!},
                                departamentos: {!! json_encode($chartDepartamentos) !!}
                            };
                        </script>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
@section('css')
    <style>
        td,
        th {
            vertical-align: middle !important;
        }
    </style>
@endsection
@section('js')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
    <script>

        function crearGraficoPrediccion(canvasId, datos, label) {
            if (typeof window.prediccionChartData === 'undefined') return;
            var d = window.prediccionChartData;
            var colores = d.prediccion.map(function(esPred) {
                return esPred ? 'rgba(13, 202, 240, 0.85)' : 'rgba(108, 117, 125, 0.7)';
            });
            var bordes = d.prediccion.map(function(esPred) {
                return esPred ? 'rgba(13, 202, 240, 1)' : 'rgba(108, 117, 125, 1)';
            });
            var ctx = document.getElementById(canvasId);
            if (!ctx) return;
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: d.labels,
                    datasets: [{
                        label: label,
                        data: datos,
                        backgroundColor: colores,
                        borderColor: bordes,
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                afterLabel: function(context) {
                                    return d.prediccion[context.dataIndex] ? ' (Pronóstico)' : ' (Dato real)';
                                }
                            }
                        }
                    },
                    scales: {
                        y: { beginAtZero: true, ticks: { stepSize: 1 } }
                    }
                }
            });
        }

        function crearGraficoLineasDepartamentos(canvasId, metricKey, label) {
            if (typeof window.prediccionChartData === 'undefined' || !window.prediccionChartData.departamentos) return;
            var d = window.prediccionChartData;
            var coloresLineas = ['rgb(102, 126, 234)', 'rgb(118, 75, 162)', 'rgb(237, 100, 166)', 'rgb(255, 154, 158)', 'rgb(87, 167, 115)', 'rgb(155, 93, 229)', 'rgb(246, 229, 141)', 'rgb(78, 205, 196)'];
            var datasets = d.departamentos.map(function(dept, i) {
                var color = coloresLineas[i % coloresLineas.length];
                var pointBg = d.prediccion.map(function(esPred) {
                    return esPred ? 'rgba(13, 202, 240, 1)' : color;
                });
                var pointRadius = d.prediccion.map(function(esPred) {
                    return esPred ? 6 : 3;
                });
                return {
                    label: dept.nombre,
                    data: dept[metricKey],
                    borderColor: color,
                    backgroundColor: color,
                    fill: false,
                    tension: 0.2,
                    pointBackgroundColor: pointBg,
                    pointBorderColor: pointBg,
                    pointRadius: pointRadius,
                    pointHoverRadius: 8
                };
            });
            var ctx = document.getElementById(canvasId);
            if (!ctx) return;
            new Chart(ctx, {
                type: 'line',
                data: { labels: d.labels, datasets: datasets },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: { position: 'top' },
                        tooltip: {
                            callbacks: {
                                afterLabel: function(context) {
                                    return d.prediccion[context.dataIndex] ? ' (Pronóstico)' : ' (Dato real)';
                                }
                            }
                        }
                    },
                    scales: {
                        y: { beginAtZero: true, ticks: { stepSize: 1 } }
                    }
                }
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            var el = document.getElementById('prediccion_prematricula');
            if (el) el.className = 'active';
            if (typeof window.prediccionChartData !== 'undefined') {
                var d = window.prediccionChartData;
                crearGraficoPrediccion('chart-docentes', d.docentes, 'Docentes');
                crearGraficoPrediccion('chart-nombrados', d.nombrados, 'Nombrados');
                crearGraficoPrediccion('chart-contratados', d.contratados, 'Contratados');
                crearGraficoLineasDepartamentos('chart-line-docentes', 'docentes', 'Docentes');
                crearGraficoLineasDepartamentos('chart-line-nombrados', 'nombrados', 'Nombrados');
                crearGraficoLineasDepartamentos('chart-line-contratados', 'contratados', 'Contratados');
            }
        });
    </script>
@endsection
