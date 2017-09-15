@extends('print.layout')

@section('title', 'Horario - ' . $ambiente->Ambiente)

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-xs-12">
                <img src="{{ public_path() .'/images/logo_frase_md.png'}}"
                     style="float: left;"
                     width="350px" height="90px" alt="Unasam">
                <h4 class="text-center pull-right">Vicerrectorado académico <br>
                    <small> Oficina General de Estudios</small>
                </h4>
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-xs-12">
                <h1>Horario por ambiente</h1>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-10">
                <h2>{{$ambiente->Ambiente}}
                    <small>Ambiente</small>
                </h2>
            </div>
            <div class="col-xs-2 pull-right">
                <div class="text-right">
                    {{Carbon::now()}}
                    <br>
                    {{user()->getId()}}
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-8">
                <h3>Horarios
                    <small>{{$semestre}}</small>
                </h3>
            </div>
        </div>
        <hr>
        <div class="row" style="page-break-after: always">
            <table class="table table-bordered table-condensed" style="min-width:1000px;max-width:1000px;width:1000px">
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
                $horasProgramadas = DB::connection('sqlsrv')->select("spIT_CAReporteHorarioAmbienteNuevo ?,?,?", array($sede, $semestre, $ambiente->Ambiente));
                ?>
                @if(!is_null($horasProgramadas))
                    @foreach($horasProgramadas as $hora)
                        <tr>
                            <td class="text-center"
                                style="background: {{substr($hora->horario,0,7)}}">{{utf8_encode($hora->horario)}}</td>
                            <td width="14.28%" class="text-center"
                                style="background: {{substr($hora->lunes,0,7)}}">{{utf8_encode(substr($hora->lunes,5)) }}</td>
                            <td width="14.28%" class="text-center"
                                style="background: {{substr($hora->martes,0,7)}}">{{utf8_encode(substr($hora->martes,9)) }}</td>
                            <td width="14.28%" class="text-center"
                                style="background: {{substr($hora->miercoles,0,7)}}">{{utf8_encode(substr($hora->miercoles,7)) }}</td>
                            <td width="14.28%" class="text-center"
                                style="background: {{substr($hora->jueves,0,7)}}">{{utf8_encode(substr($hora->jueves,7)) }}</td>
                            <td width="14.28%" class="text-center"
                                style="background: {{substr($hora->viernes,0,7)}}">{{utf8_encode(substr($hora->viernes,7)) }}</td>
                            <td width="14.28%" class="text-center"
                                style="background: {{substr($hora->sabado,0,7)}}">{{utf8_encode(substr($hora->sabado,7)) }}</td>
                        </tr>

                    @endforeach
                @endif
            </table>
        </div>
    </div>
@endsection
@section('css')
    <style>
        td, th, tr, thead, tbody {
            border-color: #7f7f7f !important;
        }
    </style>
@endsection