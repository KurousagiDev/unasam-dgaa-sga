@extends('layout.principal')
@section('pagetitle', 'Lista de matriculados')
@section('title')
    <h1 class="page-header text-overflow">Cursos dictados - {{$semestre->Semestre}} <br>
        <small>{{$trabajador->NombreCompleto}}</small>
    </h1>
@endsection
{{--Content--}}
@section('content')
    <div class="row">
        <div class="col-md-10 col-md-offset-1">
            <div class="panel panel-bordered-primary" id="app">
                <div class="panel-title">
                    <h3 class="panel-heading">Secciones</h3>
                </div>
                <div class="panel-body">
                    <div class="col-md-12">
                        <table class="table table-bordered table-hover table-condensed" id="docentes_table"
                               style="width: 100%">
                            <thead class="bg-gray-dark">
                            <tr>
                                <th>N°</th>
                                <th>Código</th>
                                <th>Curso</th>
                                <th>Escuela</th>
                                <th>Secc.</th>
                                <th>Créd.</th>
                                <th>Mat.</th>
                                <th></th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($cursos_teoria as $key=>$curso)
                                <tr>
                                    <td>{{$key+1}}</td>
                                    <td>{{$curso->curricula." ".$curso->curso}}</td>
                                    <td style="white-space: nowrap">{{utf8_encode($curso->nombre)}}</td>
                                    <td style="white-space: nowrap">{{utf8_encode($curso->descripcion)}}</td>
                                    <td class="text-center">{{$curso->seccion}}</td>
                                    <td class="text-center">{{$curso->numerocreditos}}</td>
                                    <td class="text-center">{{$curso->matriculados}}</td>
                                    <td class="text-center">
                                        <a href="./alumnos/{{$curso->CursoProgramado}}?tipo=T"
                                           style="display: inline" target="_blank" class="btn btn-mint btn-xs">
                                            Ver detalles
                                        </a>
                                        {{--}}<form action="./alumnos/{{$curso->curso}}" method="GET" style="display: inline" target="_blank">
                                            <input type="hidden" name="pdf" value="true">
                                            <button type="submit" class="btn btn-mint btn-xs btn-icon fa fa-file-pdf-o"
                                                    title="Ver en pdf"
                                                    value="{{json_encode($curso)}}" name="curso">
                                            </button>
                                        </form>--}}
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="panel-title">
                    <h3 class="panel-heading">Grupos</h3>
                </div>
                <div class="panel-body">
                    <div class="col-md-12">
                        <table class="table table-bordered table-hover table-condensed" id="docentes_table"
                               style="width: 100%">
                            <thead class="bg-gray-dark">
                            <tr>
                                <th>N°</th>
                                <th>Código</th>
                                <th>Curso</th>
                                <th>Escuela</th>
                                <th>Secc.</th>
                                <th>Grup.</th>
                                <th>Créd.</th>
                                <th>Mat.</th>
                                <th></th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($cursos_practica as $key=>$curso)
                                <tr>
                                    <td>{{$key+1}}</td>
                                    <td>{{$curso->curricula." ".$curso->curso}}</td>
                                    <td style="white-space: nowrap">{{utf8_encode($curso->nombre)}}</td>
                                    <td style="white-space: nowrap">{{utf8_encode($curso->descripcion)}}</td>
                                    <td class="text-center">{{$curso->seccion}}</td>
                                    <td class="text-center">{{$curso->grupo}}</td>
                                    <td class="text-center">{{$curso->numerocreditos}}</td>
                                    <td class="text-center">{{$curso->matriculados}}</td>
                                    <td class="text-center">
                                        <a href="./alumnos/{{$curso->CursoProgramado}}?tipo=P"
                                           style="display: inline" target="_blank" class="btn btn-mint btn-xs">
                                            Ver detalles
                                        </a>
                                        <form action="./" method="POST" style="display: inline" target="_blank">
                                            <input type="hidden" name="pdf" value="true">
                                            <button type="submit" class="btn btn-mint btn-xs btn-icon fa fa-file-pdf-o"
                                                    title="Ver en pdf"
                                                    value="{{json_encode($curso)}}" name="curso">
                                            </button>
                                        </form>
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
@endsection