@extends('layout.principal')

@section('title')
    <h1 class="page-header text-overflow">Escuela: {{ $nombre_esc->nombre }}</h1>
@endsection
@section('content')
    <div class="panel panel-bordered-primary" id="app">
        <div class="panel-heading">
            <div class="panel-control">
                <div class="input-group-wrap">
                    <div class="input-group text-right">
                        <span class="input-group-btn">
                            <a target="_blank"
                                href="{{ route('asistencia.curso.s03.mostrar', [
                                    'curso' => $curso,
                                    'seccion' => $seccion,
                                    'curricula' => $curricula,
                                    'escuela' => $nombre_esc->escuela_id,
                                    'semestre' => $semestre,
                                    'grupo' => $grupo,
                                    'alt' => 1,
                                    'pdf' => true,
                                ]) }}"
                                class="btn btn-primary" type="button"><i class="fa fa-print"> </i> Imprimir</a>
                        </span>
                    </div>
                </div>
            </div>
            <h3 class="panel-title">Consolidado de Control de Asistencia del Estudiante</h3>
        </div>
        <div class="panel-body">
            <div class="row">
                <div class="col-md-12">
                    <h4>Leyenda</h4>

                </div>
            </div>
            <div class="row">
                <div class="col-md-2">
                    <table class=" table table-bordered" style="font-size: 13px">
                        <tr>
                            <td>
                                <button class="btn btn-xs btn-mint btn-rounded" disabled>P</button>
                            </td>
                            <td colspan="2">Presente</td>

                        <tr>
                            <td>
                                <button class="btn btn-xs btn-danger btn-rounded" disabled>A</button>
                            </td>
                            <td colspan="2">Ausente</td>

                        </tr>
                    </table>
                </div>
                <div class="col-md-4">
                    <table class="table table-bordered" style="font-size: 13px">
                        <tr>
                            <td class="text-bold" style="white-space: nowrap">Clases Efectivas</td>
                            <td style="white-space: nowrap">Son las clases dictadas</td>
                        </tr>
                        <tr>
                            <td class="text-bold" style="white-space: nowrap">Clases Lectivas</td>
                            <td style="white-space: nowrap">Es el total de clases programadas durante el semestre</td>
                        </tr>
                    </table>
                </div>

            </div>

        </div>
        <div class="row">
            <div class="col-md-12">
                <table class="table table-bordered table-condensed" style="font-size: 12px">
                    <thead>
                        <tr>
                            <th class="text-center bg-gray-dark" colspan="10">REPORTE CONSOLIDADO DE ASISTENCIAS A
                                CLASES DEL CURSO {{ encode($nombre_curso->Nombre) }}
                            </th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="table-responsive">
                    <table class="table table-bordered table-condensed" style="font-size: 10px">
                        <thead>
                            <tr>
                                <th class="text-center bg-gray-dark centrar" rowspan="2">N°</th>
                                <th class="text-center bg-gray-dark centrar" rowspan="2">Código</th>
                                <th class="text-center bg-gray-dark centrar">Semanas</th>
                                @foreach ($alumnos->first()->sesiones->sortBy('numero_semana')->groupBy('numero_semana') as $semana => $sesiones)
                                    <th class="text-center bg-gray-dark" colspan="{{ $sesiones->count() }}">
                                        {{ $semana }}</th>
                                @endforeach
                                <th class="text-center bg-gray-dark centrar colorborde" colspan="4"
                                    style="white-space: nowrap">
                                    Clases Efectivas
                                </th>
                                <th class="text-center bg-gray-dark centrar colorborde" colspan="4"
                                    style="white-space: nowrap">
                                    Clases Lectivas
                                </th>
                            </tr>

                            <tr>
                                <th class="text-center bg-gray-dark centrar" width="20%">Sesiones</th>
                                @foreach ($alumnos->first()->sesiones->sortBy('numero_semana')->groupBy('numero_semana') as $semana => $sesiones)
                                    @foreach ($sesiones->sortBy('clase_id') as $sesion)
                                        <th class="text-center bg-gray-dark">
                                            {{ $sesion->numero_sesion }} </th>
                                    @endforeach
                                @endforeach
                                <th class="text-center bg-gray-dark centrar colorborde" width="4%">P</th>
                                <th class="text-center bg-gray-dark centrar" width="4%">%</th>
                                <th class="text-center bg-gray-dark centrar" width="4%">A</th>
                                <th class="text-center bg-gray-dark centrar" width="4%">%</th>

                                <th class="text-center bg-gray-dark centrar colorborde" width="4%">P</th>
                                <th class="text-center bg-gray-dark centrar" width="4%">%</th>
                                <th class="text-center bg-gray-dark centrar" width="4%">A</th>
                                <th class="text-center bg-gray-dark centrar" width="4%">%</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($alumnos as $k => $alumno)
                                <tr>
                                    <td>{{ $k + 1 }}</td>
                                    <td>{{ $alumno->Alumno }}</td>
                                    <td style="white-space: nowrap">{{ encode($alumno->NombreCompleto) }}</td>
                                    @foreach ($alumnos->first()->sesiones->sortBy('numero_semana')->groupBy('numero_semana') as $semana => $sesiones)
                                        @foreach ($sesiones->sortBy('clase_id') as $sesion)
                                            <td class="text-center">
                                                @if ($alumno->inasistencias->whereLoose('clase_id', $sesion->clase_id)->whereLoose('Rendimiento', $alumno->Rendimiento)->first())
                                                    @if ($alumno->inasistencias->whereLoose('clase_id', $sesion->clase_id)->whereLoose('Rendimiento', $alumno->Rendimiento)->first()->estado == '-')
                                                        -
                                                    @else
                                                        @if ($alumno->inasistencias->whereLoose('clase_id', $sesion->clase_id)->whereLoose('Rendimiento', $alumno->Rendimiento)->first()->estado == 'P')
                                                            <div class="label label-mint label-lg">
                                                                P
                                                            </div>
                                                        @else
                                                            <div class="label label-danger label-lg">
                                                                A
                                                            </div>
                                                        @endif
                                                    @endif
                                                @endif
                                            </td>
                                        @endforeach
                                    @endforeach
                                    <td class="text-center colorborde" style="vertical-align: middle;">
                                        {{ $alumno->inasistencias->whereLoose('Rendimiento', $alumno->Rendimiento)->whereLoose('estado', 'P')->count() }}
                                    </td>
                                    <td class="text-center" style="vertical-align: middle;">
                                        {{ round(($alumno->inasistencias->whereLoose('Rendimiento', $alumno->Rendimiento)->whereLoose('estado', 'P')->count() /($alumno->clasesdictadas == 0 ? 1 : $alumno->clasesdictadas)) *100,2) }}%
                                    </td>
                                    <td class="text-center" style="vertical-align: middle;">
                                        {{ $alumno->inasistencias->whereLoose('Rendimiento', $alumno->Rendimiento)->whereLoose('estado', 'A')->count() }}
                                    </td>
                                    <td class="text-center" style="vertical-align: middle;">
                                        {{ 100 -round(($alumno->inasistencias->whereLoose('Rendimiento', $alumno->Rendimiento)->whereLoose('estado', 'P')->count() /($alumno->clasesdictadas == 0 ? 1 : $alumno->clasesdictadas)) *100,2) }}%
                                    </td>
                                    <td class="text-center colorborde" style="vertical-align: middle;">
                                        {{ $alumno->inasistencias->whereLoose('Rendimiento', $alumno->Rendimiento)->whereLoose('estado', 'P')->count() }}
                                    </td>
                                    <td class="text-center" style="vertical-align: middle;">
                                        {{ round(($alumno->inasistencias->whereLoose('Rendimiento', $alumno->Rendimiento)->whereLoose('estado', 'P')->count() /($total_clases == 0 ? 1 : $total_clases)) *100,2) }}%
                                    </td>
                                    <td class="text-center" style="vertical-align: middle;">
                                        {{ $alumno->inasistencias->whereLoose('Rendimiento', $alumno->Rendimiento)->whereLoose('estado', 'A')->count() }}
                                    </td>
                                    <td class="text-center" style="vertical-align: middle;">
                                        {{ round(($alumno->inasistencias->whereLoose('Rendimiento', $alumno->Rendimiento)->whereLoose('estado', 'A')->count() /($total_clases == 0 ? 1 : $total_clases)) *100,2) }}%
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
@endsection
@section('css')
    <style>
        td,
        th,
        thead,
        tr,
        tbody,
        table,
        tfoot {
            page-break-inside: avoid !important;
        }

        .centrar {
            vertical-align: middle !important;
            font-size: 13px !important;
        }

        .colorborde {
            border-left: 2px ridge lightblue !important;
        }
    </style>
@endsection
