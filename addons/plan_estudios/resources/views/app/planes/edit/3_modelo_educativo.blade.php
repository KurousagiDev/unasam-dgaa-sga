@extends('plan_estudios::layouts.app')
@section('header')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent p-0">
            <li class="breadcrumb-item"><a href="#" class="text-decoration-none">{{ $plan->escuela->nombre }}</a></li>
            <li class="breadcrumb-item active">Modelo educativo de la universidad</li>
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
                    <div class="anchor" id="fundamentacion"></div>
                    <div class="card-title">
                        <h3>3.3 Fundamentacion de la Carrera</h3>
                    </div>
                    <div class="card-text">
                        <div class="row">
                            <div class="col-md-12">
                                <ui-textbox floating-label label="Fundamentación" multi-line :rows="10" required
                                            v-model="plan.fundamentacion_carrera"></ui-textbox>
                            </div>
                        </div>
                    </div>
                    
                    <div class="anchor" id="objetivos_educacionales"></div>
                    <div class="card-title">
                        <h3>3.4 Objetivos educacionales de la formación profesional
                            <ui-button color="primary" type="secondary" icon="add"
                                       @click="agregar('objetivos_educacionales')">
                                Agregar
                            </ui-button>
                        </h3>
                    </div>
                    <div class="card-text">
                        <div class="row mb-2" v-for="(objetivo, index) in plan.objetivos_educacionales">
                            <div class="col-md-12">
                                <div class="input-group">
                                    <input type="text" class="form-control" required
                                           v-model="objetivo.descripcion" placeholder="Objetivo educacional">
                                    <ui-button color="red" type="secondary" icon="remove"
                                               @click="quitar('objetivos_educacionales', index)">
                                        Eliminar
                                    </ui-button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="anchor" id="competencias_academicas"></div>
                    <div class="card-title">
                        <h3>3.5.1 Competencias Académicas
                            <ui-button color="primary" type="secondary" icon="add"
                                       @click="agregar('competencias_academicas')">
                                Agregar
                            </ui-button>
                        </h3>
                    </div>
                    <div class="card-text">
                        <div class="row mb-2" v-for="(competencia, index) in plan.competencias_academicas">
                            <div class="col-md-12">
                                <div class="input-group">
                                    <input type="text" class="form-control" required
                                           v-model="competencia.descripcion"
                                           placeholder="Competencia académica">
                                    <ui-button color="red" type="secondary" icon="remove"
                                               @click="quitar('competencias_academicas', index)">
                                        Eliminar
                                    </ui-button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="anchor" id="requisitos_ingreso"></div>
                    <div class="card-title">
                        <h3>3.5.2 Requisitos de postulación e ingreso</h3>
                    </div>
                    <div class="card-text">
                        <div class="row">
                            <div class="col-md-12">
                                <ui-textbox v-model="plan.requisitos_ingreso" multi-line rows="5"></ui-textbox>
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
        <button class="btn btn-primary btn-lg" @click="guardar" :disabled="loading">
            <i class="psi-save me-2"></i> Guardar
        </button>
    </div>
    <div class="p-2 text-center">
        <ui-button buttonType="a" style="width: 80%" size="small" href="{{ route('plan_estudios.plan.edit', [$plan]) }}"
                   type="secondary" color="black">
            <i class="psi-arrow-out-left me-2"></i> Atrás
        </ui-button>
    </div>
    <hr>
    <h5 class="p-3 text-uppercase fw-bold">Navegación</h5>
    <div class="list-group">
        <div class="list-group-item">
            <h6 class="text-uppercase mb-0">
                <span class="badge bg-success rounded-pill me-2">2</span>
                Modelo educativo
            </h6>
        </div>
        <div class="list-group">
            <a href="#fundamentacion" class="list-group-item list-group-item-action">
                <span class="badge bg-primary rounded-pill me-2"></span>
                Fundamentacion
            </a>
            <a href="#objetivos_educacionales" class="list-group-item list-group-item-action">
                <span class="badge bg-primary rounded-pill me-2"></span>
                Objetivos educacionales
            </a>
            <a href="#competencias_academicas" class="list-group-item list-group-item-action">
                <span class="badge bg-primary rounded-pill me-2"></span>
                3.5.1 Competencias Académicas
            </a>
            <a href="#requisitos_ingreso" class="list-group-item list-group-item-action">
                <span class="badge bg-primary rounded-pill me-2"></span>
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
                this.loading = true;
                this.obtenerDatos();
            },
            methods: {
                obtenerDatos: function() {
                    this.loading = true;
                    this.$http.get('/api/plan_estudios/plan/' + '{{ $plan->id }}' + '/modelo_educativo').then(function(response) {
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
                    this.$http.post('/api/plan_estudios/plan/' + '{{ $plan->id }}' + '/modelo_educativo', this.plan)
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
