@extends('print.layout')

@section('title', 'Horario')

@section('content')
    @foreach($escuelas as $escuela)
        @foreach($escuela->curriculas as $curricula)
            <div class="container" style="page-break-after: always">
                @foreach($curricula['ciclos_new'] as $ciclo)
                    @foreach($ciclo['horarios'] as $horario)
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
                            <div class="col-xs-10">
                                <h2>{{$escuela->nombre}}
                                    <small>Ciclo: {{$ciclo['ciclo']}}</small>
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
                                    <small>{{$semestre->Semestre}}</small>
                                </h3>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-xs-4">
                                <h4>Sección: {{$horario['seccion']}}</h4>
                            </div>
                            <div class="col-xs-4">
                                <h4>Currícula: {{$escuela->curricula}}</h4>
                            </div>
                        </div>
                        <div class="row" style="page-break-after: always">

                            <table class="table table-bordered table-condensed" style="border-color: #7f7f7f">
                                <thead>
                                <tr>
                                    <th style="border-color: #7f7f7f"><b>Nro</b></th>
                                    <th style="border-color: #7f7f7f">&nbsp;&nbsp;</th>
                                    <th style="border-color: #7f7f7f"><b>Código</b></th>
                                    <th style="border-color: #7f7f7f"><b>Curso</b></th>
                                    <th style="border-color: #7f7f7f"><b>Docente</b></th>
                                    <th style="border-color: #7f7f7f"><b>Cre</b></th>
                                    <th style="border-color: #7f7f7f"><b>Ht</b></th>
                                    <th style="border-color: #7f7f7f"><b>Hp</b></th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($horario['cabecera'] as $key=>$cabecera)
                                    <tr>
                                        <td style="background:{{$cabecera->codigo }}">{{$key +1 }}</td>
                                        <td style="background:{{$cabecera->codigo }}"></td>
                                        <td style="border-color: #7f7f7f">{{$cabecera->curso }}</td>
                                        <td style="border-color: #7f7f7f">{{encode($cabecera->nombrecurso) }}</td>
                                        <td style="border-color: #7f7f7f">{{encode($cabecera->nombrecompleto) }}</td>
                                        <td style="border-color: #7f7f7f">{{$cabecera->creditos }}</td>
                                        <td style="border-color: #7f7f7f">{{$cabecera->horasteoria }}</td>
                                        <td style="border-color: #7f7f7f">{{$cabecera->horaspractica }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                            <br>
                            @if($escuela->horario())
                                @if(!$escuela->horario()->validado)
                                    <div style="position: absolute; padding-left: 20px" class="rotate">
                                        <h1 class="text-danger" style="font-size: 150px; opacity: 0.5">Horario <br>no validado
                                        </h1>
                                    </div>
                                @endif
                            @else
                                <div style="position: absolute; padding-left: 20px" class="rotate">
                                    <h1 class="text-danger" style="font-size: 150px; opacity: 0.5">Horario <br>no validado
                                    </h1>
                                </div>
                            @endif
                            <table class="table table-bordered table-condensed"
                                style="border-color: #7f7f7f; page-break-inside: avoid">
                                <thead>
                                <tr>
                                    <th class="text-center" style="border-color: #7f7f7f">Hora</th>
                                    <th class="text-center" style="border-color: #7f7f7f">Lunes</th>
                                    <th class="text-center" style="border-color: #7f7f7f">Martes</th>
                                    <th class="text-center" style="border-color: #7f7f7f">Miércoles</th>
                                    <th class="text-center" style="border-color: #7f7f7f">Jueves</th>
                                    <th class="text-center" style="border-color: #7f7f7f">Viernes</th>
                                    <th class="text-center" style="border-color: #7f7f7f">Sábado</th>
                                    <th class="text-center" style="border-color: #7f7f7f">Domingo</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($horario['cuerpo'] as $key=>$cuerpo)
                                    <tr>
                                        <td width="12.5%" class="text-center"
                                            style="background: {{substr($cuerpo->horario,0,7)}}">{{$cuerpo->horario}}</td>
                                        <td width="12.5%" class="text-center"
                                            style="background: {{substr($cuerpo->lunes,0,7)}}">{{substr($cuerpo->lunes,7) }}</td>
                                        <td width="12.5%" class="text-center"
                                            style="background: {{substr($cuerpo->martes,0,7)}}">{{substr($cuerpo->martes,7) }}</td>
                                        <td width="12.5%" class="text-center"
                                            style="background: {{substr($cuerpo->miercoles,0,7)}}">{{substr($cuerpo->miercoles,7) }}</td>
                                        <td width="12.5%" class="text-center"
                                            style="background: {{substr($cuerpo->jueves,0,7)}}">{{substr($cuerpo->jueves,7) }}</td>
                                        <td width="12.5%" class="text-center"
                                            style="background: {{substr($cuerpo->viernes,0,7)}}">{{substr($cuerpo->viernes,7) }}</td>
                                        <td width="12.5%" class="text-center"
                                            style="background: {{substr($cuerpo->sabado,0,7)}}">{{substr($cuerpo->sabado,7) }}</td>
                                        <td width="12.5%" class="text-center"
                                            style="background: {{substr($cuerpo->domingo,0,7)}}">{{substr($cuerpo->domingo,7) }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endforeach
                @endforeach
            </div>
        @endforeach
    @endforeach
@endsection
@section('css')
    <style>
        td {
            border-color: #7f7f7f !important;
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