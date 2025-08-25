@extends('print.layout')
@section('title', 'Informe')
@section('content')
    <div class="container" id="app" data-target="#app">
        @include('layouts.tutoria.reportes._header')
        <div class="row">
            <div class="col-md-col-xs col-md-offset-col-xs text-center">
                <h3>INFORME DEL DOCENTE TUTOR</h3>
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-xs-12">
                <h4>Datos generales</h4>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-4">
                <p><b>Facultad: </b><br>{{$tutorado->alumno->escuela->facultad->nombre}}</p>
            </div>
            <div class="col-xs-4">
                <p><b>Escuela: </b><br>{{$tutorado->alumno->escuela->nombre}}</p>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-4">
                <p><b>Nombre del estudiante: </b><br>{{$tutorado->alumno->NombreCompleto}}</p>
            </div>
            <div class="col-xs-4">
                <p><b>Nombre del tutor: </b><br>{{$tutorado->tutor->trabajador->NombreCompleto}}</p>
            </div>
            <div class="col-xs-4">
                <p><b>Fecha: </b><br>{{\Carbon\Carbon::parse($informe->created_at)->format('d/m/Y h:i a')}}</p>
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-xs-12">
                <h4>Situación del estudiante</h4>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
                <p><b>1. ¿Qué dificultades ha presentado el estudiante?</b></p>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
                <ul>
                    @foreach($informe->dificultades as $dificultad)
                        <li>{{$dificultad->nombre}}</li>
                    @endforeach
                </ul>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-6">
                <p><b>Otros: </b><br>{{$informe->otros}}</p>
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-xs-12">
                <h4>Recomendaciones</h4>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
                <p><b>2. Recomendaciones: </b><br>{{$informe->recomendaciones}}</p>
            </div>
        </div>
    </div>
@endsection

@section('css')
    <style>
        .control-label {
            font-weight: bold;
        }
        ul {
            margin-left: 20px;
        }
        li {
            margin-bottom: 5px;
        }
    </style>
@endsection