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
                <div class="anchor" id="evaluacion"></div>
                <div class="panel-heading">
                    <h3 class="panel-title">
                        13.1 Evaluación de la coherencia de las competencias genéricas y especificas con el plan de estudios
                    </h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12 table-responsive">
                            <form id="form_coherencia">
                                <table class="table table-bordered table-small table-condensed">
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
                                            <td class="text-center pad-no" v-for="(competencia_generica, index) in plan.competencias_genericas">
                                                <input min="0" max="3" type="number" class="form-control table-control text-center"
                                                       v-model.number="plan.coherencias['G-'+curso.id+'-'+competencia_generica.id].calificacion">
                                            </td>
                                            <td class="text-center pad-no" v-for="(competencia_especifica, index) in plan.competencias_especificas">
                                                <input min="0" max="3" type="number" class="form-control table-control text-center"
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
                $("#panel").niftyOverlay();
                this.obtenerDatos();
            },
            methods: {
                obtenerDatos: function() {
                    $("#panel").niftyOverlay('show');
                    this.$http.get('/api/plan_estudios/plan/' + '{{ $plan->id }}' + '/coherencia').then(function(response) {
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
                    if (!$('#form_coherencia')[0].checkValidity()) {
                        $('<input type="submit">').hide().appendTo('#form_coherencia').click().remove();
                        return;
                    }
                    this.loading = true;
                    $("#panel").niftyOverlay('show');
                    this.$http.post('/api/plan_estudios/plan/' + '{{ $plan->id }}' + '/coherencia', this.plan).then(function(response) {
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
