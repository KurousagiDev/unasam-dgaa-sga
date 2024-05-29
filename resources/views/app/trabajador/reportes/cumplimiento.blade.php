@extends('print.layout')
@section('content')
    <div class="container">
        @include('auth._header')
        <div class="row">
            <div class="col-xs-8">
                <h1>Reporte de cumplimiento</h1>
            </div>
            <div class="col-xs-4 pull-right">
                <div class="text-right">
                    {{ Carbon::now() }}
                    <br>
                    {{ user()->getId() }}
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-8">
                <h3>{{ $trabajador->NombreCompleto }}
                    <small>{{ $semestre }}</small>
                </h3>
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-xs-12">
                <h4>Sílabos</h4>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Curso</th>
                            <th>Tiene sílabo</th>
                            <th>Fecha de registro</th>
                            <th>Fecha de validación</th>
                            <th>URL</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($cursos as $curso)
                            <tr>
                                <td>{{ $curso->codigo }}</td>
                                <td>{{ $curso->nombre }}</td>
                                <td>{{ $curso->tiene_silabo ? 'Sí' : 'No' }}</td>
                                <td>{{ $curso->fecha_creacion }}</td>
                                <td>{{ $curso->fecha_validacion }}</td>
                                <td>
                                    <a href="{{ config('app.url') }}/trabajador/{{ $trabajador->Trabajador }}/silabo_competencias/{{ $curso->curso_programado_id }}?pdf=1"
                                        target="_blank">
                                        Ver sílabo</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
                <h4>Legajo</h4>
            </div>
        </div>
        @if ($legajo)
            <div class="row">
                <div class="col-xs-12">
                    <h5><b>Fecha y hora de registro: </b></h5>
                    {{ Carbon::parse($legajo->created_at)->format('d/m/Y H:i:s') }}
                </div>
                <div class="col-xs-12">
                    <a href="{{ config('app.url') }}/trabajador/{{ $trabajador->Trabajador }}/docente/{{ $legajo->id }}"
                        target="_blank">
                        Ver legajo</a>
                </div>
            </div>
        @else
            <div class="alert alert-danger">
                No se ha registrado un legajo este semestre
            </div>
        @endif

        <div class="row mar-top">
            <div class="col-xs-12">
                <h4>Fórmulas</h4>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Curso</th>
                            <th>Variable</th>
                            <th>Descripción</th>
                            <th>Fecha de registro</th>
                            <!--th>Fecha de primera modificación</!--th-->
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($cursos as $curso)
                            @foreach ($curso->formulas as $key => $formula)
                                <tr>
                                    @if ($key == 0)
                                        <td rowspan="{{ $curso->formulas->count() }}">{{ $curso->codigo }}</td>
                                        <td rowspan="{{ $curso->formulas->count() }}">{{ $curso->nombre }}</td>
                                    @endif
                                    <td>{{ $formula->variable }}</td>
                                    <td>{{ $formula->descripcion }}</td>
                                    <td>{{ $formula->created_at }}</td>
                                </tr>
                            @endforeach
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="row mar-top">
            <div class="col-xs-12">
                <h4>Notas</h4>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Iteración</th>
                            <th>Fecha mínima de ingreso</th>
                            <th>Fecha máxima de ingreso</th>
                            <th>Usuario</th>
                            <th>Varaibles</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($cursos as $curso)
                            @foreach ($curso->notas as $nota)
                                <tr>
                                    <td>{{ $nota['batch'] }}</td>
                                    <td>{{ Carbon::parse($nota['fecha_min'])->format('d/m/Y H:i:s') }}</td>
                                    <td>{{ Carbon::parse($nota['fecha_max'])->format('d/m/Y H:i:s') }}</td>
                                    <td>{{ $nota['usuarios'] }}</td>
                                    <td>{{ implode(collect($nota['variables'])->values()->toArray(), ', ') }}</td>
                                </tr>
                            @endforeach
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
@section('css')
    <style>
        tr,
        td,
        th {
            vertical-align: middle !important;
        }
    </style>
@endsection
