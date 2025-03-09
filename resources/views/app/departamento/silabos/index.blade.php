@extends('layout.principal')

{{-- Titulo --}}
@section('pagetitle', 'Listado de sílabos ingresados por docente - ' . $departamento->nombre . ' - ' . $semestre)
@section('title')
    <h1 class="page-header text-overflow">Validación de fórmulas</h1>
    <p class="text-light">{{ $departamento->nombre }}</p>
@endsection

{{-- Contenido --}}
@section('content')
    <div class="row" id="app">
        <div class="col-md-12">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">
                        Semestre {{ $semestre }}
                    </h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-4">
                            <label class="text-bold">Departamento académico</label>
                            <select class="form-control" name="departamento_id" id="departamento_id"
                                    v-model="departamento_id">
                                @foreach ($departamentos as $departamento)
                                    <option value="{{ $departamento->id }}">{{ $departamento->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="text-bold">Semestre</label>
                            <select class="form-control" name="semestre" id="semestre"
                                    v-model="semestre_id">
                                @foreach ($semestres as $s)
                                    <option value="{{ $s->Semestre }}">{{ $s->Semestre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label>&nbsp;</label><br>
                            <a :href="'/departamento/' + departamento_id + '/silabos?semestre=' + semestre_id"
                               class="btn btn-default">Seleccionar
                            </a>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-6">
                            <h4>Sílabos</h4>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <table class="table table-bordered table-condensed table-hover" id="docentes_table">
                                <thead>
                                    <tr>
                                        <th rowspan="2">Escuela</th>
                                        <th rowspan="2">Docente</th>
                                        <th rowspan="2">Curso</th>
                                        <th rowspan="2">Sección</th>
                                        <th class="text-center" colspan="4">Sílabo</th>
                                    </tr>
                                    <tr>
                                        <th class="text-center">Ingresado</th>
                                        <th class="text-center">Revisado</th>
                                        <th class="text-center">Validado</th>
                                        <th class="text-center">Descarga</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($cargas as $carga)
                                        <tr>
                                            <td><p>{{ $carga->escuela->nombre }}</p></td>
                                            <td>
                                                <h6>{{ $carga->docente->nombre_completo }}</h6>
                                            </td>
                                            <td>
                                                <h6>
                                                    {{ $carga->curso->nombre }} <br> <small class="text-muted">{{ $carga->curso->codigo }}</small>
                                                </h6>
                                            </td>
                                            <td class="text-center">{{ $carga->seccion }}</td>
                                            <td class="text-center">
                                                @if ($carga->tiene_competencias)
                                                    <span class="badge badge-mint"> <i class="fa fa-check"></i> Sí </span>
                                                @else
                                                    <span class="badge badge-danger"> <i class="fa fa-remove"></i> No </span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if ($carga->competencias->revisado)
                                                    <span class="badge badge-mint"> <i class="fa fa-check"></i> Sí </span>
                                                @else
                                                    <span class="badge badge-danger"> <i class="fa fa-remove"></i> No </span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if ($carga->competencias->valido)
                                                    <span class="badge badge-mint"> <i class="fa fa-check"></i> Sí </span>
                                                @else
                                                    <span class="badge badge-danger"> <i class="fa fa-remove"></i> No </span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <a class="btn btn-primary btn-xs btn-labeled fa fa-download" target="_blank"
                                                   href="/trabajador/{{ $carga->docente->codigo }}/silabo_competencias/{{ $carga->curso_programado_id }}?download=1" >
                                                    Descargar
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
{{-- Custom Imports --}}
@section('css')
    <style>
        .td, .th {
            text-align: center;
            vertical-align: middle !important;
        }
    </style>
@endsection

@section('js')
    <script>
        new Vue({
            el: '#app',
            data: {
                cargas: [],
                docente: {},
                curso: {},
                departamento_id: '{{ $departamento->id }}',
                semestre_id: '{{ $semestre }}'
            },
            created: function() {
                this.$nextTick(function() {
                    $("#docentes_table").DataTable();
                });
            },
        });
    </script>
@endsection
