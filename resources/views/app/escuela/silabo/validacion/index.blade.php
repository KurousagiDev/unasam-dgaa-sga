@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Validación de sílabos</h1>
@endsection
@section('breadcrumb')
    <li>{{ $escuela->nombre }}</li>
    <li class="active">{{ $semestre }}</li>
@endsection
@section('content')
    <div class="row" id="app">
        <div class="panel">
            <div class="panel-heading">
                <h3 class="panel-title">Sílabos registrados</h3>
            </div>
            <div class="panel-body">
                @include('app.escuela._selector_escuelas', compact('semestres', 'escuelas') + ['modulo' => 'validacion_silabo'])
                <hr>
                <div class="row">
                    <div class="col-md-8">
                        <h4 class="text-thin">Sílabos</h4>
                    </div>
                    <div class="col-md-4 text-right">
                        <button class="btn btn-default" @click="iniciarTabla">Opciones de exportación</button>
                        @if (user()->administrador())
                            <a href="{{ route('escuela.validacion_silabo.create', [$escuela->id, 'semestre' => $semestre]) }}" class="btn btn-default" target="_blank">Descargar todo</a>
                        @endif
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 table-responsive">
                        <table class="table table-condensed" id="tabla_silabos" style="font-size: 11px">
                            <thead>
                                <tr>
                                    <th>N</th>
                                    <th>Código</th>
                                    <th>Cur.</th>
                                    <th>Curso</th>
                                    <th>Ciclo</th>
                                    <th>Créd.</th>
                                    <th>Tipo</th>
                                    <th>Docente</th>
                                    <th>Revisado</th>
                                    <th>Estado</th>
                                    <th>Recom.</th>
                                    <!--th>Departamento</th-->
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($silabos as $silabo)
                                    <tr>
                                        <td>{{ $silabo->n }}</td>
                                        <td>{{ $silabo->curso->codigo }}</td>
                                        <td>{{ $silabo->curso->curricula }}</td>
                                        <td>{{ $silabo->curso->nombre }}</td>
                                        <td>{{ $silabo->curso->ciclo->romano }}</td>
                                        <td>{{ $silabo->curso->numero_creditos }}</td>
                                        <td>{{ $silabo->curso->tipo }}</td>
                                        <td>{{ $silabo->docente->nombre_completo }}</td>
                                        <td>
                                            @if ($silabo->revisado)
                                                <div class="label label-success">Revisado</div>
                                            @else
                                                <div class="label label-danger">Pendiente</div>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($silabo->valido)
                                                <div class="label label-success">Validado</div>
                                            @else
                                                <div class="label label-danger">No validado</div>
                                            @endif
                                        </td>
                                        <!--td>{{ $silabo->departamento->nombre }}</td-->
                                        <td>
                                            <a href="{{ route('escuela.ver_recomendacion', [$escuela->id, 'cursoprogramado' => $silabo->CursoProgramado]) }}"
                                               class="btn btn-default btn-labeled btn-xs btn-mint" target="_blank">Ver recomendación
                                            </a>
                                        </td>
                                        <td>
                                            @if ($silabo->valido)
                                                <a href="{{ route('escuela.validacion_silabo.show', [$escuela->id, $silabo->id]) }}"
                                                   class="btn btn-default btn-labeled btn-xs btn-hover-mint"
                                                   target="_blank">
                                                    <i class="btn-label pli-preview"></i> Ver sílabo validado
                                                </a>
                                                <a href="{{ route('escuela.validacion_silabo.edit', [$escuela->id, $silabo->id]) }}"
                                                   class="btn btn-default btn-labeled btn-xs btn-hover-primary"
                                                   target="_blank">
                                                    <i class="btn-label pli-wacom-tablet"></i> Modificar
                                                </a>
                                            @else
                                                <a href="{{ route('escuela.validacion_silabo.edit', [$escuela->id, $silabo->id]) }}"
                                                   class="btn btn-default btn-labeled btn-xs btn-hover-primary"
                                                   target="_blank">
                                                    <i class="btn-label pli-wacom-tablet"></i> Ir a validación
                                                </a>
                                            @endif
                                            <a href="/trabajador/{{ $silabo->docente->codigo }}/silabo_competencias/{{ $silabo->CursoProgramado }}?download=1"
                                               class="add-tooltip btn btn-default btn-icon btn-xs btn-hover-mint"
                                               target="_blank" data-toggle="tooltip" data-original-title="Descargar">
                                                <i class="pli-download-from-cloud"></i>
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
@endsection
@section('js')
    <script>
        new Vue({
            el: "#app",
            data: {
                escuela_id: '{{ $escuela->id }}',
                semestre_id: '{{ $semestre }}'
            },
            ready: function() {

            },
            methods: {
                iniciarTabla() {
                    $("#tabla_silabos").DataTable();
                }
            }
        });
    </script>
@endsection
