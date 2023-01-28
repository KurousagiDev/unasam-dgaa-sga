@extends('layout.principal')
@section('pagetitle', 'Lista de matriculados - '.$escuela->nombre. ' - ' . $curso_programado->Seccion . ' - '. $curso_programado->datoscurso->Nombre . ' - ' . $curso_programado->Semestre)
@section('title')
    <h1 class="page-header text-overflow">Lista de matriculados - {{$curso_programado->datoscurso->Nombre}}
        - {{$curso_programado->Semestre}}<br>
        <small>{{utf8_encode($trabajador->NombreCompleto)}}</small>
    </h1>
@endsection
{{--Content--}}
@section('content')
    <div class="row">
        <div class="col-md-8 col-md-offset-2">
            <div class="panel panel-bordered-primary" id="app">
                <div class="panel-title">
                    <h3 class="panel-heading">{{$curso_programado->datoscurso->Nombre}}</h3>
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
                                <small>{{$curso_programado->Seccion}}</small>
                            </h4>
                        </div>
                        @if($tipo=='P')
                            <div class="col-md-3">
                                <h4>Grupo:
                                    <small>{{$curso_programado->Grupo}}</small>
                                </h4>
                            </div>
                        @endif
                        <div class="col-md-3">
                            <h4>Semestre:
                                <small>{{$curso_programado->Semestre}}</small>
                            </h4>
                        </div>
                        <div class="col-md-3">
                            <a class="btn btn-mint btn-xs btn-labeled fa fa-print pull-right" target="_blank"
                               href="./{{$tipo=='T'?$curso_programado->CursoProgramado:$curso_programado->CursoProgramadoGrupo}}?tipo={{$tipo}}&pdf=true">Imprimir</a>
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
                                    <th>Correo</th>
                                    <th>Vez</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($alumnos as $key=>$alumno)
                                    <tr>
                                        <td>{{$key+1}}</td>
                                        <td>{{$alumno->Alumno}}</td>
                                        <td>{{utf8_encode($alumno->NombreCompleto)}}</td>
                                        <td>{{utf8_encode($alumno->correo_institucional)}}</td>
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
        });
    </script>
@endsection