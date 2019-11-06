@extends('layouts.plan_estudios.app')
@section('content')
    <div class="row" id="app">
        <div class="col-md-12">
            <div class="panel panel-bordered-default">
                <div class="panel-heading">
                    <h3 class="panel-title">Listado de cursos en su departamento académico</h3>
                </div>
                <div class="panel-body" id="panel_carga" data-target="#panel_carga">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-2 text-center">
                                    <div class="icon-wrap icon-circle bg-primary mar-ver">
                                        <div class="icon-txt text-bold">1</div>
                                    </div>
                                </div>
                                <div class="col-md-10">
                                    <h5>Datos y aspectos generales</h5>
                                    <ui-progress-linear color="primary" type="determinate"
                                                        progress="75"></ui-progress-linear>
                                    <p style="font-size: 10px" class="text-thin text-muted">Completado al 75%</p>
                                    <ul class="list-group">
                                        <li class="list-group-item list-item-sm">Datos generales <span class="badge badge-success">11</span></li>
                                        <li class="list-group-item list-item-sm">1.2 Bases legales</li>
                                        <li class="list-group-item list-item-sm">1.4 Misión de la facultad</li>
                                        <li class="list-group-item list-item-sm">
                                            1.5 Justificación de actualización del plan de estudios
                                        </li>
                                        <li class="list-group-item list-item-sm">
                                            3.4 Objetivos educacionales de la formación profesional
                                        </li>
                                    </ul>
                                    <ui-button color="primary" icon="edit">Modificar</ui-button>
                                </div>
                            </div>
                            <hr>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-12">
            <div class="panel panel-bordered-default">
                <div class="panel-heading">
                    <h3 class="panel-title">Listado de cursos en su departamento académico</h3>
                </div>
                <div class="panel-body" id="panel_carga" data-target="#panel_carga">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="list-group">
                                <div class="list-group-item">
                                    <div class="row">
                                        <div class="col-md-2 text-center">
                                            <div class="icon-wrap icon-circle bg-primary mar-ver">
                                                <div class="icon-txt text-bold">1</div>
                                            </div>
                                        </div>
                                        <div class="col-md-10">
                                            <h5>Datos y aspectos generales</h5>
                                            <ui-progress-linear color="primary" type="determinate"
                                                                progress="75"></ui-progress-linear>
                                            <p style="font-size: 10px" class="text-thin">Completado al 75%</p>
                                            <ul>
                                                <li>Datos generales <span class="badge badge-success">11</span></li>
                                                <li>1.2 Bases legales</li>
                                                <li>1.4 Misión de la facultad</li>
                                                <li>1.5 Justificación de actualización del plan de estudios</li>
                                                <li>3.4 Objetivos educacionales de la formación profesional</li>
                                            </ul>
                                            <ui-button color="primary" icon="edit">Modificar</ui-button>
                                        </div>
                                    </div>

                                </div>
                                <div class="list-group-item">
                                    <div class="row">
                                        <div class="col-md-2 text-center">
                                            <div class="icon-wrap icon-circle bg-primary mar-ver">
                                                <div class="icon-txt text-bold">2</div>
                                            </div>
                                        </div>
                                        <div class="col-md-10">
                                            <h5>Diagnóstico y competencias</h5>
                                            <ui-progress-linear color="primary" type="determinate"
                                                                progress="55"></ui-progress-linear>
                                            <p style="font-size: 10px" class="text-thin">Completado al 55%</p>
                                            <ui-button color="primary" icon="edit">Modificar</ui-button>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <ui-alert v-show="true">
                                Hi everybody! This is the default alert.
                            </ui-alert>

                            <ui-button color="primary">Normal</ui-button>
                            <ui-button color="primary" raised>Raised</ui-button>
                            <ui-button color="primary" loading="true">Loading</ui-button>
                            <ui-button color="primary" disabled>Disabled</ui-button>
                            <ui-button color="primary" icon="add" :size="'large'">With Icon</ui-button>
                            <button class="btn btn-primary">Hello</button>
                        </div>
                    </div>


                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="panel panel-bordered-default">
                <div class="panel-heading">
                    <h3 class="panel-title">Datos generales</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12">
                            <ui-progress-linear color="primary" type="determinate" progress="75"></ui-progress-linear>
                            <p style="font-size: 10px" class="text-thin">Completado al 75%</p>
                        </div>
                        <div class="col-md-12">
                            {{$datos->nombre}}
                        </div>
                    </div>
                </div>
                <div class="panel-footer">
                    <div class="row">
                        <div class="col-md-12 text-right">
                            <ui-button color="green" icon="edit">Modificar</ui-button>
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
            el: "#app"
        });
    </script>
@endsection