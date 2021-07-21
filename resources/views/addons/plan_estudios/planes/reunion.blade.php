@extends('layouts.addons.plan_estudios.app')
@section('title')
    <h1 class="page-header text-overflow">Plan de estudios</h1>
@endsection
@section('breadcrumb')
    <li>Reuniones de trabajo</li>
@endsection

@section('content')
    <div class="row" id="app">
        <div class="col-md-12">
            <div class="panel panel-bordered-default">
                <div class="panel panel-bordered-default">
                    <div class="panel-heading">
                        <h3 class="panel-title">Proceso de mejora continua de los planes de estudios en el enfoque por
                            competencias</h3>
                    </div>
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-4">
                                <h5>Facultad: <small>{{$plan->escuela->facultad->nombre}}</small></h5>
                            </div>
                            <div class="col-md-4">
                                <h5>Carrera profesional: <small>{{$plan->escuela->nombre}}</small></h5>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <h5>Fecha: <small>{{Carbon::now()->format('d/m/Y')}}</small></h5>
                            </div>
                            <div class="col-md-4">
                                <h5>Carrera profesional: <small>{{Carbon::now()->format('H:i:s')}}</small></h5>
                            </div>
                            <div class="col-md-4">
                                <h5>Lugar: <small>Huaraz</small></h5>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-8">
                               <div class="form-group">
                                   <label for="asunto" class="control-label"><h5>Asunto</h5></label>
                                   <input type="text" class="form-control" id="asunto" name="asunto">
                               </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="temas_abordados" class="control-label"><h5>Temas abordados</h5></label>
                                    <textarea class="form-control" id="temas_abordados" name="temas_abordados" rows="8"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="sugerencias" class="control-label"><h5>Sugerencias</h5></label>
                                    <textarea class="form-control" id="sugerencias" name="sugerencias" rows="8"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <ui-button style="width: 100%; height: 4rem; font-size: 1.2rem;" size="large" color="primary"
                                           @click="guardar">Guardar
                                </ui-button>
                            </div>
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
            el: "#app",
            methods: {
                guardar: function () {
                    $.niftyNoty({
                        type: 'success',
                        container: "floating",
                        title: 'Completado',
                        message: 'Datos guardados',
                        closeBtn: true,
                        timer: 500
                    });
                }
            }
        });
    </script>
@endsection
@section('css')
    <link rel="stylesheet" href="{{asset('css/plan_estudios/extras.css')}}">
    <style>
        td {
            vertical-align: middle !important;
        }
    </style>
@endsection