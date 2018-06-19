@extends('print.layout')
@section('content')
    <div>
        <table class="table table-bordered table-condensed" style="font-size: 10px">
            <thead>
            <tr>
                <th colspan="2" rowspan="3" class="text-center">
                    <img src="{{ public_path() .'/images/unasam-logo-bw.png'}}" style="height: 60px">
                </th>
                <th class="text-center" colspan="6">FORMATO DE CONTROL DE ASISTENCIA A CLASES</th>
            </tr>
            <tr>
                <th style="text-align: right;" colspan="3">FACULTAD:</th>
                <th colspan="3">{{$curso->escuela->facultad->nombre}}</th>
            </tr>
            <tr>
                <th style="text-align: right;" colspan="3">DEPARTAMENTO ACADÉMICO:</th>
                <th colspan="3">{{$curso->datoscurso->departamento->nombre}}</th>
            </tr>
            <tr>
                <th class="bg-gray-dark">SEMESTRE</th>
                <td class="bg-gray-dark">{{$curso->Semestre}}</td>
                <th></th>
                <th>SEMANA LECTIVA N°</th>
                <td colspan="2">{{$curso->Semestre}}</td>
                <th>SESION DE CLASE N°</th>
                <td>{{$clase->cronograma->numero_sesion}}</td>
            </tr>
            <tr>
                <th>FECHA</th>
                <td>{{Carbon::parse($clase->fechaini)->format('d/m/Y')}}</td>
                <th>DOCENTE</th>
                <td colspan="5">{{utf8_encode($trabajador->NombreCompleto)}}</td>
            </tr>
            <tr>
                <th>HORA</th>
                <td>{{Carbon::parse($clase->fechaini)->format('h:i A')}}</td>
                <th>ASIGNATURA</th>
                <td colspan="5">{{utf8_encode($curso->datoscurso->Nombre)}}</td>
            </tr>
            <tr>
                <th>AULA</th>
                <td>E401</td>
                <th>ESCUELA</th>
                <td colspan="5">{{$curso->escuela->nombre}}</td>
            </tr>
            <tr>
                <th>ASISTENTES</th>
                <td>{{$clase->asistencias->count()}}</td>
                <th>TEMA</th>
                <td colspan="5">{{$clase->tema}}</td>
            </tr>
            <tr class="bg-gray-dark">
                <th class="text-center">N°</th>
                <th colspan="5" class="text-center">Apellidos y Nombres</th>
                <th class="text-center">Código</th>
                <th class="text-center">Firma</th>
            </tr>
            </thead>
            <tbody>
            @foreach($clase->asistencias as $key=>$asistencia)
                <tr>
                    <td class="text-center">{{$key+1}}</td>
                    <td colspan="5" class="text-left"
                        style="white-space: nowrap">{{utf8_encode($asistencia->datosalumno->NombreCompleto)}}</td>
                    <td class="text-center">{{$asistencia->alumno}}</td>
                    <td class="text-center">{{$asistencia->estado==1?'PRESENTE':'AUSENTE'}}</td>
                </tr>
            @endforeach
            </tbody>
            <tfoot>
            <tr>
                <td colspan="8"></td>
            </tr>
            <tr>
                <td rowspan="2" class="text-center" style="vertical-align: middle">CLASE REGULAR</td>
                <td colspan="2" class="text-center">HORA INICIO</td>
                <td colspan="3" class="text-center">{{Carbon::parse($clase->fechaini)->format('d/m/Y h:i A')}}</td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td colspan="2" class="text-center">HORA CULMINACION</td>
                <td colspan="3" class="text-center">{{Carbon::parse($clase->fechafin)->format('d/m/Y h:i A')}}</td>
                <td class="text-center">FIRMA DELEGADO</td>
                <td class="text-center">FIRMA DOCENTE</td>
            </tr>
            </tfoot>
        </table>
    </div>
@endsection
@section('css')
    <style>
        td, th, thead, tr, tbody, table, tfoot {
            page-break-inside: avoid !important;
        }
    </style>
@endsection