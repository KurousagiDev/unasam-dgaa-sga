@extends('comunidades-campesinas::layouts.app')

@section('header')
    <div class="content__wrap">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Alertas académicas</a></li>
                <li class="breadcrumb-item active" aria-current="page">Reprobación mayor al 50%</li>
            </ol>
        </nav>
        <h1 class="page-title mb-0 mt-2">Estudiantes con Reprobación Alta</h1>
        <p class="lead">
            Este reporte muestra a los alumnos que en al menos un semestre académico desaprobaron más del 50% de sus cursos matriculados.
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
                    <h5 class="card-title">Cantidad de alumnos con reprobación alta</h5>
                    <canvas id="grafico-reprobacion" height="100"></canvas>
                </div>
            </div>
        </div>

        <!-- Tabla -->
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Detalle por alumno</h5>
                    <div class="table-responsive">
                        <table id="tabla-reprobacion" class="table table-striped table-bordered table-hover align-middle text-nowrap">
                            <thead>
                                <tr>
                                    <th>Código</th>
                                    <th>Nombre</th>
                                    <th>Escuela</th>
                                    <th>Cohorte</th>
                                    <th>Semestre</th>
                                    <th class="text-end">Cursos Totales</th>
                                    <th class="text-end">Reprobados</th>
                                    <th class="text-end">% Reprobación</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($riesgo as $a)
                                    <tr>
                                        <td>{{ $a->codigo }}</td>
                                        <td>{{ $a->nombre }}</td>
                                        <td>{{ $a->escuela }}</td>
                                        <td>{{ $a->cohorte }}</td>
                                        <td>{{ $a->semestre }}</td>
                                        <td class="text-end">{{ $a->total_cursos }}</td>
                                        <td class="text-end">{{ $a->reprobados }}</td>
                                        <td class="text-end">{{ $a->porcentaje }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        @if (count($riesgo) === 0)
                            <div class="alert alert-warning mt-3">No se encontraron alumnos con reprobación mayor al 50%.</div>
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

        new Chart(document.getElementById('grafico-reprobacion'), {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Cantidad de alumnos con reprobación alta',
                    data: data,
                    backgroundColor: 'rgba(153, 102, 255, 0.7)',
                    borderColor: 'rgba(153, 102, 255, 1)',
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
            new DataTable('#tabla-reprobacion', {
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json',
                },
                buttons: ['copy', 'excelHtml5', 'pdf'],
                dom: 'lBfrtip',
            });
        });
    </script>
@endsection
