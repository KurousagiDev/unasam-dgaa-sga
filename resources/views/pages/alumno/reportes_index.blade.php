@extends('layout.principal')

{{--Titulo--}}
@section('title')
    <h1 class="page-header text-overflow">Reportes: {{$alumno->NombreCompleto}} <small>{{$alumno->getId()}}</small></h1>
@endsection

{{--Contenido--}}
@section('content')
    <div class="fixed-fluid" id="app" data-target="#app">
        <div class="col-md-3">
            @include('app.alumno._show.perfil', ['alumno' => $alumno])
        </div>
        <div class="col-md-4">
            @include('app.alumno._show.reportes', ['alumno' => $alumno, 'semestre' => true, 'prematricula' => false])
        </div>
        <div class="col-md-4">
            @include('app.alumno._show.vinculos', ['alumno' => $alumno])
        </div>
    </div>
@endsection
{{--Custom Imports--}}
@section('css')
@endsection
@section('js')
    <script src="{{asset('/js/app/alumnos/reportes.js')}}"></script>
@endsection
