@extends('print.layout')
@section('title', 'Reporte de estudiantes con cruces de horario')

{{--Content--}}
@section('content')
    <div class="col-md-12">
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
                         width="280px" height="90px">
                </div>
            </div>
        </div>


        <h3 class="panel-title text-center text-bold text-3x">Reporte de estudiantes con cruces de horarios: Semestre {{config('settings.semestre')}}
        </h3>
        <div class="row">
            <div class="col-md-12">
                <table class="table table-condensed table-hover" id="tab">
                    <thead>
                    <tr>
                        <th class="text-center" width="%5">N°</th>
                        {{-- <th class="text-center">Facultad</th>--}}
                        <th class="text-center">Codigo</th>
                        <th class="text-center">Dni</th>
                        <th class="text-center">Estudiante</th>
                        <th class="text-center"># de horas con cruce</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($scruces as $k=>$cruces)
                        <tr>
                            <td class="text-center">{{$k+1}}</td>
                            {{--<td>{{$svad->Facultad}}</td>--}}
                            <td class="text-left" > {{$cruces->Codigo}}</td>
                            <td class="text-left" > {{$cruces->Dni}}</td>
                            <td class="text-left">{{$cruces->NombreCompleto}}</td>
                            <td class="text-center">{{$cruces->num_horas_cruces}}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="row">
            <div class="panel panel-bordered-primary">
                <div class="panel panel-success ">
                    <div class="pad-all">
                        <p class="text-lg text-semibold"><i class="demo-pli-data-storage icon-fw"></i>Resumen
                            estadístico, Semestre: {{config('settings.semestre')}}</p>
                    </div>
                    <table class="table table-condensed table-hover "  id="tab2">
                        <thead>
                        <tr>
                            <th class="text-center " width="10%">N°</th>
                            <th class="text-center " width="40%">Criterio</th>
                            <th class="text-center " width="50%">Resultado</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td class="text-center">1</td>
                            <td class="text-left">Total de estudiantes con cruce de horario</td>
                            <td class="text-center">{{$testudiantes}}</td>
                        </tr>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('css')
    <style>
        td {
            vertical-align: middle !important;
        }
    </style>
@endsection