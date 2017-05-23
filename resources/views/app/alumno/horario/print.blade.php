@extends('print.layout')
@section('title', 'Horario - ' . $alumno->NombreCompleto)

{{--Content--}}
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
            <div class="col-xs-8">
                <h2>Horario personalizado
                    <small>{{$semestre->Semestre}}</small>
                </h2>
            </div>
            <div class="col-xs-4 pull-right">
                <div class="text-right">
                    {{Carbon::now()}}
                    <br>
                    {{user()->getId()}}
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-8">
                <h4>{{$alumno->NombreCompleto}}
                    <small>{{$alumno->getId()}}</small>
                </h4>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-4">
                <p>
                    <strong>Escuela: </strong>{{$alumno->escuela->nombre}}
                </p>
            </div>
            <div class="col-xs-4">
                <p><strong>Currícula: </strong>{{$alumno->Curricula}}</p>
            </div>
        </div>
        <div class="panel-body">
            <div class="row">
                <h2>Listado de Cursos</h2>
                <table class="table table-bordered table-condensed" style="font-size: 12px">
                    <tbody>
                    @foreach($titulos as $key=>$titulo)
                        <tr>
                            <th style="background-color: {{$titulo->first()->color}}" width="5%">
                                [{{sprintf('%02d', $key)}}]
                            </th>
                            <th colspan="6"
                                width="95%">{{utf8_encode($titulo->first()?$titulo->first()->nombre_curso:'??')}}</th>
                        </tr>
                        <tr>
                            <th style="background-color: {{$titulo->first()->color}}"></th>
                            <th width="10%">Teoría</th>
                            <th width="5%">{{$titulo->where('TipoHora','T')->first()?$titulo->where('TipoHora','T')->first()->Seccion:'??'}}</th>
                            <td>{{utf8_encode($titulo->where('TipoHora','T')->first()?$titulo->where('TipoHora','T')->first()->docente:'??')}}</td>
                            <th width="10%">Práctica</th>
                            <th width="5%">{{$titulo->where('TipoHora','P')->first()?$titulo->where('TipoHora','P')->first()->Grupo:'??'}}</th>
                            <td>{{utf8_encode($titulo->where('TipoHora','P')->first()?$titulo->where('TipoHora','P')->first()->docente:'??')}}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="row">
                <h2>Mi Horario</h2>
                <table class="table table-bordered table-condensed" style="font-size: 12px">
                    <thead>
                    <tr class="bold">
                        <th width="10%">HORA</th>
                        <th width="15%">LUNES</th>
                        <th width="15%">MARTES</th>
                        <th width="15%">MIERCOLES</th>
                        <th width="15%">JUEVES</th>
                        <th width="15%">VIERNES</th>
                        <th width="15%">SABADO</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php
                    $hora = 7;
                    $index = 1;
                    ?>
                    @if(count($horario)>0)
                        @for($i = 0; $i < 15; $i++)
                            <tr>
                                <td style="white-space: nowrap; vertical-align: middle" class="text-center">
                                    {{$i+7}}:00 - {{$i+8}}:00
                                </td>
                                @for($j = 0; $j < 6; $j++)
                                    {{-- */; $x = $horario->get(($i+1) + ($j*15)); /* --}}
                                    <td class="text-center pad-no"
                                        style="vertical-align: middle;height: {{100/(count($x)?:1)}}%;">

                                        @if (is_array($x) || is_object($x))
                                            @foreach($x as $curso)
                                                <div style="background-color: {{$curso->color}}; color: #000;
                                                        height: {{100/(count($x)?:1)}}%; vertical-align: middle; padding: 2px">
                                                    [{{sprintf('%02d', $curso->Numero)}}] [{{$curso->Ambiente}}
                                                    - {{$curso->TipoHora}}]
                                                </div>
                                            @endforeach
                                        @endif
                                    </td>
                                @endfor
                            </tr>
                        @endfor
                    @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
{{--Custom Imports--}}
@section('css')
    <style>
        td, th {
            border-color: #7f7f7f !important;
        }
        .row {
            page-break-inside: avoid !important;
        }
    </style>
@endsection
@section('js')

@endsection