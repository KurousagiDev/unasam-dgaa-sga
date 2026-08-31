@extends('print.layout')

@section('title', 'Horario - ' . $semestre)

@section('content')
    @foreach ($ambientes as $ambiente)
        <div class="container" style="page-break-after: always">
            <div class="row">
                <div class="col-xs-4">
                    <img src="{{ public_path() . '/images/logo_frase_md.png' }}"
                         style="float: left;"
                         width="175px" height="40px" alt="Unasam">
                </div>
                <div class="col-xs-4">
                </div>
                <div class="col-xs-4">
                    <div class="text-center pull-right"><b>Vicerrectorado académico</b> <br>
                        <small> Oficina General de Estudios</small>
                    </div>
                </div>
            </div>
            <hr>
            <div class="row">
                <div class="col-xs-2">
                </div>
                <div class="col-xs-8 text-center">
                    <h1 class="pad-no mar-no">{{ $ambiente->Ambiente }}
                    </h1>
                    <h2>{{ $semestre }}</h2>
                </div>
                <div class="col-xs-2 pull-right" style="font-size 10px">
                    <div class="text-right">
                        {{ Carbon::now() }}
                        <br>
                        {{ user()->getId() }}
                    </div>
                </div>
            </div>

            <div class="row" style="page-break-after: always">
                <table class="table table-bordered table-condensed" width="100%" style="font-size: 9px">
                    <tr>
                        <th>Hora</th>
                        <th>Lunes</th>
                        <th>Martes</th>
                        <th>Miércoles</th>
                        <th>Jueves</th>
                        <th>Viernes</th>
                        <th>Sábado</th>
                    </tr>
                    <?php
                    $horasProgramadas = DB::connection('sqlsrv')->select('spIT_CAReporteHorarioAmbienteNuevo ?,?,?', [$sede, $semestre, $ambiente->Ambiente]);
                    ?>
                    @if (!is_null($horasProgramadas))
                        @foreach ($horasProgramadas as $hora)
                            <tr style="font-size: 8px">
                                <td class="text-center"
                                    style="background: {{ substr($hora->horario, 0, 7) }}">{{ encode($hora->horario) }}</td>
                                <td width="14.28%" class="text-center"
                                    style="background: {{ substr($hora->lunes, 0, 7) }}">{{ encode(substr($hora->lunes, 7)) }}</td>
                                <td width="14.28%" class="text-center"
                                    style="background: {{ substr($hora->martes, 0, 7) }}">{{ encode(substr($hora->martes, 7)) }}</td>
                                <td width="14.28%" class="text-center"
                                    style="background: {{ substr($hora->miercoles, 0, 7) }}">{{ encode(substr($hora->miercoles, 7)) }}</td>
                                <td width="14.28%" class="text-center"
                                    style="background: {{ substr($hora->jueves, 0, 7) }}">{{ encode(substr($hora->jueves, 7)) }}</td>
                                <td width="14.28%" class="text-center"
                                    style="background: {{ substr($hora->viernes, 0, 7) }}">{{ encode(substr($hora->viernes, 7)) }}</td>
                                <td width="14.28%" class="text-center"
                                    style="background: {{ substr($hora->sabado, 0, 7) }}">{{ encode(substr($hora->sabado, 7)) }}</td>
                            </tr> 
                        @if ($hora->numeroloco == 113)
                            <tr style="background-color: #c8c8c8; color: #000000;" class="text-center">
                                <td colspan="7">
                                    <h4 style="font-weight: medium; margin: 0; font-family: 'Ubuntu Condensed';">Descanso</h4>
                                </td>
                            </tr>
                        @endif
                        @if ($hora->numeroloco == 6)
                            <tr style="background-color: #8e8d96; color: #fff;" class="text-center">
                                <td colspan="7">
                                    <h4 style="font-weight: bold; margin: 0; font-family: 'Ubuntu Condensed';">REFRIGERIO</h4>
                                </td>
                            </tr>
                        @endif
                        @if ($hora->numeroloco == 119)
                            <tr style="background-color: #c8c8c8; color: #000000;" class="text-center">
                                <td colspan="7">
                                    <h4 style="font-weight: medium; margin: 0; font-family: 'Ubuntu Condensed';">Descanso</h4>
                                </td>
                            </tr>
                        @endif
                        @endforeach
                    @endif
                </table>
            </div>
        </div>
    @endforeach
@endsection
@section('css')
    <style>
        td,
        th,
        tr,
        thead,
        tbody {
            border-color: #7f7f7f !important;
        }
    </style>
@endsection
