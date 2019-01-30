@extends('print.layout')
@section('title', 'Ficha')
@section('content')
    <div class="panel panel-bordered-primary" id="app" data-target="#app">
        <div class="panel-body">
            <div class="row">
                <div class="col-xs-4">
                    <img src="{{ public_path() .'/images/escudo_peru.png'}}"
                         style="float: left;"
                         width="90px" height="90px" alt="Unasam">
                </div>
                <div class="col-xs-4">

                </div>
                <div class="col-xs-4">
                    <img src="{{ public_path() .'/images/logo_frase_md.png'}}"
                         style="float: left;"
                         width="350px" height="90px" alt="Unasam">
                </div>

            </div>
            <div class="row">
                <div class="col-md-4 col-md-offset-4 text-center">
                    <h4>ANEXO N° 01</h4>
                </div>
                <div class="col-md-4 col-md-offset-4 text-center">
                    <h5>FICHA DE PERFIL DE ESTUDIANTE</h5>
                </div>
            </div>
        </div>
        <hr>
        <div class="row">
            <h3 class="panel-title">I. Datos generales</h3>
        </div>
        @include('tutoria.ficha._show._datos_generales')

        <div class="panel-heading">
            <h3 class="panel-title">II. Datos personales</h3>
        </div>
        <div class="panel-body">
            @include('tutoria.ficha._show._datos_personales')
        </div>
        <div class="panel-heading">
            <h3 class="panel-title">III. ¿Cómo apoya tu familia tu rol como universitario?</h3>
        </div>
        <div class="panel-body">
            @include('tutoria.ficha._show._apoyo_familiar')
        </div>
        <div class="panel-heading">
            <h3 class="panel-title">IV. Hábitos de estudio</h3>
        </div>
        <div class="panel-body">
            @include('tutoria.ficha._show._habitos_estudio')
        </div>
        <div class="panel-heading">
            <h3 class="panel-title">V. ¿Cuál es la razón mas importante por la que quieres estudiar?</h3>
        </div>
        <div class="panel-body">
            @include('tutoria.ficha._show._razones_estudio')
        </div>
        <div class="panel-heading">
            <h3 class="panel-title">VI. ¿Qué cosas afectan tu aprendizaje?</h3>
        </div>
        <div class="panel-body">
            @include('tutoria.ficha._show._riesgos_aprendizaje')
        </div>
        <div class="panel-heading">
            <h3 class="panel-title">VII. Principales pasatiempos</h3>
        </div>
        <div class="panel-body">
            @include('tutoria.ficha._show._pasatiempos')
        </div>
        <div class="panel-heading">
            <h3 class="panel-title">VIII. Desarrollo personal</h3>
        </div>
        <div class="panel-body">
            @include('tutoria.ficha._show._desarrollo_personal')
        </div>
    </div>
@endsection

@section('css')
    <style>
        .control-label {
            font-weight: bold;
        }
    </style>
@endsection