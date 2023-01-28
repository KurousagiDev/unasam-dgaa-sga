@extends('layout.principal')
@section('pagetitle', 'Lista de matriculados - ' . $semestre . ' - ' . $curso->Nombre . ' - ' . $escuela->nombre)
@section('title')
    <h1 class="page-header text-overflow">Lista de matriculados - {{$curso->Nombre}}
        - {{$semestre}}<br>
    </h1>
@endsection
{{--Content--}}
@section('content')
    <div class="row">
        <div class="col-md-8 col-md-offset-2">
            <div class="panel panel-bordered-primary" id="app">
                <div class="panel-title">
                    <h3 class="panel-heading">{{$curso->Nombre}}</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h4>Escuela:
                                <small>{{$escuela->nombre}}</small>
                            </h4>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3">
                            <h4>Semestre:
                                <small>{{$semestre}}</small>
                            </h4>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <table class="table table-bordered table-hover table-condensed" id="docentes_table"
                                   style="width: 100%">
                                <thead class="bg-gray-dark">
                                <tr>
                                    <th>N°</th>
                                    <th>Código</th>
                                    <th>Alumno</th>
                                    <th>Vez</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($alumnos as $key=>$alumno)
                                    <tr>
                                        <td>{{$key+1}}</td>
                                        <td>{{$alumno->Alumno}}</td>
                                        <td>{{utf8_encode($alumno->NombreCompleto)}}</td>
                                        <td>{{$alumno->veces}}</td>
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
    </style>
@endsection
@section('js')
    <script>
        $(document).ready(function () {
            $("#docentes_table").DataTable();
        })
    </script>
@endsection