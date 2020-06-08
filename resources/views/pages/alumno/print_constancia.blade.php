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
        <h1 class="panel-title text-center text-bold" style="font-size: 36px">CONSTANCIA DE RENDIMIENTO ACADÉMICO</h1>
        <br>
        <br>
    </div>
    <div class="row">
        <div class="panel panel-bordered-primary panel-primary text-right" id="app">

            <div class="panel-body">
                <div class="col-xs-12">
                    <h2 class="text-bold text-center">
                        El/La director(a) de la {{utf8_decode($titulo)}} , <br>
                        deja constancia de la condición académica del estudiante, según el siguiente detalle:
                    </h2>
                </div>

            </div>
            <div class="panel-body">
                <div class="col-xs-4">
                    <h3 class="text-bold text">Apellidos y Nombres:</h3>
                </div>
                <div class="col-xs-8">
                    <h3 class="text-center">{{utf8_decode($nombre)}}</h3>
                </div>
            </div>
            <div class="panel-body">
                <div class="col-xs-4">
                    <h3 class="text-bold text">DNI:</h3>
                </div>
                <div class="col-xs-8">
                    <h3 class="text-center">{{$dni}}</h3>
                </div>
            </div>
            <div class="panel-body">
                <div class="col-xs-4">
                    <h3 class="text-bold text">Codigo de Estudiante:</h3>
                </div>
                <div class="col-xs-8">
                    <h3 class="text-center">{{$codigo}}</h3>
                </div>
            </div>
            <div class="panel-body">
                <div class="col-xs-4">
                    <h3 class="text-bold text">{{$resultados->descrip_escuela}} Profesional:</h3>
                </div>
                <div class="col-xs-8">
                    <h3 class="text-center">{{$resultados->Escuela}}</h3>
                </div>
            </div>
            <div class="panel-body">
                <div class="col-xs-4">
                    <h3 class="text-bold text">Sede:</h3>
                </div>
                <div class="col-xs-8">
                    <h3 class="text-center">{{$resultados->sede}}</h3>
                </div>
            </div>
            <div class="panel-body">
                <div class="col-xs-4">
                    <h3 class="text-bold text">Ciclo académico matriculado <br> en el semestre 2019-2:</h3>
                </div>
                <div class="col-xs-8">
                    <h3 class="text-center">{{$resultados->ciclo_anterior}}° ciclo </h3>
                </div>
            </div>
            <div class="panel-body">
                <div class="col-xs-4">
                    <h3 class="text-bold text">Ciclo académico a matricularse <br> en el semestre 2020-I:</h3>
                </div>
                <div class="col-xs-8">
                    <h3 class="text-center">{{$resultados->ciclo_actual}}° ciclo </h3>
                </div>
            </div>
            <div class="panel-body">
                <div class="col-xs-4">
                    <h3 class="text-bold text">Total de ciclos académicos <br> de la carrera:</h3>
                </div>
                <div class="col-xs-8">
                    <h3 class="text-center">{{$resultados->total_ciclos}}</h3>
                </div>
            </div>
            <div class="panel-body">
                <div class="col-xs-4">
                    <h3 class="text-bold text">Orden de mérito de rendimiento <br> académico acumulado al 2019-2:</h3>
                </div>
                <div class="col-xs-8">
                    <h3 class="text-center">{{$resultados->orden_merito}}</h3>
                </div>
            </div>
            <div class="panel-body">
                <div class="col-xs-12">
                    <div class="panel-body">
                        <div class="col-xs-12">
                            <h2 class="text-bold text-center">
                                La mencionada constancia es válida para el “Concurso Beca de Permanencia de
                                Estudios <br> Nacional Convocatoria 2020”; RDE N° 047-2020-MINEDU/VMGI-PRONABEC
                            </h2>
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
                <div class="col-xs-4">
                    <div class="row">
                        <div class="col-xs-4 col-xs-offset-8 text-right">
                            {!! QrCode::errorCorrection('M')->margin(0)->size(150)->generate(route('pages.alumno.constancia', [$alumno])) !!}
                        </div>
                    </div>
                </div>
                <div class="col-xs-8">
                    <h3 class="text-bold text-center">
                        ------------------------------------------------------<br>
                        Firma y sello
                    </h3>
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