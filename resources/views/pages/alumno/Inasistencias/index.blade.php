@extends('layout.principal')

@section('title')
    <h1 class="page-header text-overflow">Reportes: {{utf8_encode($alumno->NombreCompleto)}}
        <small>{{$alumno->getId()}}</small>
    </h1>
    <h1 class="page-header text-overflow">Escuela: {{utf8_encode($alumno->escuela->nombre)}} </h1>
@endsection
@section('content')
    <div class="panel panel-bordered-primary">
        <div class="panel-heading">
            <h3 class="panel-title">Consolidado de Control de Asistencia del Estudiante</h3>
        </div>
        <div class="panel-body">
            <div class="row">
                <div class="col-md-4">
                    <table class="table table-bordered" style="font-size: 13px">
                        <thead>
                        <th colspan="4" style="font-size: 13px">Leyenda</th>
                        </thead>
                        <tr>
                            <td>
                                <table class="table table-bordered" style="font-size: 13px; float: left;">
                                    <tr>
                                        <td>
                                            <button class="btn btn-xs btn-info btn-rounded" disabled>P</button>
                                        </td>
                                        <td>Presente</td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <button class="btn btn-xs btn-danger btn-rounded" disabled>A</button>
                                        </td>
                                        <td>Ausente</td>

                                    </tr>
                                </table>
                            </td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-4">
                    <td>
                        <table class="table table-bordered" style="font-size: 13px; float: left;">
                            <tr>
                                <td class="text-bold" style="white-space: nowrap">Clases Efectivas</td>
                                <td style="white-space: nowrap">Son las clases dictadas</td>
                            </tr>
                            <tr>
                                <td class="text-bold" style="white-space: nowrap">Clases Lectivas</td>
                                <td style="white-space: nowrap">Es el total de clases programadas durante el
                                    semestre
                                </td>
                            </tr>
                        </table>
                    </td>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <table class="table table-bordered table-condensed" style="font-size: 12px">
                        <thead>
                        <tr>
                            <th class="text-center bg-gray-dark" colspan="10">REPORTE DEL CONSOLIDADO DE ASISTENCIAS A
                                CLASES
                            </th>
                        </tr>
                        </thead>
                    </table>
                </div>
            </div>
            @foreach($cursos as $curso)
                <div class="row">
                    <div class="col-md-12">
                        <h4>{{$curso->curso->Nombre}}</h4>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="table-responsive">
                            <table class="table table-bordered table-condensed" style="font-size: 10px">
                                <thead>
                                <tr>
                                    <th class="text-center bg-gray-dark centrar" width="10%">Semanas</th>
                                    @foreach($num_semana as $semana)
                                        <th class="text-center bg-gray-dark"
                                            colspan="{{count($curso->sesiones)}}">{{$semana->numero_semana}}</th>
                                    @endforeach
                                    <th class="text-center bg-gray-dark centrar colorborde" colspan="4"
                                        style="white-space: nowrap">Clases Efectivas
                                    </th>
                                    <th class="text-center bg-gray-dark centrar colorborde" colspan="4"
                                        style="white-space: nowrap">Clases Lectivas
                                    </th>

                                </tr>
                                <tr>
                                    <th class="text-center bg-gray-dark centrar">Sesiones</th>
                                    @foreach($num_semana as $semana)
                                        @foreach($curso->sesiones as $sesion)
                                            <th class="text-center bg-gray-dark">{{$sesion->numero_sesion}}</th>
                                        @endforeach
                                    @endforeach
                                    <th class="text-center bg-gray-dark centrar colorborde" width="4%">P</th>
                                    <th class="text-center bg-gray-dark centrar" width="4%">%</th>
                                    <th class="text-center bg-gray-dark centrar" width="4%">A</th>
                                    <th class="text-center bg-gray-dark centrar" width="4%">%</th>

                                    <th class="text-center bg-gray-dark centrar colorborde" width="4%">P</th>
                                    <th class="text-center bg-gray-dark centrar" width="4%">%</th>
                                    <th class="text-center bg-gray-dark centrar" width="4%">A</th>
                                    <th class="text-center bg-gray-dark centrar" width="4%">%</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td style="font-size: 12px">Asistencias</td>
                                    @foreach($num_semana as $semana)
                                        @foreach($curso->sesiones as $sesion)
                                            @if($inasistencias->whereLoose('numero_semana', $semana->numero_semana)->whereLoose('numero_sesion', $sesion->numero_sesion)->whereLoose('Rendimiento',$curso->Rendimiento)->first())
                                                <td class="text-center" style="vertical-align: middle; padding: 3px">
                                                    @if($inasistencias->whereLoose('numero_semana', $semana->numero_semana)->whereLoose('numero_sesion', $sesion->numero_sesion)->whereLoose('Rendimiento',$curso->Rendimiento)->first()->estado
                                                    =='-')
                                                        -
                                                    @else
                                                        @if($inasistencias->whereLoose('numero_semana', $semana->numero_semana)->whereLoose('numero_sesion', $sesion->numero_sesion)->whereLoose('Rendimiento',$curso->Rendimiento)->first()->estado
                                                        =='P')
                                                            <button class="btn btn-xs btn-info btn-rounded">P</button>
                                                        @else
                                                            <button class="btn btn-xs btn-danger btn-rounded">A</button>
                                                        @endif
                                                    @endif
                                                </td>
                                            @else
                                                <td>
                                                    @if(user()->administrador())
                                                        <i class="pli-horse icon-2x add-tooltip" data-toggle="tooltip"
                                                           data-original-title="Falta generar"></i>
                                                    @endif
                                                </td>
                                            @endif
                                        @endforeach
                                    @endforeach
                                    <td class="text-center colorborde" style="vertical-align: middle;">
                                        {{$inasistencias->whereLoose('Rendimiento',$curso->Rendimiento)->whereLoose('estado','P')->count()}}
                                    </td>
                                    <td class="text-center" style="vertical-align: middle;">
                                        {{round($inasistencias->whereLoose('Rendimiento',$curso->Rendimiento)->whereLoose('estado','P')->count()/($curso->clasesdictadas==0?1:$curso->clasesdictadas)*100,2)}}
                                        %
                                    </td>
                                    <td class="text-center" style="vertical-align: middle;">
                                        {{$inasistencias->whereLoose('Rendimiento',$curso->Rendimiento)->whereLoose('estado','A')->count()}}</td>
                                    <td class="text-center" style="vertical-align: middle;">
                                        {{round($inasistencias->whereLoose('Rendimiento',$curso->Rendimiento)->whereLoose('estado','A')->count()/($curso->clasesdictadas==0?1:$curso->clasesdictadas)*100,2)}}
                                        %
                                    </td>
                                    <td class="text-center colorborde" style="vertical-align: middle;">
                                        {{$inasistencias->whereLoose('Rendimiento',$curso->Rendimiento)->whereLoose('estado','P')->count()}}
                                    </td>
                                    <td class="text-center" style="vertical-align: middle;">
                                        {{round(($inasistencias->whereLoose('Rendimiento',$curso->Rendimiento)->whereLoose('estado','P')->count())/($curso->totalclases==0?1:$curso->totalclases)*100,2)}}
                                        %
                                    </td>
                                    <td class="text-center" style="vertical-align: middle;">
                                        {{$inasistencias->whereLoose('Rendimiento',$curso->Rendimiento)->whereLoose('estado','A')->count()}}</td>
                                    </td>
                                    <td class="text-center" style="vertical-align: middle;">
                                        {{round(($inasistencias->whereLoose('Rendimiento',$curso->Rendimiento)->whereLoose('estado','A')->count())/($curso->totalclases==0?1:$curso->totalclases)*100,2)}}
                                        %
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
@section('css')
    <style>
        td, th, thead, tr, tbody, table, tfoot {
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