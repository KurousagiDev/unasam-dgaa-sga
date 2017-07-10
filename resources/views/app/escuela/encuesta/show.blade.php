@extends('layout.principal')
@section('pagetitle', 'Lista de matriculados')
@section('title')
    <h1 class="page-header text-overflow">Lista de matriculados - {{$curso->datoscurso->Nombre}}
        - {{$curso->semestre}}<br>
        <small>{{utf8_encode($trabajador->NombreCompleto)}}</small>
    </h1>
@endsection
{{--Content--}}
@section('content')
    <div class="row">
        <div class="col-md-8 col-md-offset-2">
            <div class="panel panel-bordered-primary" id="app">
                <div class="panel-title">
                    <h3 class="panel-heading">{{$curso->datoscurso->Nombre}}</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h4>Escuela:
                                <small>{{$escuela->nombre}}</small>
                            </h4>
                        </div>
                        <div class="col-md-6">
                            <h4>Docente:
                                <small>{{utf8_encode($trabajador->NombreCompleto)}}</small>
                            </h4>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3">
                            <h4>Sección:
                                <small>{{$curso->Seccion}}</small>
                            </h4>
                        </div>
                        <div class="col-md-3">
                            <h4>Semestre:
                                <small>{{$curso->Semestre}}</small>
                            </h4>
                        </div>
                        <div class="col-md-3">
                            <a class="btn btn-mint btn-xs btn-labeled fa fa-print pull-right" target="_blank"
                               href="./{{$curso->CursoProgramado}}">Imprimir</a>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-12">
                            <table class="table table-bordered table-hover table-condensed" id="tabla_alumnos"
                                   style="width: 100%">
                                <thead class="bg-gray-dark">
                                <tr>
                                    <th>N°</th>
                                    <th>Código</th>
                                    <th>Alumno</th>
                                    <th>Realizó encuesta</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($alumnos as $key=>$alumno)
                                    <tr>
                                        <td>{{$key+1}}</td>
                                        <td>{{$alumno->alumno}}</td>
                                        <td class="nowrap">{{utf8_encode($alumno->nombres)}}</td>
                                        <td class="text-center">
                                            @if($alumno->encuesta == 1)
                                                <span class="label label-success">Sí</span>
                                            @else
                                                <span class="label label-danger">No</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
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
        td {
            vertical-align: middle !important;
        }

        .nowrap {
            white-space: nowrap;
        }
    </style>
@endsection
@section('js')
    <script>
        $(document).ready(function () {
            $("#tabla_alumnos").DataTable();
        });
    </script>
@endsection