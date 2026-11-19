@extends('layouts.nifty3.app')
@section('pagetitle', 'Diagnóstico de notas modificables')

@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Inicio</a></li>
            <li class="breadcrumb-item">
                <a href="{{ route('trabajador.show', $trabajador) }}">{{ encode($trabajador->NombreCompleto) }}</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('trabajador.nota.index', $trabajador) }}">Notas</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('trabajador.nota.edit', [$trabajador, $curso->CursoProgramado]) }}">Ingreso</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">Diagnóstico</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Diagnóstico de notas modificables</h1>
    <p class="lead mb-0">
        {{ $curso->nombre_escuela }}
        — {{ $curso->nombre_curso }}
        @if(!empty($curso->seccion))
            — Sec. {{ $curso->seccion }}
        @endif
        — {{ $curso->Semestre }}
    </p>
@endsection

@section('content')
    @include('layouts.nifty3.common.status_message')

    <div class="row g-3">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <p class="mb-2">
                        La fecha máxima es el último día en que se puede editar la evaluación.
                        Si ya pasó, la celda de un alumno sigue abierta solo cuando su fila de nota tiene
                        <strong>modificable</strong> activo. El ingreso de notas usa la fila de menor id.
                    </p>
                    <p class="text-muted small mb-0">
                        <strong>Marcar todo como no modificable</strong> quita la excepción de todas las notas.
                        <strong>Abrir celdas bloqueadas</strong> marca modificable la fila que usa el ingreso si está vacía y cerrada,
                        y elimina solo las filas duplicadas vacías. Ninguna acción cambia valores ni fechas máximas.
                    </p>
                </div>
            </div>
        </div>

        @if($diagnostico['acta_aprobada'])
            <div class="col-12">
                <div class="alert alert-warning mb-0" role="alert">
                    El acta de este curso está aprobada. El ingreso de notas ya no permite guardar cambios.
                </div>
            </div>
        @endif

        <div class="col-6 col-md-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-muted small">Alumnos matriculados</div>
                    <div class="h3 mb-0">{{ $diagnostico['alumnos'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-muted small">Filas marcadas modificables</div>
                    <div class="h3 mb-0">{{ $diagnostico['filas_modificables'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-muted small">Alumnos con alguna excepción</div>
                    <div class="h3 mb-0">{{ $diagnostico['alumnos_con_excepcion'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-muted small">Filas repetidas</div>
                    <div class="h3 mb-0">{{ $diagnostico['filas_duplicadas'] }}</div>
                    <div class="text-muted small">Además de la que usa el ingreso</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-muted small">Celdas a abrir</div>
                    <div class="h3 mb-0">{{ $diagnostico['celdas_a_abrir'] }}</div>
                    <div class="text-muted small">Duplicadas vacías: {{ $diagnostico['duplicadas_eliminables'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-muted small">Grupos omitidos</div>
                    <div class="h3 mb-0">{{ $diagnostico['grupos_omitidos'] }}</div>
                    <div class="text-muted small">Duplicada con nota</div>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <h5 class="card-title mb-0">Evaluaciones</h5>
                    <div class="d-flex flex-wrap gap-2">
                        <form id="form-abrir-celdas"
                              method="POST"
                              action="{{ route('trabajador.nota.diagnostico.abrir', [$trabajador, $curso->CursoProgramado]) }}">
                            {{ csrf_field() }}
                            <button type="submit"
                                    class="btn btn-primary"
                                    {{ $diagnostico['celdas_a_abrir'] == 0 ? 'disabled' : '' }}>
                                Abrir celdas bloqueadas
                            </button>
                        </form>
                        <form id="form-corregir-modificable"
                              method="POST"
                              action="{{ route('trabajador.nota.diagnostico.corregir', [$trabajador, $curso->CursoProgramado]) }}">
                            {{ csrf_field() }}
                            <button type="submit"
                                    class="btn btn-warning"
                                    {{ $diagnostico['filas_modificables'] == 0 ? 'disabled' : '' }}>
                                Marcar todo como no modificable
                            </button>
                        </form>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered align-middle mb-0">
                            <thead class="table-light">
                            <tr>
                                <th>Evaluación</th>
                                <th>Fecha programada</th>
                                <th>Fecha máxima</th>
                                <th>Plazo</th>
                                <th>Alumnos con excepción</th>
                                <th>A abrir</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($diagnostico['evaluaciones'] as $evaluacion)
                                <tr>
                                    <td>
                                        @if($evaluacion['padre'])
                                            <span class="text-muted">{{ $evaluacion['padre'] }} /</span>
                                        @endif
                                        <strong>{{ $evaluacion['variable'] }}</strong>
                                        @if($evaluacion['descripcion'])
                                            <div class="small text-muted">{{ $evaluacion['descripcion'] }}</div>
                                        @endif
                                    </td>
                                    <td>{{ $evaluacion['fecha_programada'] }}</td>
                                    <td>
                                        {{ $evaluacion['fecha_maxima'] }}
                                        @if($evaluacion['fecha_default'])
                                            <div class="small text-muted">Calculada: fecha programada + 7 días</div>
                                        @endif
                                    </td>
                                    <td>
                                        @if($evaluacion['vigente'])
                                            <span class="badge bg-success">Vigente</span>
                                        @else
                                            <span class="badge bg-secondary">Vencida</span>
                                        @endif
                                    </td>
                                    <td>{{ $evaluacion['excepciones'] }}</td>
                                    <td>{{ $evaluacion['a_abrir'] }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-muted">Este curso no tiene evaluaciones que reciban nota.</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Alumnos</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered align-middle mb-0">
                            <thead class="table-light">
                            <tr>
                                <th>Código</th>
                                <th>Alumno</th>
                                <th>Asistencia</th>
                                @foreach($diagnostico['evaluaciones'] as $evaluacion)
                                    <th class="text-center">
                                        @if($evaluacion['padre'])
                                            <span class="d-block small text-muted">{{ $evaluacion['padre'] }}</span>
                                        @endif
                                        {{ $evaluacion['variable'] }}
                                        <span class="d-block small text-muted">hasta {{ $evaluacion['fecha_maxima'] }}</span>
                                    </th>
                                @endforeach
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($diagnostico['filas'] as $fila)
                                <tr class="{{ $fila['excepcion'] ? 'table-warning' : '' }}">
                                    <td class="text-nowrap">{{ $fila['codigo'] }}</td>
                                    <td class="text-nowrap">{{ $fila['nombre'] }}</td>
                                    <td>
                                        @if($fila['inhabilitado'])
                                            <span class="badge bg-danger">Inhabilitado</span>
                                        @else
                                            <span class="text-muted small">Habilitado</span>
                                        @endif
                                    </td>
                                    @foreach($fila['celdas'] as $celda)
                                        <td class="small {{ $celda['se_abre'] ? 'table-info' : '' }}">
                                            @if(count($celda['filas']) === 0)
                                                <span class="text-muted">Sin fila</span>
                                            @else
                                                @if($celda['alguna_modificable'])
                                                    <span class="badge bg-warning text-dark">Modificable</span>
                                                @else
                                                    <span class="badge bg-light text-dark">Cerrada</span>
                                                @endif
                                                @if($celda['se_abre'])
                                                    <span class="badge bg-primary">Se abrirá</span>
                                                @elseif($celda['omitido'])
                                                    <span class="badge bg-secondary">Omitida</span>
                                                @endif
                                                <div>Nota: {{ $celda['usada']['valor'] }}</div>
                                                <div class="text-muted">
                                                    Fila {{ $celda['usada']['id'] }} · {{ $celda['usada']['created_at'] }}
                                                </div>
                                                @if($celda['duplicadas'])
                                                    <div class="text-danger mt-1">{{ count($celda['filas']) }} filas</div>
                                                    @foreach($celda['filas'] as $filaNota)
                                                        <div class="text-muted">
                                                            #{{ $filaNota['id'] }}
                                                            {{ $filaNota['modificable'] ? 'modificable' : 'cerrada' }}
                                                            · {{ $filaNota['valor'] }}
                                                            · {{ $filaNota['created_at'] }}
                                                        </div>
                                                    @endforeach
                                                @endif
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ 3 + count($diagnostico['evaluaciones']) }}" class="text-muted">
                                        No hay alumnos matriculados en esta sección.
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        @if(count($diagnostico['fuera']) > 0)
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Notas de alumnos fuera de la sección</h5>
                    </div>
                    <div class="card-body">
                        <p class="small text-muted">
                            Estas filas no aparecen en el ingreso de notas. Corregir también les quita la marca de modificable.
                        </p>
                        <ul class="mb-0">
                            @foreach($diagnostico['fuera'] as $ajeno)
                                <li>{{ $ajeno['codigo'] }} — {{ $ajeno['evaluaciones'] }} evaluación(es) con nota</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        <div class="col-12">
            <a href="{{ route('trabajador.nota.edit', [$trabajador, $curso->CursoProgramado]) }}" class="btn btn-outline-secondary">
                Volver al ingreso de notas
            </a>
        </div>
    </div>
@endsection

@section('js')
    <script>
        document.getElementById('form-corregir-modificable').addEventListener('submit', function (event) {
            event.preventDefault();
            var form = this;
            Swal.fire({
                icon: 'warning',
                title: 'Marcar todo como no modificable',
                text: 'Se quitará la excepción de las notas de este curso. Los valores y las fechas máximas no cambian.',
                showCancelButton: true,
                confirmButtonText: 'Corregir',
                cancelButtonText: 'Cancelar'
            }).then(function (result) {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });

        document.getElementById('form-abrir-celdas').addEventListener('submit', function (event) {
            event.preventDefault();
            var form = this;
            Swal.fire({
                icon: 'warning',
                title: 'Abrir celdas bloqueadas',
                text: 'Se marcará como modificable la fila que usa el ingreso si está vacía y cerrada, y se eliminarán solo las filas duplicadas vacías. Los valores y las fechas máximas no cambian.',
                showCancelButton: true,
                confirmButtonText: 'Abrir',
                cancelButtonText: 'Cancelar'
            }).then(function (result) {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    </script>
@endsection
