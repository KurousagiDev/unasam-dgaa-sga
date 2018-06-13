@extends('print.layout')
@section('content')
    <div>
        <table class="table table-bordered table-condensed" style="font-size: 11px">
            <thead>
            <tr>
                <th colspan="1" rowspan="3" class="text-center" width="15%">
                    <img src="{{ public_path() .'/images/unasam-logo-bw.png'}}" style="height: 60px">
                </th>
                <th class="text-center" colspan="6">FORMATO DE CONTROL DE ASISTENCIA A CLASES</th>
            </tr>
            <tr>
                <th style="text-align: right;" colspan="3">FACULTAD:</th>
                <th colspan="3">{{$curso->escuela->facultad->nombre}}</th>
            </tr>
            <tr>
                <th style="text-align: right;" colspan="3" width="45%">DEPARTAMENTO ACADÉMICO:</th>
                <th colspan="3">{{$curso->datoscurso->departamento->nombre}}</th>
            </tr>
            <tr>
                <th class="bg-gray-dark">SEMESTRE</th>
                <td class="bg-gray-dark" width="10%">{{$curso->Semestre}}</td>
                <td colspan="5"></td>
            </tr>
            <tr>
                <th>Docente</th>
                <td colspan="6">{{utf8_encode($trabajador->NombreCompleto)}}</td>
            </tr>
            <tr>
                <th>Asignatura</th>
                <td colspan="4" width="60%">{{utf8_encode($curso->datoscurso->Nombre)}}</td>
                <th>Créditos</th>
                <td>{{utf8_encode($curso->datoscurso->NumeroCreditos)}}</td>
            </tr>
            <tr>
                <th>Escuela</th>
                <td colspan="4" width="60%">{{strtoupper($curso->escuela->nombre)}}</td>
                <th>Grupo</th>
                <td>{{$curso->Seccion}} {{$curso->Grupo}}</td>
            </tr>
            <tr>
                <th>Facultad</th>
                <td colspan="4" width="60%">{{$curso->escuela->facultad->nombre}}</td>
                <th width="15%">Matriculados</th>
                <td width="15%">{{$curso->Matriculado}}</td>
            </tr>
            </thead>
        </table>
        <div class="row">
            <div class="col-md-12">
                <h4>Programación de clases</h4>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-8">
                <table class="table table-bordered table-condensed" style="font-size: 11px">
                    <thead>
                    <tr>
                        <th class="text-center" width="15%">Semana</th>
                        @foreach($clases->first() as $numero_sesion=>$clase)
                            <th class="text-center">Sesión {{$clase->sesion}}</th>
                        @endforeach
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($clases as $numero_semana=>$semanas)
                        <tr>
                            <td class="text-center">
                                {{$numero_semana}}
                            </td>
                            @foreach($semanas as $clase)
                                <td class="text-center">
                                    @if($clase->asistencias->count()>0)
                                        <a href="{{route('asistencia.curso.s02.show', [$curso_programado, $clase->id])}}"
                                           class="btn btn-primary btn-xs" target="_blank">
                                            {{$clase->asistencias->whereLoose('estado','1')->count()}} asistentes
                                        </a>
                                    @else
                                        No registrado
                                    @endif
                                </td>
                            @endforeach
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
        td, th, thead, tr, tbody, table, tfoot {
            page-break-inside: avoid !important;
        }
    </style>
@endsection