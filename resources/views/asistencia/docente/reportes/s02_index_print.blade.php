@extends('print.layout')
@section('content')
    <table class="table table-bordered table-condensed" style="font-size: 11px">
        <thead>
            <tr>
                <th colspan="1" rowspan="3" class="text-center" width="15%">
                    <img src="{{ public_path() . '/images/unasam-logo-bw.png' }}" style="height: 60px">
                </th>
                <th class="text-center" colspan="6">FORMATO DE CONTROL DE ASISTENCIA A CLASES</th>
            </tr>
            <tr>
                <th style="text-align: right;" colspan="3">FACULTAD:</th>
                <th colspan="3">{{ $curso->escuela->facultad->nombre }}</th>
            </tr>
            <tr>
                <th style="text-align: right;" colspan="3" width="45%">DEPARTAMENTO ACADÉMICO:</th>
                <th colspan="3">{{ $curso->datoscurso->departamento->nombre }}</th>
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
        </thead>
    </table>

    <h4>Programación de clases</h4>
    <table class="table table-bordered table-condensed" style="font-size: 13px">
        <thead>
            <tr>
                <th class="text-center" width="15%">Semana</th>
                @foreach ($clases->first() as $numero_sesion => $clase)
                    <th class="text-center">Sesión {{ $clase->sesion }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach ($clases as $numero_semana => $semanas)
                <tr>
                    <td class="text-center">
                        {{ $numero_semana }}
                    </td>
                    @foreach ($semanas as $clase)
                        <td class="text-center">
                            <div class="media">
                                <div class="media-body" style="padding-left: 3px">
                                    <div class="title text-left">
                                        @if ($clase->validado || $clase->tema || $clase->regularizado)
                                            <span class="">Registrado
                                                <br>
                                                <span class="" style="font-size: 9px">
                                                    {{ Carbon::parse($clase->fecha_inicio)->format('d/m/Y H:i a') }}
                                                    -
                                                    {{ Carbon::parse($clase->fecha_fin)->format('H:i a') }}
                                                </span>
                                            </span>
                                        @else
                                            <span class="text-danger">No Registrado</span>
                                        @endif
                                        <span class="pull-right pagado">
                                            @if ($clase->validado)
                                                <span class="text-success bg-success pad-xs">V</span>
                                            @endif
                                            @if ($clase->tema)
                                                <span class="text-info bg-info pad-xs">T</span>
                                            @endif
                                            @if ($clase->regularizado)
                                                <span class="text-warning bg-warning pad-xs">R</span>
                                            @endif
                                        </span>
                                    </div>
                                </div>
                            </div>

                        </td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>
    <hr>
    <h4>Leyenda</h4>
    <table class="table table-bordered table-condensed" style="font-size: 12px; width: 50%">
        <thead>
            <tr>
                <th>Letra</th>
                <th>Leyenda</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="text-center text-success bg-success">V</td>
                <td>Clase validada</td>
            </tr>
            <tr>
                <td class="text-center text-info bg-info">T</td>
                <td>Clase con tema registrado</td>
            </tr>
            <tr>
                <td class="text-center text-warning bg-warning">R</td>
                <td>Clase regularizada</td>
            </tr>
        </tbody>
    </table>
@endsection
@section('css')
    <style>
        td,
        th,
        thead,
        tr,
        tfoot {
            page-break-inside: avoid !important;
            vertical-align: middle !important;
        }

        .bg-light {
            background-color: rgb(228, 228, 228) !important;
        }

        .container {
            display: inline-block;
            width: 100%;
            /*    display: flex;
                                    justify-content: center;*/
        }

        .item-0 {
            background-color: rgb(154, 31, 31);
            width: 120px;
        }

        .item-1 {
            flex-grow: 0;
            flex-shrink: 0;
            width: 40px;
        }

        .pad-xs {
            padding-left: 2px !important;
            padding-right: 2px !important;
            padding-top: 0 !important;
            padding-bottom: 0 !important;
            margin-top: 0 !important;
            margin-bottom: 0 !important;
            vertical-align: middle !important;
        }
    </style>
@endsection
