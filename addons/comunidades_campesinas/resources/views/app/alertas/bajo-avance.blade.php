@extends('comunidades-campesinas::layouts.app')

@section('header')
    <div class="content__wrap">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Alertas académicas</a></li>
                <li class="breadcrumb-item active" aria-current="page">Avance bajo de créditos</li>
            </ol>
        </nav>
        <h1 class="page-title mb-0 mt-2">Estudiantes con Bajo Avance de Créditos</h1>
        <p class="lead">
            Este reporte muestra a los alumnos que no han alcanzado el 80% del avance esperado de créditos desde su cohorte hasta el semestre actual.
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
                                        {{ $s->Semestre === $semestreActual ? 'selected' : '' }}>
                                    {{ $s->Semestre }}
                                </option>
                            @endforeach
                        </select>
                        <label for="semestres">Semestre: </label>
                    </div>
                </div>
            </form>
        </div>

        <!-- Gráfico -->
        <div class="col-12 mb-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Cantidad de alumnos con avance bajo</h5>
                    <canvas id="grafico-avance" height="100"></canvas>
                </div>
            </div>
        </div>

        <!-- Tabla -->
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Detalle por alumno</h5>
                    <div class="table-responsive">
                        <table id="tabla-avance" class="table table-striped table-bordered table-hover align-middle text-nowrap">
                            <thead>
                                <tr>
                                    <th>Código</th>
                                    <th>Nombre</th>
                                    <th>Escuela</th>
                                    <th>Cohorte</th>
                                    <th class="text-end">Créditos Aprobados</th>
                                    <th class="text-end">% Avance respecto a los semestres esperados</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($alumnosEnRiesgo as $a)
                                    <tr>
                                        <td>{{ $a->codigo }}</td>
                                        <td>{{ $a->nombre }}</td>
                                        <td>{{ $a->escuela }}</td>
                                        <td>{{ $a->cohorte }}</td>
                                        <td class="text-end">{{ $a->creditos_aprobados }}</td>
                                        <td class="text-end">{{ $a->avance }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        @if (count($alumnosEnRiesgo) === 0)
                            <div class="alert alert-warning mt-3">No se encontraron alumnos con avance bajo de créditos.</div>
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

        const labels = agrupado.map(e => e.escuela);
        const data = agrupado.map(e => e.cantidad);

        new Chart(document.getElementById('grafico-avance'), {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Cantidad de alumnos con avance < 80%',
                    data: data,
                    backgroundColor: 'rgba(255, 159, 64, 0.7)',
                    borderColor: 'rgba(255, 159, 64, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                indexAxis: 'x',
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
                            text: 'Escuela Profesional'
                        }
                    }
                }
            }
        });

        $(document).ready(function() {
            new DataTable('#tabla-avance', {
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json',
                },
                buttons: ['copy', 'excelHtml5', 'pdf'],
                dom: 'lBfrtip',
            });
        });
    </script>
@endsection
