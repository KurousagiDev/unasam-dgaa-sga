@extends('layouts.addons.plan_estudios.app')
@section('title')
    <h1 class="page-header text-overflow">Plan de estudios</h1>
@endsection
@section('breadcrumb')
    <li>
        <a href="{{ route('plan_estudios.plan.edit', ['plan' => $plan->id]) }}">{{ $plan->escuela->abreviatura }}</a>
    </li>
    <li class="active">Perfil docente</li>
@endsection

@section('content')
    <div class="row" id="app">
        <div class="col-md-12">
            <div class="panel panel-bordered-default" id="panel" data-target="#panel">
                <div class="anchor" id="valoracion"></div>
                <div class="panel-heading">
                    <h3 class="panel-title">
                        13.3 Escala de valoración del Plan de Estudios de las carreras profesionales de la UNASAM
                    </h3>
                </div>
                <div class="panel-body">
                    <template v-for="grupo in plan.grupos">
                        <div class="row">
                            <div class="col-md-12">
                                <h5>@{{ grupo.nombre }}</h5>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <table class="table table-bordered">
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
                                            <td class="pad-no">
                                                <textarea name="observaciones" id="observaciones" class="form-control table-control"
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
                <div class="badge badge-success badge-icon badge-fw pull-left">13</div>
                Evaluación del currículo
            </h6>
        </div>
        <div class="list-group bg-trans">
            <a href="#evaluacion" class="list-group-item list-item-sm">
                <span class="badge badge-primary badge-icon badge-fw pull-left"></span>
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
                $("#panel").niftyOverlay();
                this.obtenerDatos();
            },
            methods: {
                obtenerDatos: function() {
                    $("#panel").niftyOverlay('show');
                    this.$http.get('/api/plan_estudios/plan/' + '{{ $plan->id }}' + '/valoracion').then(function(response) {
                        this.plan = response.data.plan;

                        $("#panel").niftyOverlay('hide');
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
                    $("#panel").niftyOverlay('show');
                    this.$http.post('/api/plan_estudios/plan/' + '{{ $plan->id }}' + '/valoracion', this.plan).then(function(response) {
                        this.loading = false;
                        $("#panel").niftyOverlay('hide');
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
    </style>
@endsection
