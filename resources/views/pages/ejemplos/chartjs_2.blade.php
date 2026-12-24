@extends('layouts.nifty3.app')

@section('pagetitle', 'Ejemplo Chart.js 2.9.4')

@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Inicio</a></li>
            <li class="breadcrumb-item active" aria-current="page">Ejemplo Chart.js 2.9.4</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Ejemplo Chart.js 2.9.4</h1>
    <p class="lead mb-0">Página de demostración con la librería local Chart.js v2.9.4.</p>
@endsection

@section('content')
    <div class="row g-3">
        <div class="col-12">
            <div class="alert alert-light mb-0">
                <p class="mb-1">
                    Esta vista carga el archivo
                    <code>public/js/plugins/chart2.9.4.js</code>
                    y dibuja gráficos de barras y de líneas con datos de ejemplo.
                </p>
                <p class="mb-0">
                    Documentación:
                    <a href="https://www.chartjs.org/docs/2.9.4/" target="_blank" rel="noopener noreferrer">chartjs.org/docs/2.9.4</a>
                    ·
                    <a href="https://github.com/chartjs/Chart.js/releases/tag/v2.9.4" target="_blank" rel="noopener noreferrer">GitHub v2.9.4</a>
                </p>
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="card-title mb-0">Gráfico de barras</h5>
                </div>
                <div class="card-body">
                    <div class="chartjs-ejemplo-canvas">
                        <canvas id="graficoBarras" aria-label="Gráfico de barras de ejemplo"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="card-title mb-0">Gráfico de líneas</h5>
                </div>
                <div class="card-body">
                    <div class="chartjs-ejemplo-canvas">
                        <canvas id="graficoLineas" aria-label="Gráfico de líneas de ejemplo"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('css')
    <style>
        .chartjs-ejemplo-canvas {
            position: relative;
            height: 320px;
        }
    </style>
@endsection

@section('js')
    <script src="{{ asset('js/plugins/chart2.9.4.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const estilos = getComputedStyle(document.body);
            const mutedRgb = (estilos.getPropertyValue('--bs-muted-color-rgb') || '108, 117, 125').trim();
            const primary = (estilos.getPropertyValue('--bs-primary') || '#0d6efd').trim();
            const success = (estilos.getPropertyValue('--bs-success') || '#198754').trim();
            const info = (estilos.getPropertyValue('--bs-info') || '#0dcaf0').trim();
            const warning = (estilos.getPropertyValue('--bs-warning') || '#ffc107').trim();
            const danger = (estilos.getPropertyValue('--bs-danger') || '#dc3545').trim();
            const tickColor = 'rgb(' + mutedRgb + ')';
            const gridColor = 'rgba(' + mutedRgb + ', .15)';

            const opcionesComunes = {
                responsive: true,
                maintainAspectRatio: false,
                legend: {
                    labels: { fontColor: tickColor }
                },
                scales: {
                    yAxes: [{
                        ticks: {
                            beginAtZero: true,
                            fontColor: tickColor
                        },
                        gridLines: { color: gridColor }
                    }],
                    xAxes: [{
                        ticks: { fontColor: tickColor },
                        gridLines: { color: gridColor }
                    }]
                }
            };

            new Chart(document.getElementById('graficoBarras'), {
                type: 'bar',
                data: {
                    labels: ['Rojo', 'Azul', 'Amarillo', 'Verde', 'Morado', 'Naranja'],
                    datasets: [{
                        label: 'Cantidad',
                        data: [12, 19, 3, 5, 2, 3],
                        backgroundColor: [danger, primary, warning, success, '#6f42c1', '#fd7e14'],
                        borderWidth: 1
                    }]
                },
                options: opcionesComunes
            });

            new Chart(document.getElementById('graficoLineas'), {
                type: 'line',
                data: {
                    labels: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio'],
                    datasets: [
                        {
                            label: 'Matriculados',
                            data: [42, 48, 45, 52, 58, 61],
                            borderColor: primary,
                            backgroundColor: primary,
                            fill: false,
                            lineTension: 0.3
                        },
                        {
                            label: 'Aprobados',
                            data: [30, 34, 36, 40, 44, 49],
                            borderColor: success,
                            backgroundColor: success,
                            fill: false,
                            lineTension: 0.3
                        },
                        {
                            label: 'Observados',
                            data: [8, 7, 6, 5, 6, 4],
                            borderColor: info,
                            backgroundColor: info,
                            fill: false,
                            lineTension: 0.3
                        }
                    ]
                },
                options: opcionesComunes
            });
        });
    </script>
@endsection
