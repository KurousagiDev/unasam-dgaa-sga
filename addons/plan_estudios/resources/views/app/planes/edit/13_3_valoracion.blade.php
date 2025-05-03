@extends('plan_estudios::layouts.app')
@section('header')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent p-0">
            <li class="breadcrumb-item"><a href="#" class="text-decoration-none">{{ $plan->escuela->nombre }}</a></li>
            <li class="breadcrumb-item active">Evaluación del currículo</li>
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
                    <div class="anchor" id="valoracion"></div>
                    <div class="card-title">
                        <h3>13.3 Escala de valoración del Plan de Estudios de las carreras profesionales de la UNASAM</h3>
                    </div>
                    <div class="card-text">
                        <template v-for="grupo in plan.grupos">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5>@{{ grupo.nombre }}</h5>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <table class="table table-sm table-bordered">
                                        <thead>
                                            <tr>
                                                <th width="35%">Variable</th>
                                                <th width="5%">0</th>
                                                <th width="5%">1</th>
                                                <th width="5%">2</th>
                                                <th width="5%">3</th>
                                                <th width="45%">Observaciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(variable, index) in grupo.variables">
                                                <td>@{{ index + 1 }}. @{{ variable.nombre }}</td>
                                                <td>
                                                    <ui-radio :name="'variable' + variable.id" v-model="plan.valoraciones[variable.id].calificacion"
                                                              true-value="0"></ui-radio>
                                                </td>
                                                <td>
                                                    <ui-radio :name="'variable' + variable.id" v-model="plan.valoraciones[variable.id].calificacion"
                                                              true-value="1"></ui-radio>
                                                </td>
                                                <td>
                                                    <ui-radio :name="'variable' + variable.id" v-model="plan.valoraciones[variable.id].calificacion"
                                                              true-value="2"></ui-radio>
                                                </td>
                                                <td>
                                                    <ui-radio :name="'variable' + variable.id" v-model="plan.valoraciones[variable.id].calificacion"
                                                              true-value="3"></ui-radio>
                                                </td>
                                                <td class="p-0">
                                                    <textarea name="observaciones" id="observaciones" class="form-control rounded-0"
                                                              v-model="plan.valoraciones[variable.id].observaciones"></textarea>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </template>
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
                <span class="badge bg-success rounded-pill me-2">13</span>
                Evaluación del currículo
            </h6>
        </div>
        <div class="list-group">
            <a href="#evaluacion" class="list-group-item list-group-item-action">
                <span class="badge bg-primary rounded-pill me-2"></span>
                13.3 Valoración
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
                    grupos: [],
                    valoraciones: [],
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
                    this.$http.get('/api/plan_estudios/plan/' + '{{ $plan->id }}' + '/valoracion').then(function(response) {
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
                    this.$http.post('/api/plan_estudios/plan/' + '{{ $plan->id }}' + '/valoracion', this.plan)
                        .then(function(response) {
                            this.loading = false;
                            this.obtenerDatos();
                            $.niftyNoty({
                                type: response.data.mensaje ? 'warning' : 'success',
                                container: "floating",
                                title: 'Completado',
                                message: response.data.mensaje || 'Datos guardados',
                                closeBtn: true,
                                timer: 5000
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
                },
                obtenerNumero: function(numarea, numcompetencia) {
                    let c = 1;
                    for (area in this.plan.areas) {
                        for (especifica in this.plan.areas[area].competenciasespecificas) {
                            if (area == numarea && numcompetencia == especifica) {
                                return c;
                            }
                            c++;
                        }
                    }
                    return c;
                }
            }
        });
    </script>
@endsection
@section('css')
    <style>
        td,
        th {
            vertical-align: middle !important;
        }

        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            /* display: none; <- Crashes Chrome on hover */
            -webkit-appearance: none;
            margin: 0;
            /* <-- Apparently some margin are still there even though it's hidden */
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
