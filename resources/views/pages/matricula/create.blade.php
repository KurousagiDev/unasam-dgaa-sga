@extends('layout.principal')
@section('pagetitle', 'Prematrícula')

{{--Cabecera--}}
@section('title')
    <h1 class="page-header text-overflow">Prematrícula</h1>
@endsection
@section('breadcrumb')
    <li><a href="{{url('/')}}">Inicio</a></li>
@endsection

{{--Content--}}
@section('content')
    <div class="panel panel-bordered-primary panel-primary" id="app">
        <div class="panel-heading">
            <h3 class="panel-title">
                Prematrícula
            </h3>
        </div>
        <div class="panel-body">
            <div class="row">
                <div class="jumbotron text-main">
                    <h1>Estimado estudiante Santiaguino:</h1>

                    <p>Se le invoca realizar la <b><i>PREMATRICULA</i></b>, de manera consciente y bajo responsabilidad
                        personal de preinscribirse a las materias que
                        <b>espera matricularse y aprobar satisfactoriamente</b> en el semestre académico 2016-II</p>

                    <p><a role="button" class="btn btn-primary btn-lg">Acepto haber leído este aviso</a></p>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-4">
                    <p><b>Promedio ponderado: </b>{{$promedios->promediogeneral}}</p>
                </div>
                <div class="col-sm-4">
                    <p><b>Promedio ponderado en el semestre anterior: </b>{{$promedios->promediosemestreanterior}}</p>
                </div>
            </div>
            <div class="row">
                <p class="text-success">Por el periodo de prematrícula, puede matricularse hasta a <b>24</b> créditos
                </p>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <h3>Pendientes</h3>
                    <table class="table table-bordered table-condensed">
                        <thead>
                        <tr>
                            <th>Curso</th>
                            <th>Ciclo</th>
                            <th>Creditos</th>
                            <th>Veces</th>
                            <th>Control</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($cursos_pendientes as $curso)
                            <tr>
                                <td>{{$curso->Nombre}}</td>
                                <td>{{$curso->Ciclo}}</td>
                                <td>{{$curso->NumeroCreditos}}</td>
                                <td>{{$curso->veces}}</td>
                                <td>
                                    <button class="btn btn-xs btn-primary">Seleccionar</button>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="col-md-4">
                    <h3>Actuales</h3>
                    <table class="table table-bordered table-condensed">
                        <thead>
                        <tr>
                            <th>Curso</th>
                            <th>Ciclo</th>
                            <th>Creditos</th>
                            <th>Veces</th>
                            <th>Control</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($cursos_actuales as $curso)
                            <tr>
                                <td>{{$curso->Nombre}}</td>
                                <td>{{$curso->Ciclo}}</td>
                                <td>{{$curso->NumeroCreditos}}</td>
                                <td>{{$curso->veces}}</td>
                                <td>
                                    <button class="btn btn-xs btn-primary">Seleccionar</button>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

@endsection
{{--Custom Imports--}}
@section('css')
    <link rel="stylesheet" href="{{asset('css/plugins/bootstrap-datepicker.css')}}">

@endsection
@section('js')
    <script src="{{asset('js/plugins/lodash.js')}}"></script>
    <script>
        new Vue({
            el: '#app',

        });
    </script>
@endsection