@extends('layout.principal')
@section('pagetitle', 'Horario - ' . $alumno->NombreCompleto)

{{--Cabecera--}}
@section('title')
    <h1 class="page-header text-overflow">
        Horario: {{$semestre->Semestre}}
    </h1>
@endsection

{{--Content--}}
@section('content')

    <div class="row">
        <div class="panel panel-bordered-primary">
            <div class="panel-heading">
                <h2 class="panel-title">Mi horario: {{$semestre->Semestre}}</h2>
            </div>
            <div class="panel-body">
                <div class="row">
                    <table class="table table-bordered table-condensed" style="font-size: 11px">
                        <thead>
                        <tr class="bold">
                            <th>HORA</th>
                            <th>LUNES</th>
                            <th>MARTES</th>
                            <th>MIERCOLES</th>
                            <th>JUEVES</th>
                            <th>VIERNES</th>
                            <th>SABADO</th>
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
                                    <td style="white-space: nowrap">{{$i+7}}:00 - {{$i+8}}:00</td>
                                    @for($j = 0; $j < 6; $j++)
                                        <td class="text-center pad-no">
                                            {{-- */; $x = $horario->get(($i+1) + ($j*15)); /* --}}
                                            @if (is_array($x) || is_object($x))
                                                @foreach($x as $curso)
                                                    <div style="background-color: {{$curso->color}}; color: #000">
                                                        {{utf8_encode($curso->nombre_curso)}} <br>[{{$curso->Ambiente}}]
                                                        ({{$curso->Seccion}}-{{$curso->Grupo}}) - {{$curso->TipoHora}}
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
@endsection
{{--Custom Imports--}}
@section('css')

@endsection
@section('js')

@endsection