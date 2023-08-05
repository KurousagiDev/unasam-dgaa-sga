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
                    <h2 class="pad-no mar-no">Horario por ambiente</h2>
                </div>
                <div class="col-xs-4">
                    <h5 class="text-center pull-right">Vicerrectorado académico <br>
                        <small> Oficina General de Estudios</small>
                    </h5>
                </div>
            </div>
            <hr>
            <div class="row">
                <div class="col-xs-5">
                    <h3 class="pad-no mar-no">{{ $ambiente->Ambiente }}
                        <small>Ambiente</small>
                    </h3>
                </div>
                <div class="col-xs-5">
                    <h4 class="pad-no mar-no">Horarios
                        <small>{{ $semestre }}</small>
                    </h4>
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
