@extends('auditoria::layouts.app')

@section('pagetitle', 'Auditoría - Asistencia por docente')
@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="#">Auditoría</a></li>
            <li class="breadcrumb-item active" aria-current="page">Asistencia por docente</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Asistencia por docente</h1>
    <p class="lead">
        Auditorías de asistencia por docente
    </p>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-8">

            <div class="card">
                <div class="card-body">
                    <form method="get" action="{{ route('auditoria.asistencia-docente') }}" id="form-semestre">
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="semestre" class="form-label">Semestre</label>
                                <select class="form-select" name="semestre" id="semestre">
                                    @foreach ($semestres as $s)
                                        <option value="{{ $s->Semestre }}" {{ $s->Semestre == $semestre ? 'selected' : '' }}>{{ $s->Semestre }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="card-body">
                    <h5 class="card-title mb-3">Docentes</h5>
                    @if (count($docentes) > 0)
                        <div class="table-responsive">
                            <table id="tabla-docentes" class="table table-bordered table-hover table-sm mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Código</th>
                                        <th>Nombre</th>
                                        <th>Cursos</th>
                                        <th style="width: 120px;"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($docentes as $d)
                                        <tr>
                                            <td>{{ $d->codigo ?? '' }}</td>
                                            <td>{{ $d->nombre_completo ?? '' }}</td>
                                            <td class="text-center">{{ $d->cursos_count ?? 0 }}</td>
                                            <td class="text-center">
                                                <a href="{{ route('auditoria.asistencia-docente.reporte', ['semestre' => $semestre, 'codigo' => isset($d->codigo) ? $d->codigo : '']) }}" class="btn btn-sm btn-default">Ver reporte</a>
                                                <a href="{{ route('auditoria.asistencia-docente.reporte', ['semestre' => $semestre, 'codigo' => isset($d->codigo) ? $d->codigo : '', 'print' => 1]) }}" class="btn btn-sm btn-primary" target="_blank" rel="noopener">PDF</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted mb-0">No hay docentes para el semestre seleccionado.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        document.getElementById('semestre').addEventListener('change', function() {
            document.getElementById('form-semestre').submit();
        });

        $(function() {
            if ($('#tabla-docentes').length) {
                $('#tabla-docentes').DataTable({
                    order: [
                        [1, 'asc']
                    ],
                    language: {
                        url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json'
                    },
                    columnDefs: [{
                        orderable: false,
                        targets: 3
                    }]
                });
            }
        });
    </script>
@endsection
