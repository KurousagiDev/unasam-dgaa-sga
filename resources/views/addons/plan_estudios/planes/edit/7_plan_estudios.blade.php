@extends('layouts.addons.plan_estudios.app')
@section('title')
    <h1 class="page-header text-overflow">Plan de estudios</h1>
@endsection
@section('breadcrumb')
    <li>
        <a href="{{ route('plan_estudios.plan.edit', ['plan' => $plan->id]) }}">{{ $plan->escuela->abreviatura }}</a>
    </li>
    <li class="active">Plan de estudios</li>
@endsection

@section('content')
    <div class="row" id="app">
        <div class="col-md-12">
            <div class="panel panel-bordered-default" id="panel" data-target="#panel">
                <div class="anchor" id="distribucion"></div>
                <div class="panel-heading">
                    <h3 class="panel-title">7.1 Distribución de asignaturas según áreas formativas</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12">
                            <table class="table table-bordered table-condensed table-small">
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
                                        <td class="text-center nowrap">@{{ curso.codigo }}</td>
                                        <td class="text-left">@{{ curso.nombre }}</td>
                                        <td class="text-center">@{{ curso.numero_creditos }}</td>
                                        <td class="text-center">@{{ curso.horas_teoria }}</td>
                                        <td class="text-center">@{{ curso.horas_practica }}</td>
                                        <td class="text-center">@{{ curso.horas_laboratorio }}</td>
                                        <td class="text-center">@{{ curso.horas_totales }}</td>
                                        <td class="text-center">@{{ curso.tipo }}</td>
                                        <td class="text-center">@{{ curso.ciclo }}</td>
                                        <td class="pad-no">
                                            <select v-model="curso.curso_area_formativa_id" class="form-control input-sm square"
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
            <a href="#distribucion" class="list-group-item list-item-sm">
                <span class="badge badge-primary badge-icon badge-fw pull-left"></span>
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
                $("#panel").niftyOverlay();
                this.obtenerDatos();
            },
            methods: {
                obtenerDatos: function() {
                    $("#panel").niftyOverlay('show');
                    this.$http.get('/api/plan_estudios/plan/' + '{{ $plan->id }}' + '/plan_estudios').then(function(response) {
                        this.plan = response.data.plan;
                        this.areas = response.data.areas;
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
                guardar: function() {
                    this.loading = true;
                    $("#panel").niftyOverlay('show');
                    this.$http.post('/api/plan_estudios/plan/' + '{{ $plan->id }}' + '/plan_estudios', this.plan).then(function(response) {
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
    </style>
@endsection
