@extends('print.layout')
@section('content')
    <div>
        <table class="table table-bordered table-condensed" style="font-size: 12px">
            <thead>
                <tr>
                    <th colspan="1" rowspan="3" class="text-center">
                        <img src="{{ public_path() . '/images/logo_fras_lg.png' }}" style="height: 72px">
                    </th>
                    <th class="text-center" colspan="5">REPORTE DE ASISTENCIA DE DOCENTE</th>
                    <th rowspan="3" class="text-center">
                        <img src="{{ public_path() . '/images/logo_ogev_md.png' }}" style="height: 90px">
                    </th>
                </tr>
                <tr>
                    <th style="text-align: right;" colspan="3">FACULTAD:</th>
                    <th colspan="2.5">{{ $curso->escuela->facultad->nombre }}</th>
                </tr>
                <tr>
                    <th style="text-align: right;" colspan="3">DEPARTAMENTO ACADÉMICO:</th>
                    <th colspan="2.5">{{ $curso->datoscurso->departamento->nombre }}</th>
                </tr>
                <tr>
                    <th class="bg-gray-dark">SEMESTRE</th>
                    <td class="bg-gray-dark" width="10%">{{ $curso->Semestre }}</td>
                    <td colspan="5"></td>
                </tr>
                <tr>
                    <th>Docente</th>
                    <td colspan="6">{{ encode($trabajador->NombreCompleto) }}</td>
                </tr>
                <tr>
                    <th>Asignatura</th>
                    <td colspan="4" width="60%">{{ encode($curso->datoscurso->Nombre) }}</td>
                    <th>Créditos</th>
                    <td>{{ encode($curso->datoscurso->NumeroCreditos) }}</td>
                </tr>
                <tr>
                    <th>Escuela</th>
                    <td colspan="4" width="60%">{{ strtoupper($curso->escuela->nombre) }}</td>
                    <th>Grupo</th>
                    <td>{{ $curso->Seccion }} {{ $curso->Grupo }}</td>
                </tr>
                <tr>
                    <th>Facultad</th>
                    <td colspan="4" width="60%">{{ $curso->escuela->facultad->nombre }}</td>
                    <th width="15%">Matriculados</th>
                    <td width="15%">{{ $curso->Matriculado }}</td>
                </tr>
                <tr>
                    <th class="bg-gray-dark text-center" rowspan="2">Programación de asignatura</th>
                    <th class="bg-gray-dark text-center" rowspan="2" colspan="2">Horas</th>
                    <th class="bg-gray-dark text-center" rowspan="2" colspan="2">Ambiente académico</th>
                    <th class="bg-gray-dark text-center" colspan="2">Horario</th>
                </tr>
                <tr>
                    <th class="bg-gray-dark text-center">Día</th>
                    <th class="bg-gray-dark text-center">Hora</th>
                </tr>
                @foreach ($cronogramas as $cronograma)
                    <tr>
                        <td class="text-center">{{ $cronograma->tipo_sesion == 'T' ? 'Teoría' : ($cronograma->tipo_sesion == 'P' ? 'Práctica' : 'Teoría-Práctica') }}</td>
                        <td colspan="2" class="text-center"
                            width="25%">
                            {{ Carbon::parse($cronograma->clases->first()->fecha_fin)->diffInHours(Carbon::parse($cronograma->clases->first()->fecha_inicio)) }}
                        </td>
                        <td colspan="2" class="text-center" width="25%">{{ $cronograma->clases->first()->ambiente }}</td>
                        <td class="text-center">{{ Carbon::parse($cronograma->clases->first()->fecha_inicio)->format('l') }}</td>
                        <td class="text-center">{{ Carbon::parse($cronograma->clases->first()->fecha_inicio)->format('h:i A') }}
                            - {{ Carbon::parse($cronograma->clases->first()->fecha_fin)->format('h:i A') }}</td>
                    </tr>
                @endforeach
            </thead>
            </thead>
        </table>
        @if ($clases)
            <table class="table table-bordered table-condensed" style="font-size: 12px;">
                <thead>
                    <tr>
                        <th class="text-center" width="15%">Semana</th>
                        @foreach ($clases->first() as $numero_sesion => $clase)
                            @if ($clase->curso_programado->Grupo == null)
                                <th class="text-center">Sesión {{ $clase->sesion }}
                                    | Teoría</th>
                            @else
                                <th class="text-center">Sesión {{ $clase->sesion }} |
                                    Grupo {{ $clase->curso_programado->Grupo }}
                                </th>
                            @endif
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($clases as $numero_semana => $semanas)
                        <tr style="height: 40px;">
                            <td class="text-center centrar">
                                {{ $numero_semana }}
                            </td>
                            @foreach ($semanas as $clase)
                                <td class="text-center centrar">
                                    @unless (Carbon::parse($clase->fecha_inicio)->isFuture())
                                        @if ($clase->estado != 'pendiente' || !!$clase->tema || $clase->regularizado)
                                            Asistió
                                        @else
                                            No asistió
                                        @endif
                                    @endunless
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
@section('css')
    <style>
        .centrar {
            vertical-align: middle !important;
        }
    </style>
@endsection
