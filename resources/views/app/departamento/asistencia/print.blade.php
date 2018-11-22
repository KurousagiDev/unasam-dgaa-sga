
@extends('print.layout')
@section('title', 'Reporte uso del sistema de registro de asistencia - '.$departamento->nombre)

{{--Content--}}
@section('content')
<div class="col-md-8">
    <div class="row">
        <div class="col-xs-12">
            <div class="col-xs-6">
            <img src="{{ public_path() .'/images/logo_frase_md.png'}}"
                 style="float: left;"
                 width="350px" height="90px" alt="Unasam">
            </div>
            <div class="col-xs-6">
                <img src="{{ public_path() .'/images/logo_ogevl_md.png'}}"
                     style="float: right;"
                     width="280px" height="90px" >
            </div>
        </div>
    </div>


            <h3 class="panel-title text-center text-bold text-3x">Uso del sistema de registro de asistencia por docente
                <br> {{$departamento->nombre}}</h3>


            <div class="row" >
                <div class="col-md-12">
                    <table class="table table-condensed table-hover" id="tab">
                        <thead>
                        <tr>
                            <th class="text-center">N°</th>
                            <th class="text-center">Nombres y Apellidos</th>
                            <th class="text-center">N° Total de asistencias programadas por semestre</th>
                            <th class="text-center">N° Total de asistencias esperadas a la fecha</th>
                            <th class="text-center">N° Total de asistencias registras a la fecha</th>
                            <th class="text-center">% de avance a la fecha</th>
                            <th class="text-center">% de avance del semestre</th>

                        </tr>
                        </thead>
                        <tbody>
                        @foreach($asistencias as $k=>$asistencia)
                            <tr >
                                <td class="text-center">{{$k+1}}</td>
                                <td >{{$asistencia->NombreCompleto}}</td>
                                <td class="text-center">{{$asistencia->TOTAL_ASISTENCIAS}}</td>
                                <td class="text-center">{{$asistencia->NUMF}}</td>
                                <td class="text-center">{{$asistencia->ASISTENCIAS_REGISTRADAS}}</td>
                                <td class="text-center">{{sprintf('%0.2f',$asistencia->ASISTENCIAS_REGISTRADAS/$asistencia->NUMF*100)}}% </td>
                                <td class="text-center">{{sprintf('%0.2f',$asistencia->ASISTENCIAS_REGISTRADAS/$asistencia->TOTAL_ASISTENCIAS*100)}}% </td>

                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="row" v-else>
                <div class="col-md-12">

                </div>

            </div>


</div>
    @endsection