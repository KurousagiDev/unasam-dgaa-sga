@extends('print.layout')
@section('title', 'CONSTANCIA -'.$nombre)

{{--Content--}}
@section('content')
    <div class="col-md-12">
        <div class="row">
            <div class="col-xs-6">
                <img src="{{ public_path() .'/images/logo_frase_md.png'}}"
                     style="float: left;"
                     width="350px" height="90px" alt="Unasam">
            </div>
        @if(!user()->esDirectorEscuela())
            <div class="col-xs-6">
                <img src="{{ public_path() .'/images/logo_ogevl_md.png'}}"
                     style="float: right;"
                     width="280px" height="90px">
            </div>
            @endif
        </div>
        <br>
        <br>
        <h1 class="panel-title text-center text-bold" style="font-size: 26px">CONSTANCIA DE RENDIMIENTO ACADÉMICO</h1>
    </div>
    <div class="row">
        <div class="panel panel-bordered-primary panel-primary text-right" id="app">

            <div class="panel-body">
                <div class="col-xs-12">
                    <h4 class="text-bold text-center">
                        El/La director(a) de la {{$titulo}} , <br>
                        deja constancia de la condición académica del estudiante según el siguiente detalle:
                    </h4>
                </div>

            </div>
            <div class="panel-body">
                <div class="col-xs-4">
                    <h4 class="text-bold text">Apellidos y Nombres:</h4>
                </div>
                <div class="col-xs-8">
                    <h4 class="text-center">{{$nombre}}</h4>
                </div>
            </div>
            <div class="panel-body">
                <div class="col-xs-4">
                    <h4 class="text-bold text">DNI:</h4>
                </div>
                <div class="col-xs-8">
                    <h4 class="text-center">{{$dni}}</h4>
                </div>
            </div>
            <div class="panel-body">
                <div class="col-xs-4">
                    <h4 class="text-bold text">Codigo de Estudiante:</h4>
                </div>
                <div class="col-xs-8">
                    <h4 class="text-center">{{$codigo}}</h4>
                </div>
            </div>
            <div class="panel-body">
                <div class="col-xs-4">
                    <h4 class="text-bold text">Escuela Profesional:</h4>
                </div>
                <div class="col-xs-8">
                    <h4 class="text-center">{{utf8_encode($resultados->Escuela)}}</h4>
                </div>
            </div>
            <div class="panel-body">
                <div class="col-xs-4">
                    <h4 class="text-bold text">Sede:</h4>
                </div>
                <div class="col-xs-8">
                    <h4 class="text-center">{{$resultados->sede}}</h4>
                </div>
            </div>
            <div class="panel-body">
                <div class="col-xs-4">
                    <h4 class="text-bold text">Ciclo académico matriculado <br> en el semestre 2019-I:</h4>
                </div>
                <div class="col-xs-8">
                    <h4 class="text-center">{{$resultados->ciclo_actual}}° ciclo  </h4>
                </div>
            </div>
            <div class="panel-body">
                <div class="col-xs-4">
                    <h4 class="text-bold text">Total de ciclos académicos <br> de la carrera:</h4>
                </div>
                <div class="col-xs-8">
                    <h4 class="text-center">{{$resultados->total_ciclos}}</h4>
                </div>
            </div>
            <div class="panel-body">
                <div class="col-xs-4">
                    <h4 class="text-bold text">Orden de mérito de rendimiento <br> académico acumulado al 2018-II:</h4>
                </div>
                <div class="col-xs-8">
                    <h4 class="text-center">{{$resultados->orden_merito}}</h4>
                </div>
            </div>
            <div class="panel-body">
                <div class="col-xs-12">
                    <div class="panel-body">
                        <div class="col-xs-12">
                            <h4 class="text-bold text-center">
                                La mencionada constancia es válida para el “Concurso Beca de Permanencia de
                                Estudios  <br> Nacional Convocatoria 2019”; RDE N° 131-2019-MINEDU/VMGI-PRONABEC
                            </h4>
                        </div>
                    </div>
                </div>

            </div>
            <br>
            <br>
            <br>
            <br>
            <br>
            <br>
            <div class="panel-body">
                <div class="col-md-12">
                    <p class="text-bold">
                    <div class="panel-body">
                        <div class="col-md-12">
                            <h4 class="text-bold text-center">
                                ------------------------------------------------------<br>
                                Firma y sello
                            </h4>
                        </div>

                    </div>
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