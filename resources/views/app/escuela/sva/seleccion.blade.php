@extends('layout.principal')
{{--Titulo--}}
@section('pagetitle','Reporte del Uso del Sistema Virtual de Aprendizaje por Materia')
{{--Contenido--}}
@section('title')
    <h1 class="page-header text-center text-overflow">Estadísticas de uso del Campus digital de aprendizaje</h1>
    <p class="text-light text-center">{{$escuela->nombre}}</p>

@endsection
@section('breadcrumb')
@endsection
@section('content')
    <div class="row">
        <div class="col-md-4 col-md-offset-1">
            <div class="row">
                <div class="col-md-12">
                    <h2 class="text-light text-center text-overflow">Alumnos</h2>
                </div>
                <div class="col-md-12">
                    <div class="panel panel-bordered-primary">
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <h4>Alumnos que ingresaron al campus</h4>
                                </div>
                                <div class="col-md-12">
                                    <p>Número de alumnos que han ingresado al campus por semestre académico</p>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-md-12 text-right">
                                    <a href="{{route('escuela.sva.alumnos', [$escuela, config('settings.semestre')])}}" class="btn btn-primary btn-labeled btn-lg">
                                        <i class="btn-label fa fa-pie-chart"></i>Ver reporte</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-md-offset-1">
            <div class="row">
                <div class="col-md-12">
                    <h2 class="text-light text-center text-overflow">Docentes</h2>
                </div>
                <div class="col-md-12">
                    <div class="panel panel-bordered-mint">
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <h4>Docentes que ingresaron al campus</h4>
                                </div>
                                <div class="col-md-12">
                                    <p>Número de docentes que han ingresado al campus por semestre académico</p>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-md-12 text-right">
                                    <a href="{{route('escuela.sva.docentes', [$escuela, config('settings.semestre')])}}" class="btn btn-mint btn-labeled btn-lg">
                                        <i class="btn-label fa fa-pie-chart"></i>Ver reporte</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="panel panel-bordered-purple">
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <h4>Docentes que hacen uso del campus</h4>
                                </div>
                                <div class="col-md-12">
                                    <p>Número de docentes que han subido recursos o actividades por semestre académico</p>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-md-12 text-right">
                                    <a href="{{route('escuela.sva.show', [$escuela, config('settings.semestre')])}}" class="btn btn-purple btn-labeled btn-lg">
                                        <i class="btn-label fa fa-pie-chart"></i>Ver reporte</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
{{--Custom Imports--}}
@section('css')
    <style>
        .text-center {
            vertical-align: middle !important;
        }
    </style>
@endsection