@extends('plan_estudios::layouts.app')
@section('header')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent p-0">
            <li class="breadcrumb-item"><a href="#" class="text-decoration-none">{{ $plan->escuela->nombre }}</a></li>
            <li class="breadcrumb-item active">
                {{ in_array($plan->grupo_id, [3, 4]) ? 'Ingreso de capacidades' : 'Áreas de formación general y específica' }}</li>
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
                    <div class="anchor" id="competencias_academicas"></div>
                    <div class="card-title">
                        <h3>
                            {{ in_array($plan->grupo_id, [3, 4]) ? 'Ingreso de capacidades por curso' : '5 Mapa de competencias' }}
                        </h3>
                    </div>
                    <div class="card-text">
                        <div class="row">
                            <div class="col-md-12">
                                <table class="table table-sm table-bordered">
                                    <thead>
                                        <tr>
                                            {{-- <th width="25%" class="text-center">Unidad de competencia</th> --}}
                                            <th class="text-center">Asignatura</th>
                                            <th class="text-center">Ciclo</th>
                                            <th class="text-center" width="60%">Capacidades</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-for="(curso, index) in plan.cursos" v-if="curso.capacidades.length > 0">
                                            <tr v-for="(capacidad, index2) in curso.capacidades">
                                                {{-- <td class="text-justify" v-if="index2 == 0" :rowspan="curso.capacidades.length">
                                                    <select class="form-control" v-model="curso.unidad_competencia_id">
                                                        <option :value="comp.unidad.id" v-for="comp in competencias">@{{ comp.abreviacion }} - @{{ comp.unidad.codigo }}
                                                        </option>
                                                    </select>
                                                    <h5>Tipo: </h5> @{{ obtenerUnidad(curso.unidad_competencia_id).tipo }}
                                                    <h6>Competencia: </h6> @{{ obtenerUnidad(curso.unidad_competencia_id).unidad.descripcion }}
                                                </td> --}}
                                                <td v-if="index2 == 0" :rowspan="curso.capacidades.length" class="text-center">
                                                    @{{ curso.nombre }} <br><small
                                                        class="text-muted">@{{ curso.codigo }}</small>
                                                    <br>
                                                    <b>Capacidades:</b> @{{ curso.capacidades.length }}
                                                    <br>
                                                    <ui-button color="primary" class="mt-3" icon="add"
                                                        @click="agregarCapacidad(curso)">Agregar capacidad
                                                    </ui-button>
                                                </td>
                                                <td class="text-center" v-if="index2 == 0" :rowspan="curso.capacidades.length">
                                                    @{{ curso.ciclo.Ciclo }}
                                                </td>
                                                <td class="p-0">
                                                    <div class="input-group">
                                                        <span class="input-group-text rounded-0"
                                                            style="padding: 3px; min-width: 20px">
                                                            <b>@{{ index2 + 1 }}</b> <br>
                                                            <button class="btn btn-outline-danger btn-sm"
                                                                @click="quitar(capacidad, true, curso, index2)"
                                                                v-if="!capacidad.eliminar">
                                                                <ui-tooltip>Eliminar</ui-tooltip>
                                                                <i class="fa fa-remove"></i>
                                                            </button>
                                                            <button
                                                                class="btn btn-outline-warning btn-sm"
                                                                @click="quitar(capacidad, false, curso, index2)" v-else>
                                                                <ui-tooltip>Recuperar</ui-tooltip>
                                                                <i class="fa fa-refresh"></i>
                                                            </button>
                                                        </span>
                                                        <textarea v-model="capacidad.nombre" class="form-control rounded-0" :class="{ 'text-decoration-line-through': capacidad.eliminar }"
                                                            rows="3"></textarea>
                                                    </div>
                                                </td>
                                            </tr>
                                        </template>
                                        <tr v-else>
                                            {{-- <td class="text-justify">
                                                <select class="form-control" v-model="curso.unidad_competencia_id">
                                                    <option :value="comp.unidad.id" v-for="comp in competencias">@{{ comp.abreviacion }} - @{{ comp.unidad.codigo }}
                                                    </option>
                                                </select>
                                                <h5>Tipo: </h5> @{{ obtenerUnidad(curso.unidad_competencia_id).tipo }}
                                                <h6>Competencia: </h6> @{{ obtenerUnidad(curso.unidad_competencia_id).unidad.descripcion }}
                                            </td> --}}
                                            <td  class="text-center">
                                                @{{ curso.nombre }} <br>
                                                <small class="text-muted">@{{ curso.codigo }}</small>
                                                <br>
                                                <b>Capacidades:</b> @{{ curso.capacidades.length }}
                                                <br>
                                                <ui-button color="primary" class="mt-3" icon="add"
                                                    @click="agregarCapacidad(curso)">Agregar capacidad
                                                </ui-button>
                                            </td>
                                            <td class="text-center">
                                                @{{ curso.ciclo.Ciclo }}
                                            </td>
                                            <td class="p-0">

                                            </td>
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
                <span class="badge bg-success rounded-pill me-2">5</span>
                Áres de formación
            </h6>
        </div>
        <div class="list-group">
            <a href="#competencias_academicas" class="list-group-item list-group-item-action">
                <span class="badge bg-primary rounded-pill me-2"></span>
                5 Mapa de competencias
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
                        areas_desempenio: []
                    },
                    cursos: []
                },
                competencias: [],
                loading: false,
                filtro: ''
            },
            mounted: function() {
                this.loading = true;
                this.obtenerDatos();
            },
            methods: {
                obtenerUnidad: function(u) {
                    if (!u) {
                        return {
                            unidad: {}
                        };
                    }
                    let competencia = this.competencias.find(function(c) {
                        return c.unidad.id == u;
                    });

                    if (!competencia) {
                        return {
                            tipo: ' -- ',
                            unidad: {
                                descripcion: ''
                            }
                        }
                    }

                    return competencia;
                },
                obtenerDatos: function() {
                    this.loading = true;
                    this.$http.get('/api/plan_estudios/plan/' + '{{ $plan->id }}' + '/area_general').then(
                        function(response) {
                            this.plan = response.data.plan;
                            this.competencias = response.data.competencias;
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
                agregarCapacidad: function(curso) {
                    curso.capacidades.push({
                        nombre: ''
                    });
                },
                quitar: function(capacidad, estado, curso, index) {
                    if (capacidad.id) {
                        capacidad.eliminar = estado;
                        return;
                    }
                    curso.capacidades.splice(index, 1);
                },
                marcarEliminacion: function(arreglo, index, state) {
                    arreglo[index].eliminar = state;
                },
                guardar: function() {
                    this.loading = true;
                    this.$http.post('/api/plan_estudios/plan/' + '{{ $plan->id }}' + '/area_general', this.plan)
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
        td,
        th {
            vertical-align: middle !important;
        }

        .mar-btm-xs {
            margin-bottom: 3px;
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
