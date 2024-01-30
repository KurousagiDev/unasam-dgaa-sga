@extends('layouts.addons.plan_estudios.app')
@section('title')
    <h1 class="page-header text-overflow">Plan de estudios</h1>
@endsection
@section('breadcrumb')
    <li>
        <a href="{{ route('plan_estudios.plan.edit', ['plan' => $plan->id]) }}">{{ $plan->escuela->abreviatura }}</a>
    </li>
    <li class="active">Descripción de la carrera</li>
@endsection

@section('content')
    <div class="row" id="app">
        <div class="col-md-12">
            <div class="panel panel-bordered-default" id="panel" data-target="#panel">
                <div class="anchor" id="bases_legales"></div>
                <div class="panel-heading">
                    <h3 class="panel-title">1.2 Bases legales
                        <ui-button color="primary" type="secondary" icon="add"
                                   @click="agregar('bases_legales')">
                            Agregar
                        </ui-button>
                    </h3>
                </div>
                <div class="panel-body">
                    <div class="row" v-for="(base, index) in plan.bases_legales">
                        <div class="col-md-12">
                            <div class="input-group mar-btm-xs">
                                <input type="text" class="form-control" required
                                       v-model="base.nombre" placeholder="Base legal">
                                <div class="input-group-btn">
                                    <ui-button color="red" type="secondary" icon="remove"
                                               @click="quitar('bases_legales', index)">
                                        Eliminar
                                    </ui-button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="anchor" id="mision_vision"></div>
                <div class="panel-heading">
                    <h3 class="panel-title">1.4 Misión y visión de la facultad
                    </h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-6">
                            <ui-textbox floating-label label="Misión de la facultad" multi-line :rows="5" required
                                        v-model="plan.mision.descripcion_mision"></ui-textbox>
                        </div>
                        <div class="col-md-6">
                            <ui-textbox floating-label label="Visión de la facultad" multi-line :rows="5" required
                                        v-model="plan.vision.descripcion_vision"></ui-textbox>
                        </div>
                    </div>
                </div>
                <div class="anchor" id="justificacion"></div>
                <div class="panel-heading">
                    <h3 class="panel-title">1.5 Justificación de mejora continua de planes de estudio basado en el enfoque por competencias.
                    </h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12">
                            <ui-textbox floating-label label="Justificación" multi-line :rows="10" required
                                        v-model="plan.justificacion"></ui-textbox>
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
                <div class="badge badge-success badge-icon badge-fw pull-left">1</div>
                Datos y aspectos generales
            </h6>
        </div>
        <div class="list-group bg-trans">
            <a href="#bases_legales" class="list-group-item list-item-sm">
                <div class="badge badge-primary badge-icon badge-fw pull-left"></div>
                Bases legales
            </a>
            <a href="#mision_vision" class="list-group-item list-item-sm">
                <div class="badge badge-primary badge-icon badge-fw pull-left"></div>
                Misión y visión
            </a>
            <a href="#justificacion" class="list-group-item list-item-sm">
                <div class="badge badge-primary badge-icon badge-fw pull-left"></div>
                Justificación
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
                    bases_legales: [],
                    mision: {
                        descripcion_mision: ''
                    },
                    vision: {},
                    justificacion: ''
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
                    this.$http.get('/api/plan_estudios/plan/' + '{{ $plan->id }}' + '/descripcion_carrera').then(function(response) {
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
                    this.$http.post('/api/plan_estudios/plan/' + '{{ $plan->id }}' + '/descripcion_carrera', this.plan)
                        .then(function(response) {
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
