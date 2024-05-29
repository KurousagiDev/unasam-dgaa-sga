@extends('print.layout')

@section('title', 'Auditoría de notas ingresadas - ' . $curso_programado->datoscurso->Nombre . ' - ' .
    $curso_programado->Seccion)

@section('content')
    @foreach ($new_notas->sortBy('batch') as $notas)
        <div class="container" style="page-break-after: always">
            @include('auth._header')
            <div class="row">
                <div class="col-xs-4">
                    <h2 class="mar-no">Preactas de notas
                    </h2>
                </div>
                <div class="col-xs-4 text-center">
                    <h1 class="mar-no">
                        Iteración: {{ $notas['batch'] }}
                    </h1>
                </div>
                <div class="col-xs-4 pull-right">
                    <div class="text-right mar-no">
                        {{ Carbon::now() }}
                        <br>
                        {{ user()->getId() }}
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xs-4">
                    <h3>{{ $curso_programado->datoscurso->Nombre }}
                        <small>Sección: {{ $curso_programado->Seccion }}</small>
                    </h3>
                </div>
                <div class="col-xs-4 text-center">
                    <h1>
                        <small>{{ Carbon::parse($notas['fecha_min'])->format('d/m/Y h:i:s a') }}</small>
                    </h1>
                </div>
                <div class="col-xs-4 text-right">
                    <span style="font-size: 11px">El proceso de guardado duró desde: <b style="font-size: 13px">
                            {{ $notas['fecha_min'] }}</b>, hasta <b style="font-size: 13px">{{ $notas['fecha_max'] }}</b>
                    </span> <br>
                    <span style="font-size: 11px">Estación de registro: <b style="font-size: 13px">
                            {{ $notas['estacion'] }}</b> </span> <br>
                    <span style="font-size: 11px">Usuarios que guardaron la preacta: <b style="font-size: 13px">
                            {{ $notas['usuarios'] }}</b></span>
                </div>
            </div>
            <div class="row">
                <div class="col-xs-12">
                    <table class="table table-bordered table-condensed">
                        <thead>
                            <tr>
                                <th class="text-center">N</th>
                                <th class="text-center">Código</th>
                                <th>Alumno</th>
                                @foreach ($notas['variables'] as $variable_id => $formula_id)
                                    <th class="text-center">
                                        {{ $variable_id }} <br> {{ $formula_id }}
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($notas['datos'] as $index => $dato)
                                <tr>
                                    <td class="text-center">{{ $dato['n'] }}</td>
                                    <td class="text-center">{{ $dato['codigo'] }}</td>
                                    <td>{{ $dato['nombre_completo'] }}</td>

                                    @foreach ($notas['variables'] as $variable_id => $formula_id)
                                        <td class="text-center">
                                            <span>{{ $dato[$formula_id] }}</span>
                                            @if (isset($new_notas[$notas['batch'] - 1]))
                                                <span>
                                                    @if ($new_notas[$notas['batch'] - 1]['datos'][$dato['codigo']][$formula_id] != $dato[$formula_id])
                                                        <small>
                                                            ({{ $new_notas[$notas['batch'] - 1]['datos'][$dato['codigo']][$formula_id] }})
                                                        </small>
                                                    @endif
                                                </span>
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endforeach

@endsection
@section('css')
    <style>
        .pad-hor {
            padding: 0 5px 0 5px !important;
            white-space: nowrap !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
        }

        div,
        span,
        td,
        th {
            vertical-align: middle !important;
        }
    </style>
@endsection
