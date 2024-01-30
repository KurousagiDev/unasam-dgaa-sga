@extends('layouts.addons.plan_estudios.app')
@section('title')
    <h1 class="page-header text-overflow">Plan de estudios</h1>
@endsection
@section('breadcrumb')
    <li>
        <a href="{{ route('plan_estudios.plan.edit', ['plan' => $plan->id]) }}">{{ $plan->escuela->abreviatura }}</a>
    </li>
    <li class="active">Perfil de egreso</li>
@endsection

@section('content')
    <div class="row" id="app">
        <div class="col-md-12">
            <div class="panel panel-bordered-default" id="panel" data-target="#panel">
                <div class="anchor" id="areas_desempenio"></div>
                <div class="panel-heading">
                    <h3 class="panel-title">4.2 Competencias específicas</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12">
                            <table class="table table-condensed table-bordered">
                                <thead>
                                    <tr>
                                        <th rowspan="2" class="text-center">
                                            Área de desempeño
                                            <ui-button color="primary" type="primary"
                                                       @click="agregar('areas_desempenio', { competenciasespecificas: [{ unidadescompetenciasespecificas: [{ descripcion: '', eliminar: false, nuevo: true,}], descripcion: '', eliminar: false, nuevo: true,}], descripcion: '', eliminar: false, nuevo: true})">
                                                Agregar
                                                <ui-tooltip>Agregar área de formación</ui-tooltip>
                                            </ui-button>
                                        </th>
                                        <th rowspan="2" width="35%" class="text-center">Competencias específicas</th>
                                        <th colspan="2" width="50%" class="text-center">Unidades de competencia</th>
                                    </tr>
                                    <tr>
                                        <th width="5%" class="text-center">Código</th>
                                        <th class="text-center">Descripción</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-for="(area, index) in plan.areas_desempenio" v-if="area.competenciasespecificas.length > 0">
                                        <template v-for="(competencia, index2) in area.competenciasespecificas"
                                                  v-if="competencia.unidadescompetenciasespecificas.length > 0">
                                            <tr v-for="(unidad, index3) in competencia.unidadescompetenciasespecificas">
                                                <td class="pad-no" :rowspan="obtenerLongitudArea(area)" v-if="index2 === 0 && index3 === 0">
                                                    <textarea class="form-control square" v-model="area.descripcion" rows="5"
                                                              :class="{ 'text-deleted': area.eliminar }"></textarea>
                                                    @include('addons.plan_estudios.planes.edit._boton_marcar_eliminacion', [
                                                        'arreglo' => 'plan.areas_desempenio',
                                                        'indice' => 'index',
                                                        'condicion' => 'area',
                                                    ])
                                                    <ui-button color="primary"
                                                               @click="area.competenciasespecificas.push({ unidadescompetenciasespecificas: [{ descripcion: '', eliminar: false, nuevo: true,}], descripcion: '', eliminar: false, nuevo: true})">Agregar
                                                        competencia</ui-button>
                                                </td>
                                                <td class="pad-no" :rowspan="competencia.unidadescompetenciasespecificas.length" v-if="index3 === 0">
                                                    <textarea class="form-control square" v-model="competencia.descripcion" rows="15"
                                                              :class="{ 'text-deleted': competencia.eliminar || area.eliminar }"></textarea>
                                                    @include('addons.plan_estudios.planes.edit._boton_marcar_eliminacion', [
                                                        'arreglo' => 'area.competenciasespecificas',
                                                        'indice' => 'index2',
                                                        'condicion' => 'competencia',
                                                    ])
                                                    <br>
                                                    <ui-button color="primary"
                                                               @click="competencia.unidadescompetenciasespecificas.push({ descripcion: '', eliminar: false, nuevo: true,})">Agregar
                                                        unidad</ui-button>
                                                </td>
                                                <td class="pad-no">
                                                    <ui-textbox v-model="unidad.codigo" class="p-y-5 mar-no"
                                                                :class="{ 'text-deleted': unidad.eliminar || competencia.eliminar || area.eliminar }"></ui-textbox>
                                                    @include('addons.plan_estudios.planes.edit._boton_marcar_eliminacion', [
                                                        'arreglo' => 'competencia.unidadescompetenciasespecificas',
                                                        'indice' => 'index3',
                                                        'condicion' => 'unidad',
                                                    ])
                                                </td>
                                                <td class="pad-no" :class="{ 'text-deleted': unidad.eliminar || competencia.eliminar || area.eliminar }">
                                                    <textarea class="form-control square" v-model="unidad.descripcion" rows="3"></textarea>
                                                </td>
                                            </tr>
                                        </template>
                                        <tr v-else>
                                            <td class="pad-no">
                                                <textarea class="form-control square" v-model="area.descripcion" rows="5"
                                                          :class="{ 'text-deleted': area.eliminar }"></textarea>
                                                @include('addons.plan_estudios.planes.edit._boton_marcar_eliminacion', [
                                                    'arreglo' => 'plan.areas_desempenio',
                                                    'indice' => 'index',
                                                    'condicion' => 'area',
                                                ])
                                                <ui-button color="primary"
                                                           @click="area.competenciasespecificas.push({ unidadescompetenciasespecificas: [{ descripcion: '', eliminar: false, nuevo: true,}], descripcion: '', eliminar: false, nuevo: true})">Agregar
                                                    competencia</ui-button>
                                            </td>
                                            <td class="pad-no">
                                                <textarea class="form-control square" v-model="competencia.descripcion" rows="15"
                                                          :class="{ 'text-deleted': competencia.eliminar || area.eliminar }"></textarea>
                                                @include('addons.plan_estudios.planes.edit._boton_marcar_eliminacion', [
                                                    'arreglo' => 'area.competenciasespecificas',
                                                    'indice' => 'index2',
                                                    'condicion' => 'competencia',
                                                ])
                                                <br>
                                                <ui-button color="primary"
                                                           @click="competencia.unidadescompetenciasespecificas.push({ descripcion: '', eliminar: false, nuevo: true,})">Agregar
                                                    unidad</ui-button>
                                            </td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                    </template>
                                    <tr v-else>
                                        <td class="pad-no">
                                            <textarea class="form-control square" v-model="area.descripcion" rows="5"
                                                      :class="{ 'text-deleted': area.eliminar }"></textarea>
                                            @include('addons.plan_estudios.planes.edit._boton_marcar_eliminacion', [
                                                'arreglo' => 'plan.areas_desempenio',
                                                'indice' => 'index',
                                                'condicion' => 'area',
                                            ])
                                            <ui-button color="primary"
                                                       @click="area.competenciasespecificas.push({ unidadescompetenciasespecificas: [{ descripcion: '', eliminar: false, nuevo: true,}], descripcion: '', eliminar: false, nuevo: true})">Agregar
                                                competencia</ui-button>
                                        </td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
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
                <div class="badge badge-success badge-icon badge-fw pull-left">4</div>
                Perfil de egreso
            </h6>
        </div>
        <div class="list-group bg-trans">
            <a href="#competencias_academicas" class="list-group-item list-item-sm">
                <span class="badge badge-primary badge-icon badge-fw pull-left"></span>
                4.1 Competencias genéricas
            </a>
            <a href="#requisitos_ingreso" class="list-group-item list-item-sm">
                <span class="badge badge-primary badge-icon badge-fw pull-left"></span>
                4.2 Competencias específicas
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
                    this.$http.get('/api/plan_estudios/plan/' + '{{ $plan->id }}' + '/perfil_egreso').then(function(response) {
                        this.plan = response.data.plan;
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
                agregar: function(arreglo, elementos) {
                    let e = elementos || {};
                    this.plan[arreglo].push(e);
                },
                quitar: function(arreglo, index) {
                    this.plan[arreglo].splice(index, 1);
                },
                marcarEliminacion: function(arreglo, index, state) {
                    arreglo[index].eliminar = state;
                },
                guardar: function() {
                    this.loading = true;
                    $("#panel").niftyOverlay('show');
                    this.$http.post('/api/plan_estudios/plan/' + '{{ $plan->id }}' + '/perfil_egreso', this.plan).then(function(response) {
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
