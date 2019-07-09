@extends('print.layout')
@section('title', 'Ficha')
@section('content')
    <div class="container" id="app" data-target="#app">
        @include('layouts.tutoria.reportes._header')
        <div class="row">
            <div class="col-md-col-xs col-md-offset-col-xs text-center">
                <h3>ANEXO N° 01</h3>
            </div>
            <div class="col-md-col-xs col-md-offset-col-xs text-center">
                <h4>FICHA DE PERFIL DE ESTUDIANTE</h4>
            </div>
        </div>
        <hr>
        <div class="row">
            <h4>I. Datos generales</h4>
        </div>
        @include('tutoria.alumno.ficha._show._datos_generales')
        <div class="row">
            <h4>II. Datos personales</h4>
        </div>
        @include('tutoria.alumno.ficha._show._datos_personales')

        <div class="row">
            <h4>III. ¿Cómo apoya tu familia tu rol como universitario?</h4>
        </div>
        @include('tutoria.alumno.ficha._show._apoyo_familiar')
        <div class="row">
            <h4>IV. Hábitos de estudio</h4>
        </div>
        @include('tutoria.alumno.ficha._show._habitos_estudio')
        <div class="row">
            <h4>V. ¿Cuál es la razón mas importante por la que quieres estudiar?</h4>
        </div>
        @include('tutoria.alumno.ficha._show._razones_estudio')
        <div class="row">
            <h4>VI. ¿Qué cosas afectan tu aprendizaje?</h4>
        </div>
        @include('tutoria.alumno.ficha._show._riesgos_aprendizaje')
        <div class="row">
            <h4>VII. Principales pasatiempos</h4>
        </div>
        @include('tutoria.alumno.ficha._show._pasatiempos')
        <div class="row">
            <h4>VIII. Desarrollo personal</h4>
        </div>
        @include('tutoria.alumno.ficha._show._desarrollo_personal')
    </div>
@endsection

@section('css')
    <style>
        .control-label {
            font-weight: bold;
        }
    </style>
@endsection