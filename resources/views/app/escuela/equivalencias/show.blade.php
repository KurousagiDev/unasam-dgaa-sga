@extends('print.layout')

@section('title', 'Plan curricular - ' . $escuela->abreviatura)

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
            <div class="col-xs-10">
                <h2>{{$escuela->nombre}}</h2>
            </div>
            <div class="col-xs-2 pull-right">
                <div class="text-right">
                    {{Carbon::now()}}
                    <br>
                    {{user()?user()->getId():'Invitado'}}
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-8">
                <h3>Curricula
                    <small>{{$curricula}}</small>
                </h3>
            </div>
        </div>

        <div class="row" style="page-break-after: always">
            <table width="100%" class="table table-bordered table-condensed">
                @if($cursos->count()>0)
                    @if($tipo=='simple')
                        <thead>
                        <tr>
                            <th class="leftText" style='width:70px'>Código</th>
                            <th class='leftText'>Curso</th>
                            <th style='width:30px'>Cred</th>
                            <th style='width:10px'>></th>
                            <th class="leftText" style='width:70px'>Código</th>
                            <th class='leftText'>Curso</th>
                            <th style='width:30px'>Cred</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($cursos as $k=>$curso)
                            <tr>
                                <td>{{$curso->curricula.' '.$curso->cursito}}</td>
                                <td>{{$curso->nombre}}</td>
                                <td class="rightText">{{$curso->numerocreditos}}</td>
                                <td class="centerText"> ></td>
                                <td>{{$curso->curriculaequivalente.' '.$curso->cursitoequivalente}}</td>
                                <td>{{utf8_encode($curso->nombrecurso)}}</td>
                                <td class="rightText">{{$curso->numerocreditosequivalentes}}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    @else
                        <tr>
                            <th class="leftText" style='width:70px'>Código</th>
                            <th class='leftText'>Curso</th>
                            <th style='width:30px'>Cred</th>
                        </tr>

                        @foreach ($cursos as $k=>$curso)
                            <tr>
                                <td>{{$curso->planestudios.' '.$curso->cursito}}</td>
                                <td>{{utf8_encode($curso->nombrecurso)}}</td>
                                <td class="rightText">{{$curso->numerocreditos}}</td>

                            </tr>
                            <tr>
                                <td style="padding-left: 20px">{{$curso->cursito1}}</td>
                                <td style="padding-left: 20px">{{$curso->nombrecursoequivalente1}}</td>
                                <td class="rightText">{{$curso->creditos1}}</td>
                            </tr>
                            <tr>
                                <td style="padding-left: 20px">{{$curso->cursito2}}</td>
                                <td style="padding-left: 20px">{{utf8_encode($curso->nombrecursoequivalente2)}}</td>
                                <td class="rightText">{{$curso->creditos2}}</td>
                            </tr>
                        @endforeach
                    @endif
                @else
                    <div class="alert alert-info">
                        No hay cursos en esta currícula que sean equivalencias
                        <strong>{{$tipo}}s.</strong>
                    </div>
                @endif

            </table>
        </div>
    </div>
@endsection
@section('css')
    <style>
        tr {
            page-break-inside: avoid !important;
        }
    </style>
@endsection
