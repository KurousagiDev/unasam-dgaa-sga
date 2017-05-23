@extends('layout.principal')
@section('pagetitle', 'Horario - ' . $alumno->NombreCompleto)

{{--Content--}}
@section('content')

    <div class="row">
        <div class="col-md-8 col-md-offset-2">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <div class="panel-control">
                        <a href="{{route('alumno.horario.show', [$alumno,'semestre'=>$semestre->Semestre, 'pdf' => true])}}"
                           target="_blank"
                           class="btn btn-default">
                            <i class="fa fa-print fa-fw"></i> Imprimir
                        </a>
                    </div>
                    <h2 class="panel-title">Mi horario: {{$semestre->Semestre}}</h2>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <h3>Listado de cursos</h3>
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
                        <h3>Horario</h3>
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
        </div>
    </div>
@endsection
{{--Custom Imports--}}
@section('css')

@endsection
@section('js')

@endsection