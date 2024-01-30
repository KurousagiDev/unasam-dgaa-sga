@extends('layouts.addons.plan_estudios.app')
@section('title')
    <h1 class="page-header text-overflow">Plan de estudios</h1>
@endsection
@section('breadcrumb')
    <li>
        <a href="{{ route('plan_estudios.plan.edit', ['plan' => $plan->id]) }}">{{ $plan->escuela->abreviatura }}</a>
    </li>
    <li class="active">Modelo educativo de la universidad</li>
@endsection

@section('content')
    <div class="row" id="app">
        <div class="col-md-12">
            <div class="panel panel-bordered-default" id="panel" data-target="#panel">
                <div class="anchor" id="fundamentacion"></div>
                <div class="panel-heading">
                    <h3 class="panel-title">3.3 Fundamentacion de la Carrera
                    </h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12">
                            <ui-textbox floating-label label="Fundamentación" multi-line :rows="10" required
                                        v-model="plan.fundamentacion_carrera"></ui-textbox>
                        </div>
                    </div>
                </div>
                <div class="anchor" id="objetivos_educacionales"></div>
                <div class="panel-heading">
                    <h3 class="panel-title">3.4 Objetivos educacionales de la formación profesional
                        <ui-button color="primary" type="secondary" icon="add"
                                   @click="agregar('objetivos_educacionales')">
                            Agregar
                        </ui-button>
                    </h3>
                </div>
                <div class="panel-body">
                    <div class="row" v-for="(objetivo, index) in plan.objetivos_educacionales">
                        <div class="col-md-12">
                            <div class="input-group mar-btm-xs">
                                <input type="text" class="form-control" required
                                       v-model="objetivo.descripcion" placeholder="Objetivo educacional">
                                <div class="input-group-btn">
                                    <ui-button color="red" type="secondary" icon="remove"
                                               @click="quitar('objetivos_educacionales', index)">
                                        Eliminar
                                    </ui-button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="anchor" id="competencias_academicas"></div>
                <div class="panel-heading">
                    <h3 class="panel-title">3.5.1 Competencias Académicas
                        <ui-button color="primary" type="secondary" icon="add"
                                   @click="agregar('competencias_academicas')">
                            Agregar
                        </ui-button>
                    </h3>
                </div>
                <div class="panel-body">
                    <div class="row" v-for="(competencia, index) in plan.competencias_academicas">
                        <div class="col-md-12">
                            <div class="input-group mar-btm-xs">
                                <input type="text" class="form-control" required
                                       v-model="competencia.descripcion"
                                       placeholder="Competencia académica">
                                <div class="input-group-btn">
                                    <ui-button color="red" type="secondary" icon="remove"
                                               @click="quitar('competencias_academicas', index)">
                                        Eliminar
                                    </ui-button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="anchor" id="requisitos_ingreso"></div>
                <div class="panel-heading">
                    <h3 class="panel-title">3.5.2 Requisitos de postulación e ingreso</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12">
                            <ui-textbox v-model="plan.requisitos_ingreso" multi-line rows="5"></ui-textbox>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('containerclass', 'aside-in aside-bright')
@section('aside')
    <div class="pad-all text-center">
        <ui-button style="width: 100%; height: 4rem; font-size: 1.2rem;" size="large" :loading="loading" color="primary"
                   @click="guardar">Guardar
        </ui-button>
    </div>
    <div class="pad-all text-center">
        <ui-button buttonType="a" style="width: 100%; height: 4rem; font-size: 1.2rem" size="small" href="{{ route('plan_estudios.plan.edit', [$plan]) }}"
                   type="secondary" color="red" raised>Atrás
        </ui-button>
    </div>
    <hr>
    <h5 class="pad-all text-main text-uppercase text-bold">Navegación</h5>
    <div class="list-group bg-trans">
        <div class="list-group-item list-item-sm">
            <h6 class="text-uppercase">
                <div class="badge badge-success badge-icon badge-fw pull-left">2</div>
                Modelo educativo
            </h6>
        </div>
        <div class="list-group bg-trans">
            <a href="#fundamentacion" class="list-group-item list-item-sm">
                <div class="badge badge-primary badge-icon badge-fw pull-left"></div>
                Fundamentacion
            </a>
            <a href="#objetivos_educacionales" class="list-group-item list-item-sm">
                <div class="badge badge-primary badge-icon badge-fw pull-left"></div>
                Objetivos educacionales
            </a>
            <a href="#competencias_academicas" class="list-group-item list-item-sm">
                <span class="badge badge-primary badge-icon badge-fw pull-left"></span>
                3.5.1 Competencias Académicas
            </a>
            <a href="#requisitos_ingreso" class="list-group-item list-item-sm">
                <span class="badge badge-primary badge-icon badge-fw pull-left"></span>
                3.5.2 Requisitos de postulación
            </a>
        </div>
    </div>
@endsection
@section('js')
    <script>
        new Vue({
            el: "#main_app",
            data: {
                plan: {
                    estudio_demanda: {
                        fundamentacion_carrera: '',
                        objetivos_educacionales: '',
                        competencias_academicas: '',
                        requisitos_ingreso: ''
                    }
                },
                loading: false,
                filtro: ''
            },
            mounted: function() {
                $("#panel").niftyOverlay();
                this.obtenerDatos();
            },
            methods: {
                obtenerDatos: function() {
                    $("#panel").niftyOverlay('show');
                    this.$http.get('/api/plan_estudios/plan/' + '{{ $plan->id }}' + '/modelo_educativo').then(function(response) {
                        this.plan = response.data.plan;
                        $("#panel").niftyOverlay('hide');
                    });
                },
                agregar: function(arreglo) {
                    this.plan[arreglo].push({});
                },
                quitar: function(arreglo, index) {
                    this.plan[arreglo].splice(index, 1);
                },
                guardar: function() {
                    this.loading = true;
                    $("#panel").niftyOverlay('show');
                    this.$http.post('/api/plan_estudios/plan/' + '{{ $plan->id }}' + '/modelo_educativo', this.plan).then(function(response) {
                        this.loading = false;
                        $("#panel").niftyOverlay('hide');
                        this.obtenerDatos();
                        $.niftyNoty({
                            type: 'success',
                            container: "floating",
                            title: 'Completado',
                            message: 'Datos guardados',
                            closeBtn: true,
                            timer: 500
                        });
                    }).catch(function(response) {
                        this.loading = false;
                        $("#panel").niftyOverlay('hide');
                        $.niftyNoty({
                            type: 'danger',
                            container: "floating",
                            title: 'Error',
                            message: 'No guardado',
                            closeBtn: true,
                            timer: 500
                        });
                    });
                }
            }
        });
    </script>
@endsection
@section('css')
    <style>
        .table-control {
            border-radius: 0;
            border-color: rgba(0, 0, 0, 0);
        }

        .mar-btm-xs {
            margin-bottom: 3px;
        }

        .text-middle {
            vertical-align: middle !important;
        }

        .panel-title {
            font-weight: 500;
        }

        .anchor {
            display: block;
            height: 92px;
            margin-top: -92px;
            visibility: hidden;
        }

        html {
            scroll-behavior: smooth;
        }

        #aside-container,
        #navbar,
        #mainnav-container {
            position: fixed !important;
        }

        textarea {
            overflow: auto !important;
        }
    </style>
@endsection
