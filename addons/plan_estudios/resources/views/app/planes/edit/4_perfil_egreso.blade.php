@extends('plan_estudios::layouts.app')
@section('header')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent p-0">
            <li class="breadcrumb-item"><a href="#" class="text-decoration-none">{{ $plan->escuela->nombre }}</a></li>
            <li class="breadcrumb-item active">Perfil de egreso</li>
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
                    <div class="anchor" id="areas_desempenio"></div>
                    <div class="card-title">
                        <h3>4.2 Competencias específicas</h3>
                    </div>
                    <div class="card-text">
                        <div class="row">
                            <div class="col-md-12">
                                <table class="table table-sm table-bordered">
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
                                                    <td class="p-0" :rowspan="obtenerLongitudArea(area)" v-if="index2 === 0 && index3 === 0">
                                                        <textarea class="form-control rounded-0" v-model="area.descripcion" rows="5"
                                                                :class="{ 'text-decoration-line-through': area.eliminar }"></textarea>
                                                        @include('plan_estudios::app.planes.edit._boton_marcar_eliminacion', [
                                                            'arreglo' => 'plan.areas_desempenio',
                                                            'indice' => 'index',
                                                            'condicion' => 'area',
                                                        ])
                                                        <ui-button color="primary"
                                                                @click="area.competenciasespecificas.push({ unidadescompetenciasespecificas: [{ descripcion: '', eliminar: false, nuevo: true,}], descripcion: '', eliminar: false, nuevo: true})">Agregar
                                                            competencia</ui-button>
                                                    </td>
                                                    <td class="p-0" :rowspan="competencia.unidadescompetenciasespecificas.length" v-if="index3 === 0">
                                                        <textarea class="form-control rounded-0" v-model="competencia.descripcion" rows="15"
                                                                :class="{ 'text-decoration-line-through': competencia.eliminar || area.eliminar }"></textarea>
                                                        @include('plan_estudios::app.planes.edit._boton_marcar_eliminacion', [
                                                            'arreglo' => 'area.competenciasespecificas',
                                                            'indice' => 'index2',
                                                            'condicion' => 'competencia',
                                                        ])
                                                        <br>
                                                        <ui-button color="primary"
                                                                @click="competencia.unidadescompetenciasespecificas.push({ descripcion: '', eliminar: false, nuevo: true,})">Agregar
                                                            unidad</ui-button>
                                                    </td>
                                                    <td class="p-0">
                                                        <ui-textbox v-model="unidad.codigo" class="py-1 m-0"
                                                                    :class="{ 'text-decoration-line-through': unidad.eliminar || competencia.eliminar || area.eliminar }"></ui-textbox>
                                                        @include('plan_estudios::app.planes.edit._boton_marcar_eliminacion', [
                                                            'arreglo' => 'competencia.unidadescompetenciasespecificas',
                                                            'indice' => 'index3',
                                                            'condicion' => 'unidad',
                                                        ])
                                                    </td>
                                                    <td class="p-0" :class="{ 'text-decoration-line-through': unidad.eliminar || competencia.eliminar || area.eliminar }">
                                                        <textarea class="form-control rounded-0" v-model="unidad.descripcion" rows="3"></textarea>
                                                    </td>
                                                </tr>
                                            </template>
                                            <tr v-else>
                                                <td class="p-0">
                                                    <textarea class="form-control rounded-0" v-model="area.descripcion" rows="5"
                                                            :class="{ 'text-decoration-line-through': area.eliminar }"></textarea>
                                                    @include('plan_estudios::app.planes.edit._boton_marcar_eliminacion', [
                                                        'arreglo' => 'plan.areas_desempenio',
                                                        'indice' => 'index',
                                                        'condicion' => 'area',
                                                    ])
                                                    <ui-button color="primary"
                                                            @click="area.competenciasespecificas.push({ unidadescompetenciasespecificas: [{ descripcion: '', eliminar: false, nuevo: true,}], descripcion: '', eliminar: false, nuevo: true})">Agregar
                                                        competencia</ui-button>
                                                </td>
                                                <td class="p-0">
                                                    <textarea class="form-control rounded-0" v-model="competencia.descripcion" rows="15"
                                                            :class="{ 'text-decoration-line-through': competencia.eliminar || area.eliminar }"></textarea>
                                                    @include('plan_estudios::app.planes.edit._boton_marcar_eliminacion', [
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
                                            <td class="p-0">
                                                <textarea class="form-control rounded-0" v-model="area.descripcion" rows="5"
                                                        :class="{ 'text-decoration-line-through': area.eliminar }"></textarea>
                                                @include('plan_estudios::app.planes.edit._boton_marcar_eliminacion', [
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
            <a href="#competencias_academicas" class="list-group-item list-group-item-action">
                <span class="badge bg-primary rounded-pill me-2"></span>
                4.1 Competencias genéricas
            </a>
            <a href="#requisitos_ingreso" class="list-group-item list-group-item-action">
                <span class="badge bg-primary rounded-pill me-2"></span>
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
                this.loading = true;
                this.obtenerDatos();
            },
            methods: {
                obtenerDatos: function() {
                    this.loading = true;
                    this.$http.get('/api/plan_estudios/plan/' + '{{ $plan->id }}' + '/perfil_egreso').then(function(response) {
                        this.plan = response.data.plan;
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
                    this.$http.post('/api/plan_estudios/plan/' + '{{ $plan->id }}' + '/perfil_egreso', this.plan)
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
