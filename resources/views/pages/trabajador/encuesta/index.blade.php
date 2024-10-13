@extends('layout.principal')
@section('pagetitle', 'Encuestas docentes')
@section('title')
    <h1 class="page-header text-overflow">Resultados de mis encuestas - {{ $semestre->Semestre }} <br>
        <small>{{ $trabajador->NombreCompleto }}</small>
    </h1>
@endsection
{{-- Content --}}
@section('content')
    <div class="row">
        <div class="panel panel-bordered-primary" id="app">

            <div class="panel-body">
                <div class="row">
                    <div class="col-md-3">
                        <a href="{{ route('trabajador.encuesta.print', [$trabajador->Trabajador, $semestre->Semestre]) }}"
                            class="btn btn-rounded btn-bordered-primary btn-hover-primary" target="_blank">
                            <i class="fa fa-print"></i> Imprimir
                        </a>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-md-12">
                        @if ($cursos->count() > 0)
                            <div class="panel">
                                <div class="panel-body">
                                    <table class="table table-compact table-bordered" id="tabla_encuesta"
                                        style="font-size: 12px">
                                        <thead>
                                            <tr>
                                                <th rowspan="2">N°</th>
                                                <th rowspan="2">Código</th>
                                                <th class="nowrap" rowspan="2">Apellidos y nombres</th>
                                                @foreach ($criterios as $key => $criterio)
                                                    <th class="text-center" colspan="3">Encuesta {{ $key + 1 }}
                                                    </th>
                                                @endforeach
                                                <th rowspan="2">Prom</th>
                                                <th rowspan="2">Calificación</th>
                                            </tr>
                                            <tr>
                                                @foreach ($criterios as $criterio)
                                                    <th class="text-center">Enc</th>
                                                    <th class="text-center">Pun</th>
                                                    <th class="text-center">Val</th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($cursos as $key => $curso)
                                                <tr>
                                                    <td>{{ $key + 1 }}</td>
                                                    <td>{{ $curso['datos']['curricula'] }} {{ $curso['datos']['curso_codigo'] }}</td>
                                                    <td>
                                                        {{ $curso['datos']['curso'] }}
                                                    </td>
                                                    @foreach ($criterios as $criterio)
                                                        <td class="text-center">{{ $curso[$criterio]['alumnos'] }}</td>
                                                        <td class="text-center">{{ $curso[$criterio]['suma'] }}</td>
                                                        <td class="text-center">
                                                            {{ number_format(round($curso[$criterio]['promedio'], 2), 2) }}
                                                        </td>
                                                    @endforeach
                                                    <td class="text-center">
                                                        <b>{{ number_format(round($curso['datos']['promedio'], 2), 2) }}</b>
                                                    </td>
                                                    <td class="text-center">
                                                        <span class="label label-{{ $curso['datos']['label'] }}">
                                                            {{ $curso['datos']['calificacion'] }}
                                                        </span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endif
                    </div>

                </div>
                <hr>
                <div class="row">
                    <div class="col-md-12">
                        <h4 class="text-justify">
                            El docente {{ encode($trabajador->NombreCompleto) }} obtuvo en el
                            semestre {{ $semestre->Semestre }} el calificativo promedio
                            de <b>{{ $resumen->datos->promedio }}</b>,
                            lo cual
                            indica un
                            resultado de <b>{{ $resumen->calificacion }}</b> según especificado a continuación.
                        </h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
{{-- Custom Imports --}}
@section('css')
    <style>
        td {
            vertical-align: middle !important;
        }
    </style>
@endsection
@section('js')
@endsection
