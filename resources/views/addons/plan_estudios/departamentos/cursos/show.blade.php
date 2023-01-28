@extends('layouts.addons.plan_estudios.app')
@section('title')
    <h1 class="page-header text-overflow">Registrar observaciones a sumillas</h1>
@endsection
@section('breadcrumb')
    <li>
        <a href="#">{{$departamento->nombre}}</a>
    </li>
    <li class="active">{{utf8_decode($curso->Nombre)}}</li>
@endsection
@section('content')
    <div class="row" id="app">
        <div class="col-md-5">
            <div class="panel panel-bordered-default" id="panel" data-target="#panel">
                <div class="panel-heading">
                    <h3 class="panel-title">Sumilla</h3>
                </div>
                <div class="panel-body" id="panel_carga" data-target="#panel_carga">
                    <div class="row">
                        <div class="col-md-12">
                            <h5>Resumen</h5>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            {!! utf8_encode(nl2br($curso->resumen)) !!}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <h5>Relación con el perfil del egresado</h5>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <h6>Competencia genérica o específica</h6>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            {{$curso->unidad_competencia->competencia->descripcion}}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <h6>Unidad de competencia</h6>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            {{utf8_encode($curso->unidad_competencia->descripcion)}}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <h6>Capacidades</h6>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <ul>
                                @foreach($curso->capacidades as $capacidad)
                                    <li>{{utf8_encode($capacidad->nombre)}}</li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <h6>Problemas</h6>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <ul>
                                    @foreach($curso->problemas as $problema)
                                        <li>{{utf8_encode($problema->descripcion)}}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-7">
            <div class="panel panel-bordered-default">
                <div class="panel-heading">
                    <h3 class="panel-title">Observaciones</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12 table-responsive">
                            <table class="table table-condensed table-bordered table-small">
                                <thead>
                                <tr>
                                    <th>Observacion</th>
                                    <th>Observador</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($curso->observaciones_sumilla as $observacion)
                                    <tr>
                                        <td>{{utf8_encode($observacion->observacion)}}</td>
                                        <td style="white-space: nowrap">{{utf8_encode($observacion->observador->NombreCompleto)}}</td>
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
@section('js')
    <script>
        new Vue({
            el: "#main_app",
            data: {},
            created: function () {

            },
            mounted: function () {
            }
        });
    </script>
@endsection