@extends('layout.principal')
@section('pagetitle', 'Encuestas docentes')
@section('title')
    <h1 class="page-header text-overflow">Resultados de mis encuestas - {{$curso->semestre}} <br>
        <small>{{$trabajador->NombreCompleto}}</small>
    </h1>
@endsection
{{--Content--}}
@section('content')
    <div class="row">
        <div class="panel panel-bordered-primary" id="app">
            <div class="panel-heading">
                <h3 class="panel-title">{{$datos_curso->Nombre}}</h3>
            </div>
            <div class="panel-body">
                <div class="col-md-12">
                    <table class="table table-bordered table-condensed">
                        <tr>
                            <td class="bold" style="width:100px">Escuela: </td>
                            <td>&nbsp;&nbsp;{{$datos_curso->escuela->nombre}}</td>
                        </tr>
                        <tr>
                            <td class="bold">Docente: </td>
                            <td>&nbsp;&nbsp;{{$trabajador->NombreCompleto}}</td>
                        </tr>
                        <tr>
                            <td class="bold">Curso: </td>
                            <td>&nbsp;&nbsp;{{$datos_curso->Curso}}</td>
                        </tr>
                        <tr>
                            <td class="bold">Nombre curso: </td>
                            <td>&nbsp;&nbsp;{{$datos_curso->Nombre}}</td>
                        </tr>
                        <tr>
                            <td class="bold">Sección: </td>
                            <td>&nbsp;&nbsp;{{$curso->seccion}}</td>
                        </tr>
                    </table>
                    <table class="table table-bordered table-condensed">
                        <tr>
                            <td>1. Nunca</td>
                            <td>2. Muy pocas veces</td>
                            <td>3. A veces</td>
                            <td>4. Frecuentemente</td>
                            <td>5. Siempre</td>
                        </tr>
                    </table>
                    <br>
                    <table class="table table-bordered table-condensed">
                        <tr>
                            <th style="width:50px">Cod</th>
                            <th>Pregunta</th>
                            <th style="width:20px">1</th>
                            <th style="width:20px">2</th>
                            <th style="width:20px">3</th>
                            <th style="width:20px">4</th>
                            <th style="width:20px">5</th>
                            <th style="width:50px;">Prom</th>
                        </tr>

                        @if($resultados)
                            @foreach($resultados as $resultado)
                                <tr>
                                    <td>{{utf8_encode($resultado->pregunta)}}</td>
                                    <td style="color:#5454A6">{{utf8_encode($resultado->descripcionpregunta)}}</td>
                                    <td style="text-align: right">{{$resultado->v1}}</td>
                                    <td style="text-align: right">{{$resultado->v2}}</td>
                                    <td style="text-align: right">{{$resultado->v3}}</td>
                                    <td style="text-align: right">{{$resultado->v4}}</td>
                                    <td style="text-align: right">{{$resultado->v5}}</td>
                                    <td style="text-align: right">{{$resultado->promedio}}</td>
                                </tr>
                            @endforeach
                        @endif
                    </table>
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