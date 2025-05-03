@extends('plan_estudios::layouts.app')
@section('header')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent p-0">
            <li class="breadcrumb-item"><a href="#" class="text-decoration-none">{{ $plan->escuela->nombre }}</a></li>
            <li class="breadcrumb-item active">Plan de estudios</li>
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
                    <div class="anchor" id="distribucion"></div>
                    <div class="card-title">
                        <h3>7.1 Distribución de asignaturas según áreas formativas</h3>
                    </div>
                    <div class="card-text">
                        <div class="row">
                            <div class="col-md-12">
                                <table class="table table-sm table-bordered">
                                    <thead>
                                        <tr>
                                            <th class="text-center" rowspan="2">Código</th>
                                            <th class="text-center" rowspan="2">Asignatura</th>
                                            <th class="text-center" rowspan="2">Créd.<ui-tooltip>Créditos</ui-tooltip></th>
                                            <th class="text-center" colspan="4">Horas</th>
                                            <th class="text-center" rowspan="2">Tipo</th>
                                            <th class="text-center" rowspan="2">Ci.<ui-tooltip>Ciclo</ui-tooltip></th>
                                            <th class="text-center" rowspan="2">Áreas de formación</th>
                                            <th class="text-center" colspan="4">Componente</th>
                                            <th class="text-center" rowspan="2">Requisitos</th>
                                        </tr>
                                        <tr>
                                            <th class="text-center">T<ui-tooltip>Teoría</ui-tooltip></th>
                                            <th class="text-center">P<ui-tooltip>Práctica</ui-tooltip></th>
                                            <th class="text-center">V<ui-tooltip>Virtual</ui-tooltip></th>
                                            <th class="text-center">TH<ui-tooltip>Total de horas</ui-tooltip></th>
                                            <th class="text-center">Inv.<ui-tooltip>Investigación</ui-tooltip></th>
                                            <th class="text-center">Ciu.<ui-tooltip>Ciudadanía</ui-tooltip></th>
                                            <th class="text-center">Res.<ui-tooltip>Responsabilidad social</ui-tooltip></th>
                                            <th class="text-center">Exp.<ui-tooltip>Experiencia pre profesional</ui-tooltip></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(curso, index) in plan.cursos">
                                            <td class="text-center text-nowrap">@{{ curso.codigo }}</td>
                                            <td class="text-start">@{{ curso.nombre }}</td>
                                            <td class="text-center">@{{ curso.numero_creditos }}</td>
                                            <td class="text-center">@{{ curso.horas_teoria }}</td>
                                            <td class="text-center">@{{ curso.horas_practica }}</td>
                                            <td class="text-center">@{{ curso.horas_laboratorio }}</td>
                                            <td class="text-center">@{{ curso.horas_totales }}</td>
                                            <td class="text-center">@{{ curso.tipo }}</td>
                                            <td class="text-center">@{{ curso.ciclo }}</td>
                                            <td class="p-0">
                                                <select v-model="curso.curso_area_formativa_id" class="form-select form-select-sm rounded-0"
                                                        style="width: 100%;">
                                                    <option :value="area.id" v-for="area in areas">
                                                        @{{ area.nombre }}
                                                    </option>
                                                </select>
                                            </td>
                                            <td>
                                                <ui-radio :name="'curso' + curso.id" v-model="curso.componente" true-value="investigacion"></ui-radio>
                                            </td>
                                            <td>
                                                <ui-radio :name="'curso' + curso.id" v-model="curso.componente" true-value="ciudadania"></ui-radio>
                                            </td>
                                            <td>
                                                <ui-radio :name="'curso' + curso.id" v-model="curso.componente" true-value="responsabilidad"></ui-radio>
                                            </td>
                                            <td>
                                                <ui-radio :name="'curso' + curso.id" v-model="curso.componente" true-value="experienciapre"></ui-radio>
                                            </td>
                                            <td class="text-center">@{{ curso.requisitos }}</td>
                                        </tr>
                                    </tbody>
                                </table>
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
                <span class="badge bg-success rounded-pill me-2">4</span>
                Perfil de egreso
            </h6>
        </div>
        <div class="list-group">
            <a href="#distribucion" class="list-group-item list-group-item-action">
                <span class="badge bg-primary rounded-pill me-2"></span>
                Distribución de asignaturas según áreas formativas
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
                    cursos: []
                },
                areas: [],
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
                    this.$http.get('/api/plan_estudios/plan/' + '{{ $plan->id }}' + '/plan_estudios').then(function(response) {
                        this.plan = response.data.plan;
                        this.areas = response.data.areas;
                        this.loading = false;
                    });
                },
                obtenerLongitudArea: function(area) {
                    let c = 0;
                    for (let i in area.competenciasespecificas) {
                        let competencia = area.competenciasespecificas[i];
                        for (let j in competencia.unidadescompetenciasespecificas) {
                            c++;
                        }
                    }
                    return c === 0 ? 1 : c;
                },
                guardar: function() {
                    this.loading = true;
                    this.$http.post('/api/plan_estudios/plan/' + '{{ $plan->id }}' + '/plan_estudios', this.plan)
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
