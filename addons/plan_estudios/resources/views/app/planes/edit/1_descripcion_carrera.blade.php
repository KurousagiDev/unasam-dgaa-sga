@extends('plan_estudios::layouts.app')
@section('header')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent p-0">
            <li class="breadcrumb-item"><a href="#" class="text-decoration-none">{{ $plan->escuela->nombre }}</a></li>
            <li class="breadcrumb-item active">Descripción de la carrera</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 display-6 fw-bold">Plan de estudios</h1>
    <p class="lead">Edición de plan de estudios</p>
@endsection
@section('content')
    <div class="row" id="app">
        <div class="col-12">
            <div class="card">
                <div class="card-body" id="panel_carga" data-target="#panel_carga">
                    <div class="anchor" id="bases_legales"></div>
                    <div class="card-title">
                        <h3>1.2 Bases legales
                            <ui-button color="primary" type="secondary" icon="add"
                                       @click="agregar('bases_legales')">
                                Agregar
                            </ui-button>
                        </h3>
                    </div>
                    <div class="card-text">
                        <div class="row mb-2" v-for="(base, index) in plan.bases_legales">
                            <div class="col-md-12">
                                <div class="input-group mb-1">
                                    <input type="text" class="form-control" required
                                           v-model="base.nombre" placeholder="Base legal">
                                    <ui-button color="red" type="secondary" icon="remove"
                                               @click="quitar('bases_legales', index)">
                                        Eliminar
                                    </ui-button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="anchor" id="mision_vision"></div>
                    <div class="card-title">
                        <h3>1.4 Misión y visión de la facultad</h3>
                    </div>
                    <div class="card-text">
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
                    <div class="card-title">
                        <h3>1.5 Justificación de mejora continua de planes de estudio basado en el enfoque por competencias.</h3>
                    </div>
                    <div class="card-text">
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
    </div>
@endsection
@section('aside')
    <div class="p-2 text-center">
        <ui-button buttonType="a" style="width: 80%" size="small" href="{{ route('plan_estudios.plan.edit', [$plan]) }}"
                   type="secondary" color="black">
            <i class="psi-arrow-out-left me-2"></i> Atrás
        </ui-button>
    </div>
    <div class="p-2 text-center">
        <button class="btn btn-primary btn-lg" @click="guardar">
            <i class="psi-save me-2"></i> Guardar
        </button>

    </div>
    <hr>
    <h5 class="p-3 text-uppercase fw-bold">Navegación</h5>
    <div class="list-group">
        <div class="list-group-item">
            <h6 class="text-uppercase mb-0">
                <span class="badge bg-success rounded-pill me-2">1</span>
                Datos y aspectos generales
            </h6>
        </div>
        <div class="list-group">
            <a href="#bases_legales" class="list-group-item list-group-item-action">
                <span class="badge bg-primary rounded-pill me-2"></span>
                Bases legales
            </a>
            <a href="#mision_vision" class="list-group-item list-group-item-action">
                <span class="badge bg-primary rounded-pill me-2"></span>
                Misión y visión
            </a>
            <a href="#justificacion" class="list-group-item list-group-item-action">
                <span class="badge bg-primary rounded-pill me-2"></span>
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
                this.loading = true;
                this.obtenerDatos();
            },
            methods: {
                obtenerDatos: function() {
                    this.loading = true;
                    this.$http.get('/api/plan_estudios/plan/' + '{{ $plan->id }}' + '/descripcion_carrera').then(function(response) {
                        this.plan = response.data.plan;
                        this.loading = false;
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
                    this.$http.post('/api/plan_estudios/plan/' + '{{ $plan->id }}' + '/descripcion_carrera', this.plan)
                        .then(function(response) {
                            this.loading = false;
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
        .mar-btm-xs {
            margin-bottom: 3px;
        }

        .text-middle {
            vertical-align: middle !important;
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
