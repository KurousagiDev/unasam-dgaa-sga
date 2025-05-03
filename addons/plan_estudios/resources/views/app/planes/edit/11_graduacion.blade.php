@extends('plan_estudios::layouts.app')
@section('header')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent p-0">
            <li class="breadcrumb-item"><a href="#" class="text-decoration-none">{{ $plan->escuela->nombre }}</a></li>
            <li class="breadcrumb-item active">Graduación y titulación</li>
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
                    <div class="anchor" id="graduacion"></div>
                    <div class="card-title">
                        <h3><b>11 Graduación y titulación</b></h3>
                    </div>
                    
                    <div class="anchor" id="evaluacion_fin"></div>
                    <div class="card-title">
                        <h3>11.1 Evaluación de fin de carrera</h3>
                    </div>
                    <div class="card-text">
                        <ui-textbox floating-label label="Evaluación de fin de carrera" multi-line
                                    rows="8" required v-model="plan.eval_fin_carrera"></ui-textbox>
                    </div>

                    <div class="anchor" id="requisitos_egreso"></div>
                    <div class="card-title">
                        <h3>11.2 Requisitos de egreso</h3>
                    </div>
                    <div class="card-text">
                        <ui-textbox floating-label label="Requisitos de egreso" multi-line
                                    rows="8" required v-model="plan.requisitos_egreso"></ui-textbox>
                    </div>

                    <div class="anchor" id="requisitos_grado"></div>
                    <div class="card-title">
                        <h3>11.3 Requisitos para obtener el grado de bachiller</h3>
                    </div>
                    <div class="card-text">
                        <ui-textbox floating-label label="Requisitos de bachiller" multi-line
                                    rows="8" required v-model="plan.requisitos_bachiller"></ui-textbox>
                    </div>

                    <div class="anchor" id="requisitos_titulacion"></div>
                    <div class="card-title">
                        <h3>11.4 Requisitos para la titulación</h3>
                    </div>
                    <div class="card-text">
                        <ui-textbox floating-label label="Requisitos para la titulación" multi-line
                                    rows="8" required v-model="plan.requisitos_titulo"></ui-textbox>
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
                <span class="badge bg-success rounded-pill me-2">11</span>
                Graduación y titulación
            </h6>
        </div>
        <div class="list-group">
            <a href="#evaluacion_fin" class="list-group-item list-group-item-action">
                <span class="badge bg-primary rounded-pill me-2"></span>
                11.1 Evaluación de fin de carrera
            </a>
            <a href="#requisitos_egreso" class="list-group-item list-group-item-action">
                <span class="badge bg-primary rounded-pill me-2"></span>
                11.2 Requisitos de egreso
            </a>
            <a href="#requisitos_grado" class="list-group-item list-group-item-action">
                <span class="badge bg-primary rounded-pill me-2"></span>
                11.3 Requisitos para obtener el grado de bachiller
            </a>
            <a href="#requisitos_titulacion" class="list-group-item list-group-item-action">
                <span class="badge bg-primary rounded-pill me-2"></span>
                11.4 Requisitos para la titulación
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
                    certificaciones: []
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
                    this.$http.get('/api/plan_estudios/plan/' + '{{ $plan->id }}' + '/graduacion').then(function(response) {
                        this.plan = response.data.plan;
                        this.loading = false;
                    });
                },
                agregar: function(arreglo, item) {
                    let i = item || {};
                    arreglo.push(i);
                },
                quitar: function(arreglo, index) {
                    arreglo.splice(index, 1);
                },
                guardar: function() {
                    this.loading = true;
                    this.$http.post('/api/plan_estudios/plan/' + '{{ $plan->id }}' + '/graduacion', this.plan)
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
