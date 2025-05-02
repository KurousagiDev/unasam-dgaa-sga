@extends('comunidades-campesinas::layouts.app')

@section('header')
    <div class="content__wrap">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Resumen general</a></li>
            </ol>
        </nav>
        <h1 class="page-title mb-0 mt-2">Rendimiento Académico Promedio</h1>
        <p class="lead">
            Reporte del promedio ponderado académico (PPA) por cohorte y número de ciclo.
        </p>
    </div>
@endsection

@section('content')
    <div class="row">
        <div class="col-12 col-sm-12 col-md-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Promedios por Escuela y Ciclo</h5>
                    <p class="alert alert-info">
                        Visualiza cómo varía el promedio académico por ciclo entre las distintas escuelas.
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
                        <table id="tabla-rendimiento" class="table table-striped table-bordered table-hover align-middle text-nowrap">
                            <thead>
                                <tr>
                                    <th>Escuela</th>
                                    <th>Ciclo</th>
                                    <th>Promedio Ponderado</th>
                                    <th>Cantidad de Alumnos</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($datos as $fila)
                                    <tr>
                                        <td>{{ $fila->escuela }}</td>
                                        <td class="text-center">{{ $fila->ciclo }}</td>
                                        <td class="text-end">{{ number_format($fila->ppa_promedio, 2) }}</td>
                                        <td class="text-end">{{ $fila->cantidad_alumnos }}</td>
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

        <div class="col-12 col-sm-12 col-md-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Evolución del Promedio por Ciclo</h5>
                    <canvas id="grafico-rendimiento" height="300"></canvas>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    $(document).ready(function () {
        new DataTable('#tabla-rendimiento', {
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json',
            },
            buttons: ['copy', 'excelHtml5', 'pdf'],
            dom: 'lBfrtip',
        });
    });

    document.addEventListener('DOMContentLoaded', function () {
        const raw = {!! json_encode($datos) !!};

        // Agrupar por escuela
        const agrupado = {};
        raw.forEach(d => {
            const escuela = d.escuela;
            if (!agrupado[escuela]) agrupado[escuela] = { ciclos: [], ppas: [] };
            agrupado[escuela].ciclos.push(d.ciclo);
            agrupado[escuela].ppas.push(parseFloat(d.ppa_promedio));
        });

        const colors = [
            'rgba(255, 99, 132, 0.7)', 'rgba(54, 162, 235, 0.7)', 'rgba(255, 206, 86, 0.7)',
            'rgba(75, 192, 192, 0.7)', 'rgba(153, 102, 255, 0.7)', 'rgba(255, 159, 64, 0.7)',
        ];

        const datasets = Object.keys(agrupado).map((key, i) => ({
            label: key,
            data: agrupado[key].ppas,
            borderColor: colors[i % colors.length],
            backgroundColor: colors[i % colors.length],
            tension: 0.4,
        }));

        const ctx = document.getElementById('grafico-rendimiento').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: [...new Set(raw.map(r => r.ciclo))].sort((a, b) => a - b),
                datasets: datasets
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        suggestedMax: 20,
                        title: { display: true, text: 'Promedio Ponderado' }
                    },
                    x: {
                        title: { display: true, text: 'Ciclo' }
                    }
                }
            }
        });
    });
</script>
@endsection
