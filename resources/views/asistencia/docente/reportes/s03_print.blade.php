@extends('print.layout')
@section('content')
    <div class="container" style="border-style: groove;">
        <div class="row" style="border-style: groove;">

            <table class="table table-bordered table-condensed" style="font-size: 11px">
                <thead>
                <tr>
                    <th colspan="1" rowspan="3" class="text-center" width="15%">
                        <img src="{{ public_path() .'/images/logo_fras_lg.png'}}" style="height: 60px">
                    </th>
                    <th class="text-center" colspan="11">FORMATO CONSOLIDADO DE CONTROL DE ASISTENCIA A CLASE</th>
                    <th rowspan="3" class="text-center" width="15%">
                        <img src="{{ public_path() .'/images/logo_ogev_md.png'}}" style="height: 82px">
                    </th>
                </tr>
                <tr>
                    <th style="text-align: right;" colspan="4">FACULTAD:</th>
                    <th colspan="7">{{$nombre_esc->facultad->nombre}}</th>
                </tr>
                <tr>
                    <th style="text-align: right;" colspan="4">DEPARTAMENTO ACADÉMICO DEL DOCENTE:</th>
                    <th colspan="7">{{$nombre_curso->departamento->nombre}}</th>
                </tr>
                <tr>
                    <th class="bg-gray-dark text-right">SEMESTRE</th>
                    <td class="bg-gray-dark" width="10%">{{$semestre}}</td>
                </tr>
                <tr>
                    <th class="bg-gray-dark text-center" style="vertical-align: middle;" rowspan="2">DOCENTE</th>
                    <th class="text-center" style="vertical-align: middle;" width="20%" rowspan="2">{{encode($trabajador->trabajador->NombreCompleto)}}</th>
                    <th class="bg-gray-dark text-center" style="vertical-align: middle;" rowspan="2" width="12%">ASIGNATURA</th>
                    <th class=" text-center" colspan="6">{{encode($nombre_curso->Nombre)}}</th>
                    <th class="bg-gray-dark text-center" width="8%">ESCUELA</th>
                    <th class=" text-center" colspan="3">{{$nombre_esc->nombre}}</th>
                </tr>
                <tr>
                    <th class="bg-gray-dark text-center" width="8%">CRÉDITOS</th>
                    <th class="text-center">{{$nombre_curso->NumeroCreditos}}</th>
                    <th class="bg-gray-dark text-center" width="8%">TEORÍA</th>
                    <th class="text-center">{{$nombre_curso->HorasTeoria}}</th>
                    <th class="bg-gray-dark text-center" width="8%">PRACTICA</th>
                    <th class="text-center">{{$nombre_curso->HorasPractica}}</th>
                    <th class="bg-gray-dark text-center" width="9%">MATRICULADOS</th>
                    <th class="text-center">{{$alumnos->count()}}</th>
                    <th class="bg-gray-dark text-center" width="12%">SESIONES PROGRAMADAS</th>
                    <th class="text-center" width="1%">{{$total_clases}}</th>
                </tr>
                </thead>
            </table>
        </div>


        <div class="row">
            <div class="col-xs-12">
                <table class="table table-bordered table-condensed" style="font-size: 10px">
                    <thead>
                    <tr>
                        <th class="text-center bg-gray-dark centrar" rowspan="2">N°</th>
                        <th class="text-center bg-gray-dark centrar" rowspan="2">CÓDIGO</th>
                        <th class="text-center bg-gray-dark centrar" rowspan="2">APELLIDOS Y NOMBRES</th>
                        @foreach ($alumnos->first()->sesiones->sortBy('numero_semana')->groupBy('numero_semana') as $semana => $sesiones)
                            <th class="text-center bg-gray-dark" colspan="{{ $sesiones->count() }}">
                                {{ $semana }}
                            </th>
                        @endforeach
                        <th class="text-center bg-gray-dark centrar colorborde" colspan="4"
                            style="white-space: nowrap">
                            Clases Efectivas
                        </th>
                        <th class="text-center bg-gray-dark centrar colorborde" colspan="4"
                            style="white-space: nowrap">
                            Clases Lectivas
                        </th>
                    </tr>

                    <tr>

                        @foreach ($alumnos->first()->sesiones->sortBy('numero_semana')->groupBy('numero_semana') as $semana => $sesiones)
                            @foreach ($sesiones->sortBy('clase_id') as $sesion)
                                <th class="text-center bg-gray-dark">
                                    {{ $sesion->numero_sesion }}
                                </th>
                            @endforeach
                        @endforeach
                        <th class="text-center bg-gray-dark centrar colorborde" width="2%">P</th>
                        <th class="text-center bg-gray-dark centrar" width="4%">%</th>
                        <th class="text-center bg-gray-dark centrar" width="2%">A</th>
                        <th class="text-center bg-gray-dark centrar" width="4%">%</th>

                        <th class="text-center bg-gray-dark centrar colorborde" width="2%">P</th>
                        <th class="text-center bg-gray-dark centrar" width="4%">%</th>
                        <th class="text-center bg-gray-dark centrar" width="2%">A</th>
                        <th class="text-center bg-gray-dark centrar" width="4%">%</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($alumnos as $k=>$alumno)
                        <tr>
                            <td>{{$k+1}}</td>
                            <td>{{$alumno->Alumno}}</td>
                            <td style="white-space: nowrap">{{encode($alumno->NombreCompleto)}}</td>
                            @foreach ($alumnos->first()->sesiones->sortBy('numero_semana')->groupBy('numero_semana') as $semana => $sesiones)
                                @foreach ($sesiones->sortBy('clase_id') as $sesion)
                                    <td class="text-center" style="vertical-align: middle; padding: 2px">
                                        @if ($alumno->inasistencias->whereLoose('clase_id', $sesion->clase_id)->whereLoose('Rendimiento', $alumno->Rendimiento)->first())
                                            @if ($alumno->inasistencias->whereLoose('clase_id', $sesion->clase_id)->whereLoose('Rendimiento', $alumno->Rendimiento)->first()->estado == '-')
                                                -
                                            @else
                                                @if ($alumno->inasistencias->whereLoose('clase_id', $sesion->clase_id)->whereLoose('Rendimiento', $alumno->Rendimiento)->first()->estado == 'P')
                                                        P
                                                @else
                                                        A
                                                @endif
                                            @endif
                                        @endif
                                    </td>
                                @endforeach
                            @endforeach
                            <td class="text-center colorborde" style="vertical-align: middle;">
                                {{$alumno->inasistencias->whereLoose('Rendimiento',$alumno->Rendimiento)->whereLoose('estado','P')->count()}}
                            </td>
                            <td class="text-center" style="vertical-align: middle;">
                                {{round($alumno->inasistencias->whereLoose('Rendimiento',$alumno->Rendimiento)->whereLoose('estado','P')->count()/($alumno->clasesdictadas==0?1:$alumno->clasesdictadas)*100,2)}}
                                %
                            </td>
                            <td class="text-center" style="vertical-align: middle;">
                                {{$alumno->inasistencias->whereLoose('Rendimiento',$alumno->Rendimiento)->whereLoose('estado','A')->count()}}
                            </td>
                            <td class="text-center" style="vertical-align: middle;">
                                {{100-(round($alumno->inasistencias->whereLoose('Rendimiento',$alumno->Rendimiento)->whereLoose('estado','P')->count()/($alumno->clasesdictadas==0?1:$alumno->clasesdictadas)*100,2))}}
                                %
                            </td>
                            <td class="text-center colorborde" style="vertical-align: middle;">
                                {{$alumno->inasistencias->whereLoose('Rendimiento',$alumno->Rendimiento)->whereLoose('estado','P')->count()}}
                            </td>
                            <td class="text-center" style="vertical-align: middle;">
                                {{round(($alumno->inasistencias->whereLoose('Rendimiento',$alumno->Rendimiento)->whereLoose('estado','P')->count())/($total_clases)*100,2)}}
                                %
                            </td>
                            <td class="text-center" style="vertical-align: middle;">
                                {{$alumno->inasistencias->whereLoose('Rendimiento',$alumno->Rendimiento)->whereLoose('estado','A')->count()}}
                            </td>
                            <td class="text-center" style="vertical-align: middle;">
                                {{round(($alumno->inasistencias->whereLoose('Rendimiento',$alumno->Rendimiento)->whereLoose('estado','A')->count())/($total_clases)*100,2)}}
                                %
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>

            </div>
        </div>
    </div>

@endsection
@section('css')
    <style>
        td, th, thead, tr, tfoot {
            page-break-inside: avoid !important;
        }

        .centrar {
            vertical-align: middle !important;
            font-size: 13px !important;
        }

        .colorborde {
            border-left: 2px ridge lightblue !important;
        }
    </style>
@endsection