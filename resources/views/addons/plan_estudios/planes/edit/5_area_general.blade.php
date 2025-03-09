@extends('layouts.addons.plan_estudios.app')
@section('title')
    <h1 class="page-header text-overflow">Plan de estudios</h1>
@endsection
@section('breadcrumb')
    <li>
        <a href="{{ route('plan_estudios.plan.edit', ['plan' => $plan->id]) }}">{{ $plan->escuela->abreviatura }}</a>
    </li>
    <li class="active">
        {{ in_array($plan->grupo_id, [3, 4]) ? 'Ingreso de capacidades' : 'Áreas de formación general y específica' }}</li>
@endsection

@section('content')
    <div class="row" id="app">
        <div class="col-md-12">
            <div class="panel panel-bordered-default" id="panel" data-target="#panel">
                <div class="anchor" id="competencias_academicas"></div>
                <div class="panel-heading">
                    <h3 class="panel-title">
                        {{ in_array($plan->grupo_id, [3, 4]) ? 'Ingreso de capacidades por curso' : '5 Mapa de competencias' }}
                    </h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12">
                            <table class="table table-bordered table-condensed">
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
                                                <ui-button color="primary" class="mar-top" icon="add"
                                                    @click="agregarCapacidad(curso)">Agregar capacidad
                                                </ui-button>
                                            </td>
                                            <td class="text-center" v-if="index2 == 0" :rowspan="curso.capacidades.length">
                                                @{{ curso.ciclo.Ciclo }}
                                            </td>
                                            <td class="pad-no">
                                                <div class="input-group">
                                                    <span class="input-group-addon table-control"
                                                        style="padding: 3px; min-width: 20px">
                                                        <b>@{{ index2 + 1 }}</b> <br>
                                                        <button class=" btn btn-flat-danger btn-hover-danger btn-xs square"
                                                            @click="quitar(capacidad, true, curso, index2)"
                                                            v-if="!capacidad.eliminar">
                                                            <ui-tooltip>Eliminar</ui-tooltip>
                                                            <i class="fa fa-remove"></i>
                                                        </button>
                                                        <button
                                                            class=" btn btn-flat-warning btn-hover-warning btn-xs square"
                                                            @click="quitar(capacidad, false, curso, index2)" v-else>
                                                            <ui-tooltip>Recuperar</ui-tooltip>
                                                            <i class="fa fa-refresh"></i>
                                                        </button>
                                                    </span>
                                                    <textarea v-model="capacidad.nombre" class="form-control table-control" :class="{ 'text-deleted': capacidad.eliminar }"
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
                                            <ui-button color="primary" class="mar-top" icon="add"
                                                @click="agregarCapacidad(curso)">Agregar capacidad
                                            </ui-button>
                                        </td>
                                        <td class="text-center">
                                            @{{ curso.ciclo.Ciclo }}
                                        </td>
                                        <td class="pad-no">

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
@endsection
@section('containerclass', 'aside-in aside-bright')
@section('aside')
    <div class="pad-all text-center">
        <ui-button style="width: 100%; height: 4rem; font-size: 1.2rem;" size="large" :loading="loading"
            color="primary" @click="guardar">Guardar
        </ui-button>
    </div>
    <div class="pad-all text-center">
        <ui-button buttonType="a" style="width: 100%; height: 4rem; font-size: 1.2rem" size="small"
            href="{{ route('plan_estudios.plan.edit', [$plan]) }}" type="secondary" color="red" raised>Atrás
        </ui-button>
    </div>
    <hr>
    <h5 class="pad-all text-main text-uppercase text-bold">Navegación</h5>
    <div class="list-group bg-trans">
        <div class="list-group-item list-item-sm">
            <h6 class="text-uppercase">
                <div class="badge badge-success badge-icon badge-fw pull-left">5</div>
                Áres de formación
            </h6>
        </div>
        <div class="list-group bg-trans">
            <a href="#competencias_academicas" class="list-group-item list-item-sm">
                <span class="badge badge-primary badge-icon badge-fw pull-left"></span>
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
                $("#panel").niftyOverlay();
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
                    $("#panel").niftyOverlay('show');
                    this.$http.get('/api/plan_estudios/plan/' + '{{ $plan->id }}' + '/area_general').then(
                        function(response) {
                            this.plan = response.data.plan;
                            this.competencias = response.data.competencias;
                            $("#panel").niftyOverlay('hide');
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
                    $("#panel").niftyOverlay('show');
                    this.$http.post('/api/plan_estudios/plan/' + '{{ $plan->id }}' + '/area_general', this
                        .plan).then(function(response) {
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

        td,
        th {
            vertical-align: middle !important;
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
