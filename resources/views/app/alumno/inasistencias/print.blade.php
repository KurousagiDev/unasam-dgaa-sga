@extends('print.layout')

@section('title', 'Reporte de inasistencias - ' . $alumno->getId())

@section('content')
    <div class="container">
        @include('auth._header')
        <div class="row">
            <div class="col-xs-8">
                <h2>Reporte de inasistencias
                    <small>{{ $semestre }}</small>
                </h2>
            </div>
            <div class="col-xs-4 pull-right">
                <div class="text-right" style="font-size: 9px">
                    {{ Carbon::now() }}
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-8">
                <h4>{{ $alumno->NombreCompleto }}
                    <small>{{ $alumno->getId() }}</small>
                </h4>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-6">
                <p>
                    <strong>Escuela: </strong>{{ $alumno->escuela->nombre }}
                </p>
            </div>
            <div class="col-xs-2">
                <p><strong>Currícula: </strong>{{ $alumno->Curricula }}</p>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
                <h4>Cursos</h4>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
                <table class="table table-bordered table-condensed" width="100%" style="font-size: 12px">
                    <thead>
                        <tr>
                            <th>N</th>
                            <th>Curso</th>
                            <th width="5%" class="text-center">Sesiones totales</th>
                            <th width="5%" class="text-center">Sesiones efectivas</th>
                            <th width="5%" class="text-center">Inasistencias</th>
                            <th width="5%" class="text-center">Porcentaje</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($cursos as $key => $curso)
                            <tr>
                                <td class="text-center">{{ $key + 1 }}</td>
                                <td style="white-space: nowrap">
                                    {{ $curso->Curso }} <br><small>{{ $curso->Curricula }} {{ $curso->Codigo }}</small>
                                </td>
                                <td class="text-center">{{ $curso->sesiones }}</td>
                                <td class="text-center">{{ $curso->efectivas }}</td>
                                <td class="text-center">{{ $curso->inasistencias }}</td>
                                <td class="text-center">{{ number_format($curso->porcentaje,2) }}%</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>
@endsection
@section('css')
    <style>
        td,
        th {
            vertical-align: middle !important;
        }

        .rotate {

            /* Safari */
            -webkit-transform: rotate(-30deg);

            /* Firefox */
            -moz-transform: rotate(-30deg);

            /* IE */
            -ms-transform: rotate(-30deg);

            /* Opera */
            -o-transform: rotate(-30deg);

            /* Internet Explorer */
            filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);

        }
    </style>
@endsection
