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
                    <div class="anchor" id="evaluacion"></div>
                    <div class="card-title">
                        <h3>13.1 Evaluación de la coherencia de las competencias genéricas y especificas con el plan de estudios</h3>
                    </div>
                    <div class="card-text">
                        <div class="row">
                            <div class="col-md-12 table-responsive">
                                <form id="form_coherencia">
                                    <table class="table table-sm table-bordered">
                                        <thead>
                                            <tr>
                                                <th class="text-center" width="5%" rowspan="3">Ciclo</th>
                                                <th class="text-center" rowspan="3">Curso</th>
                                                <th class="text-center" :colspan="plan.competencias_genericas.length" rowspan="2">Competencias genéricas</th>
                                                <th class="text-center" :colspan="plan.competencias_especificas_count">Competencias específicas</th>
                                            </tr>
                                            <tr>
                                                <th class="text-center" v-for="(area, index) in plan.areas" :colspan="area.competenciasespecificas.length">
                                                    @{{ area.descripcion }}
                                                </th>
                                            </tr>
                                            <tr>
                                                <th width="5%" class="text-center" v-for="(competencia_generica, index) in plan.competencias_genericas">
                                                    @{{ index + 1 }}
                                                    <ui-tooltip>@{{ competencia_generica.descripcion }}</ui-tooltip>
                                                </th>
                                                <template v-for="(area, index) in plan.areas">
                                                    <th width="5%" class="text-center" v-for="(competencia_especifica, index2) in area.competenciasespecificas">
                                                        @{{ obtenerNumero(index, index2) }}
                                                        <ui-tooltip>@{{ competencia_especifica.descripcion }}</ui-tooltip>
                                                    </th>
                                                </template>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(curso, index) in plan.cursos">
                                                <td class="text-center">@{{ curso.ciclo }}</td>
                                                <td class="">@{{ curso.nombre_curso }}</td>
                                                <td class="text-center p-0" v-for="(competencia_generica, index) in plan.competencias_genericas">
                                                    <input min="0" max="3" type="number" class="form-control rounded-0 text-center"
                                                           v-model.number="plan.coherencias['G-'+curso.id+'-'+competencia_generica.id].calificacion">
                                                </td>
                                                <td class="text-center p-0" v-for="(competencia_especifica, index) in plan.competencias_especificas">
                                                    <input min="0" max="3" type="number" class="form-control rounded-0 text-center"
                                                           v-model.number="plan.coherencias['E-'+curso.id+'-'+competencia_especifica.id].calificacion">
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </form>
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
                <span class="badge bg-success rounded-pill me-2">13</span>
                Evaluación del currículo
            </h6>
        </div>
        <div class="list-group">
            <a href="#evaluacion" class="list-group-item list-group-item-action">
                <span class="badge bg-primary rounded-pill me-2"></span>
                13.1 Evaluación de la coherencia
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
                    cursos: [],
                    coherencias: [],
                    competencias_genericas: [],
                    areas: [],
                    competencias_especificas_count: 1,
                    competencias_especificas: []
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
                    this.$http.get('/api/plan_estudios/plan/' + '{{ $plan->id }}' + '/coherencia').then(function(response) {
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
                    if (!$('#form_coherencia')[0].checkValidity()) {
                        $('<input type="submit">').hide().appendTo('#form_coherencia').click().remove();
                        return;
                    }
                    this.loading = true;
                    this.$http.post('/api/plan_estudios/plan/' + '{{ $plan->id }}' + '/coherencia', this.plan)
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
