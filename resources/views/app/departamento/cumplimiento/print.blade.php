@extends('print.layout')

@section('title', 'Supervisión del cumplimiento de ingreso de recursos al SGA - ' . $semestre . ' - ' . $departamento_academico->nombre)

{{--Contenido--}}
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
                <h1>Supervisión del cumplimiento de ingreso de recursos al SGA
                    <small>{{$semestre}}</small>
                </h1>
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
                <h3>{{$departamento_academico->nombre}}
                    <small>Departamento Académico</small>
                </h3>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
                <h4>Listado general de docentes</h4>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-md-12">
                        <table class="table table-bordered table-hover table-condensed pad-top" id="docentes_table"
                               style="font-size: 11px; text-align: center">
                            <thead>
                            <tr class="bg-gray">
                                <th width="40%">Docente</th>
                                <th width="10%">Legajo</th>
                                <th>Sílabos</th>
                                <th>Fórmulas</th>
                                <th>Notas</th>
                                <th width="10%">40 horas</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($docentes as $docente)
                                <tr>
                                    <td class="text-left">{{$docente->NombreCompleto}}</td>
                                    <td>
                                        @if($docente->legajo)
                                            <span class="label label-table label-mint">Llenado</span>
                                        @else
                                            <span class="label label-md label-danger">No llenado</span>
                                        @endif
                                    </td>
                                    <td>
                                        {{$docente->silabo['silabos'] }}/{{$docente->silabo['total'] }}
                                        -
                                        {{round($docente->silabo['silabos']*100/$docente->silabo['total'],2) }}%
                                        <div class="progress progress-sm">
                                            <div style="width: {{round($docente->silabo['silabos']*100/$docente->silabo['total'],2)}}%"
                                                 class="progress-bar"
                                                 :class="obtenerClase(docente.silabo.silabos, docente.silabo.total)">
                                                {{round($docente->silabo['silabos']*100/$docente->silabo['total'],2) }}
                                                %
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        {{$docente->silabo['formulas'] }}/{{$docente->silabo['total'] }}
                                        -
                                        {{round($docente->silabo['formulas']*100/$docente->silabo['total'],2) }}%
                                        <div class="progress progress-sm">
                                            <div style="width: {{round($docente->silabo['formulas']*100/$docente->silabo['total'],2)}}%"
                                                 class="progress-bar"
                                                 :class="obtenerClase(docente.silabo.formulas, docente.silabo.total)">
                                                {{round($docente->silabo['formulas']*100/$docente->silabo['total'],2) }}
                                                %
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        {{$docente->silabo['notas'] }}/{{$docente->silabo['total'] }}
                                        -
                                        {{round($docente->silabo['notas']*100/$docente->silabo['total'],2) }}%
                                        <div class="progress progress-xs">
                                            <div style="width: {{round($docente->silabo['notas']*100/$docente->silabo['total'],2)}}%"
                                                 class="progress-bar"
                                                 :class="obtenerClase(docente.silabo.notas, docente.silabo.total)">
                                                {{round($docente->silabo['notas']*100/$docente->silabo['total'],2) }}
                                                %
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        @if($docente->actividad_semestral)
                                            <span class="label label-table label-mint">Llenado</span>
                                        @else
                                            <span class="label label-md label-danger">No llenado</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('css')
    <style>
        .label {
            padding: 5px !important;
            font-size: 100%;
        }

        td {
            vertical-align: middle !important;
        }
    </style>
@endsection
