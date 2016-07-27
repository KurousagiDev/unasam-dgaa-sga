@extends('layout.principal')

{{--Titulo--}}
@section('title')
    <h1 class="page-header text-overflow">Mis datos</h1>
@endsection

@section('breadcrumb')
    <li><a href="{{url('/')}}">Inicio</a></li>
    <li><a href="{{url('alumno')}}">Alumno</a></li>
@endsection

{{--Contenido--}}
@section('content')
    <div class="row">
        <div class="col-md-4">
            <div class="panel panel-bordered-primary panel-primary" id="app">
                <div class="panel-heading">
                    <h3 class="panel-title">{{$notificacion->extra->title}}</h3>
                </div>
                <div class="panel-body">
                    @if($notificacion->extra->type=='success')
                        <h3>Foto Correcta</h3>
                    @else
                        <h3 class="text-danger">Foto Incorrecta</h3>
                    @endif
                    {{$notificacion->extra->message}}
                </div>
            </div>
        </div>
    </div>
@endsection