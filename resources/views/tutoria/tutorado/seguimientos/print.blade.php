@extends('print.layout')
@section('title', 'Ficha')
@section('content')
    <div class="container" id="app" data-target="#app">
        @include('layouts.tutoria.reportes._header')
        <div class="row">
            <div class="col-md-col-xs col-md-offset-col-xs text-center">
                <h3>ANEXO N° 02</h3>
            </div>
            <div class="col-md-col-xs col-md-offset-col-xs text-center">
                <h4>FICHA DE SEGUIMIENTO DE TUTORIA POR SESIÓN</h4>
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
                <p><b>Nombre del tutorado: </b><br>{{$tutorado->alumno->NombreCompleto}}</p>
            </div>
            <div class="col-xs-4">
                <p><b>Nombre del tutor: </b><br>{{$tutorado->tutor->trabajador->NombreCompleto}}</p>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-4">
                <p><b>Número de sesión: </b><br>{{$seguimiento->numero_sesion}}</p>
            </div>
            <div class="col-xs-4">
                <p><b>Fecha: </b><br>{{\Carbon\Carbon::parse($seguimiento->created_at)->format('d/m/Y h:i a')}}</p>
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-xs-12">
                <h4>Temas o problemas que se trataron en la sesión</h4>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-6">
                <p><b>Académicos: </b><br>{{$seguimiento->problemas_academicos}}</p>
            </div>
            <div class="col-xs-6">
                <p><b>Personales: </b><br>{{$seguimiento->problemas_personales}}</p>
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-xs-12">
                <h4>Acuerdos y/o soluciones resultantes la sesión</h4>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-6">
                <p><b>Académicos: </b><br>{{$seguimiento->soluciones_academicos}}</p>
            </div>
            <div class="col-xs-6">
                <p><b>Personales: </b><br>{{$seguimiento->soluciones_personales}}</p>
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-xs-12">
                <h4>Observaciones sobre la sesión</h4>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-6">
                <p><b>Académicos: </b><br>{{$seguimiento->observaciones_academicos}}</p>
            </div>
            <div class="col-xs-6">
                <p><b>Personales: </b><br>{{$seguimiento->observaciones_personales}}</p>
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-xs-12">
                <h4>Derivaciones</h4>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-6">
                <p>({{$seguimiento->derivado_bienestar?'X':''}})Derivar a Bienestar Universitario</p>
            </div>
            <div class="col-xs-6">
                <p>({{$seguimiento->derivado_director_escuela?'X':''}})Derivar a Dirección de escuela</p>
            </div>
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