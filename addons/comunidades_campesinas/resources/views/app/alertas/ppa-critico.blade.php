@extends('comunidades-campesinas::layouts.app')

@section('header')
    <div class="content__wrap">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Alertas académicas</a></li>
                <li class="breadcrumb-item active" aria-current="page">PPA Crítico</li>
            </ol>
        </nav>
        <h1 class="page-title mb-0 mt-2">Alumnos con PPS Crítico</h1>
        <p class="lead">
            Este reporte identifica a los alumnos con Promedio Ponderado Semestral (PPS) menor a 11 en el semestre seleccionado.
        </p>
    </div>
@endsection

@section('content')
<div class="row">
    <div class="col-12 mb-3">
        <form class="row g-3 align-items-center" id="form_semestre">
            <div class="col-12 col-sm-4 col-md-3">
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
    </div>

    <!-- Mini dashboard -->
    <div class="col-12 col-md-4">
        <div class="card text-bg-danger mb-3">
            <div class="card-body">
                <h5 class="card-title">Total en riesgo</h5>
                <p class="fs-3 fw-bold mb-0">{{ $total }}</p>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4">
        <div class="card text-bg-warning mb-3">
            <div class="card-body">
                <h5 class="card-title">Escuela más crítica</h5>
                <p class="fs-5 mb-0">{{ $escuela_top ?? '—' }}</p>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4">
        <div class="card text-bg-info mb-3">
            <div class="card-body">
                <h5 class="card-title">Semestre más afectada</h5>
                <p class="fs-5 mb-0">{{ $semestre_top ?? '—' }}</p>
            </div>
        </div>
    </div>

    <!-- Gráfico -->
    <div class="col-12 mb-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Distribución de alumnos con PPA crítico</h5>
                <canvas id="grafico-ppa" height="100"></canvas>
            </div>
        </div>
    </div>

    <!-- Tabla -->
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Detalle de alumnos</h5>
                <div class="table-responsive">
                    <table id="tabla-alumnos" class="table table-striped table-bordered table-hover align-middle text-nowrap">
                        <thead>
                            <tr>
                                <th>Código</th>
                                <th>Nombre</th>
                                <th>Escuela</th>
                                <th>Semestre</th>
                                <th class="text-end">PPA</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($alumnos as $a)
                                <tr>
                                    <td>{{ $a->codigo }}</td>
                                    <td>{{ $a->nombre }}</td>
                                    <td>{{ $a->escuela }}</td>
                                    <td>{{ $a->cohorte }}</td>
                                    <td class="text-end">{{ number_format($a->ppa, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    @if ($alumnos->isEmpty())
                        <div class="alert alert-warning mt-3">No se encontraron alumnos en riesgo para el semestre seleccionado.</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
    const agrupado = {!! json_encode($agrupado) !!};
    const labels = [...new Set(agrupado.map(d => d.escuela))];
    const cohortes = [...new Set(agrupado.map(d => d.cohorte))];

    const datasets = cohortes.map((cohorte, i) => {
        const color = ['#dc3545', '#ffc107', '#0dcaf0', '#198754'][i % 4];
        return {
            label: `Semestre ${cohorte}`,
            data: labels.map(esc => {
                const fila = agrupado.find(d => d.escuela === esc && d.cohorte === cohorte);
                return fila ? fila.cantidad : 0;
            }),
            backgroundColor: color
        }
    });

    new Chart(document.getElementById('grafico-ppa'), {
        type: 'bar',
        data: {
            labels: labels,
            datasets: datasets
        },
        options: {
            responsive: true,
            indexAxis: 'x',
            scales: {
                x: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Cantidad de Alumnos con PPA < 11'
                    }
                },
                y: {
                    title: {
                        display: true,
                        text: 'Escuela Profesional'
                    }
                }
            }
        }
    });

    $(document).ready(function () {
        new DataTable('#tabla-alumnos', {
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json',
            },
            buttons: ['copy', 'excelHtml5', 'pdf'],
            dom: 'lBfrtip',
        });
    });
</script>
@endsection
