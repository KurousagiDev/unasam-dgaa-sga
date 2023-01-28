@extends('layouts.evaluacion_competencias.app')
@section('title')
    <h1 class="page-header text-overflow">Registro de notas por capacidad</h1>
@endsection
@section('breadcrumb')
    <li>{{$carga->trabajadorteoria->NombreCompleto}}</li>
    <li>{{$carga->datoscurso->Nombre}}</li>
    <li class="active">Seccion: {{$carga->Seccion}}</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-bordered-default">
                <div class="panel-heading">
                    <div class="panel-control">
                        <ul class="nav nav-tabs">
                            <li class="active"><a data-toggle="tab" href="#detallado" aria-expanded="false">Detallado</a></li>
                            <li class=""><a data-toggle="tab" href="#resumido" aria-expanded="true">Resumido</a></li>
                        </ul>
                    </div>
                    <h3 class="panel-title">{{$carga->datoscurso->Nombre}}, Seccion: {{$carga->Seccion}}</h3>
                </div>
                <div class="panel-body">
                    <div class="tab-content">
                        <div id="detallado" class="tab-pane fade  active in">
                            @foreach($capacidades as $capacidad)
                                <div class="row">
                                    <div class="col-md-12">
                                        <table class="table table-bordered table-condensed">
                                            <thead>
                                            <tr>
                                                <th width="15%" class="text-middle">Capacidad</th>
                                                @foreach($capacidad->indicadores as $indicador)
                                                    <th>{{utf8_encode($indicador->nombre)}}</th>
                                                @endforeach
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <tr>
                                                <td class="text-middle">{{utf8_encode($capacidad->nombre)}}</td>
                                                @foreach($capacidad->indicadores as $indicador)
                                                    <td class="text-middle">
                                                        <ul class="list-group" style="margin-bottom: 0 !important">
                                                            @foreach($capacidad->niveles as $key=>$nivel)
                                                                <li class="list-group-item list-item-sm">
                                                                    {{$nivel->nombre}}
                                                                    <span class="label label-default pull-right"> {{mt_rand(0,20)}}</span>
                                                                </li>
                                                            @endforeach
                                                        </ul>
                                                    </td>
                                                @endforeach
                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div id="resumido" class="tab-pane fade">
                            @foreach($capacidades as $capacidad)
                                <div class="row">
                                    <div class="col-md-12">
                                        <table class="table table-bordered table-condensed">
                                            <thead>
                                            <tr>
                                                <th width="15%" class="text-middle">Capacidad</th>
                                                @foreach($capacidad->indicadores as $indicador)
                                                    <th width="{{(75 - count($capacidad->indicadores))/4}}%">{{utf8_encode($indicador->nombre)}}</th>
                                                @endforeach
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <tr>
                                                <td class="text-middle">{{utf8_encode($capacidad->nombre)}}</td>
                                                @foreach($capacidad->indicadores as $indicador)
                                                    <td class="text-middle text-center">
                                                        <input type="hidden" value="{{$cumplido = mt_rand(1,4)}}">
                                                        <br>
                                                        @if($cumplido == 1)
                                                            <span class="label label-default">
                                                                <i class="fa fa-remove"></i> Aprendizaje deficiente
                                                            </span>
                                                        @elseif($cumplido == 2)
                                                            <span class="label label-danger">
                                                                <i class="fa fa-warning"></i> Aprendizaje básico
                                                            </span>
                                                        @elseif($cumplido == 3)
                                                            <span class="label label-warning">
                                                                <i class="fa fa-warning"></i> Aprendizaje satisfactorio
                                                            </span>
                                                       @elseif($cumplido == 4)
                                                            <span class="label label-success">
                                                                <i class="fa fa-check"></i> Aprendizaje sobresaliente
                                                            </span>
                                                        @endif
                                                    </td>
                                                @endforeach
                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script>
        new Vue({
            el: "#main_app",
            data: {
                detallado: false,
            },
            created: function () {
                this.obtenerDatos();
                $("#evaluacion_competencias_reportes_notas").addClass('active-sub active')
            },
            methods: {
                obtenerDatos: function () {
                    this.$http.get('/api/evaluacion_competencias/carga/' + '{{$carga->CursoProgramado}}' + '/indicadores').then(function (response) {
                        this.capacidades = response.data.capacidades;
                    });
                },
                seleccionar: function (capacidad) {
                    for (let i in this.capacidades) {
                        this.capacidades[i].seleccionado = false;
                    }
                    capacidad.seleccionado = true;
                    this.capacidad = capacidad;

                },
                guardar: function () {
                    this.loading = true;
                    let self = this;
                    this.$http.get('/api/evaluacion_competencias/carga/' + '{{$carga->CursoProgramado}}' + '/indicadores').then(function (response) {
                        $.niftyNoty({
                            type: 'success',
                            container: "floating",
                            title: 'Completado',
                            message: 'Datos guardados',
                            closeBtn: true,
                            timer: 500
                        });
                    });
                }
            }
        });
    </script>
    <script src="{{asset('js/plugins/match-height.js')}}"></script>
@endsection
