@extends('print.layout')
@section('title', 'CONSTANCIA -'.$nombre)

{{--Content--}}
@section('content')
    <div class="container">

        <div class="row mar-top">

            <div class="col-md-12">
                <div class="row mar-top">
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
                <h1 class="panel-title text-center text-bold" style="font-size: 40px">CONSTANCIA DE RENDIMIENTO
                    ACADÉMICO</h1>
                <br>
                <br>
            </div>
        </div>
        <div class="row mar-top">
            <div class="col-xs-12">
                <!--h2 class="text-bold text-center">
                    El/La director(a) de la {{($titulo)}} , <br>
                    deja constancia de la condición académica del estudiante, según el siguiente detalle:
                </h2-->
                    <h2 class="text-bold text-center">
                        El director de la Oficina General de Estudios, <br>
                        deja constancia de la condición académica del estudiante, según el siguiente detalle:
                    </h2>
            </div>
        </div>
        <hr>
        <div class="row mar-top">
            <div class="col-xs-6">
                <h3 class="text-bold text-right">Apellidos y Nombres:</h3>
            </div>
            <div class="col-xs-6">
                <h3 class="text-left">{{($nombre)}}</h3>
            </div>
        </div>
        <div class="row mar-top">
            <div class="col-xs-6">
                <h3 class="text-bold text-right">DNI:</h3>
            </div>
            <div class="col-xs-6">
                <h3 class="text-left">{{$dni}}</h3>
            </div>
        </div>
        <div class="row mar-top">
            <div class="col-xs-6">
                <h3 class="text-bold text-right">Codigo de Estudiante:</h3>
            </div>
            <div class="col-xs-6">
                <h3 class="text-left">{{$codigo}}</h3>
            </div>
        </div>
        <div class="row mar-top">
            <div class="col-xs-6">
                <h3 class="text-bold text-right">{{$resultados->descrip_escuela}} Profesional:</h3>
            </div>
            <div class="col-xs-6">
                <h3 class="text-left">{{$resultados->Escuela}}</h3>
            </div>
        </div>
        <div class="row mar-top">
            <div class="col-xs-6">
                <h3 class="text-bold text-right">Sede:</h3>
            </div>
            <div class="col-xs-6">
                <h3 class="text-left">{{$resultados->sede}}</h3>
            </div>
        </div>
        <div class="row mar-top">
            <div class="col-xs-6">
                <h3 class="text-bold text-right">Ciclo académico matriculado en el semestre 2019-2:</h3>
            </div>
            <div class="col-xs-6">
                <h3 class="text-left">{{$resultados->ciclo_anterior}}° ciclo </h3>
            </div>
        </div>
        <div class="row mar-top">
            <div class="col-xs-6">
                <h3 class="text-bold text-right">Ciclo académico a matricularse en el semestre 2020-1:</h3>
            </div>
            <div class="col-xs-6">
                <h3 class="text-left">{{$resultados->ciclo_actual}}° ciclo </h3>
            </div>
        </div>
        <div class="row mar-top">
            <div class="col-xs-6">
                <h3 class="text-bold text-right">Total de ciclos académicos de la carrera:</h3>
            </div>
            <div class="col-xs-6">
                <h3 class="text-left">{{$resultados->total_ciclos}}</h3>
            </div>
        </div>
        <div class="row mar-top">
            <div class="col-xs-6">
                <h3 class="text-bold text-right">Orden de mérito de rendimiento académico acumulado al 2019-2:</h3>
            </div>
            <div class="col-xs-6">
                <h3 class="text-left">{{$resultados->orden_merito}}</h3>
            </div>
        </div>
        <hr>
        <div class="row mar-top">
            <div class="col-xs-12">
                <h2 class="text-bold text-center">
                    La mencionada constancia es válida para el “Concurso Beca de Permanencia de
                    Estudios <br> Nacional Convocatoria 2020”
                </h2>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-8">
                <ul>
                    <li><h4>RDE N° 047-2020-MINEDU/VMGI-PRONABEC</h4></li>
                    <li><h4>Decreto Supremo N° 008-2020-SA</h4></li>
                    <li><h4>Decreto Supremo N° 020-2020-SA</h4></li>
                    <li><h4>Resolución Viceministerial N° 095-2020-MINEDU</h4></li>
                </ul>
            </div>
        </div>
        <div class="row mar-top" style="margin-top: 250px">
            <div class="col-xs-4">
                <div class="row mar-top">
                    <div class="col-xs-4 col-xs-offset-8 text-left">
                        {!! QrCode::errorCorrection('M')->margin(0)->size(175)->generate(route('pages.alumno.constancia', [$alumno, 'pdf' => 1])) !!}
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
        <div class="row mar-top">
            <div class="col-xs-12">
                <h4 class="text-center">
                    NOTA: Este documento es valido solo para su presentación, si usted es acreedor a la beca de permanencia, deberá imprimir y visar el documento para su tramite respectivo.
                </h4>
            </div>
        </div>
    </div>
@endsection
@section('css')
    <style>
        td {
            vertical-align: middle !important;
        }

        h3 {
            font-size: 22px !important;
        }
    </style>
@endsection