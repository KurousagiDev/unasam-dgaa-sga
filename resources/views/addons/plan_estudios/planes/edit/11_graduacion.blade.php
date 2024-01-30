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
                <div class="anchor" id="graduacion"></div>
                <div class="panel-heading">
                    <h3 class="panel-title">
                        <b>11 Graduación y titulación</b>
                    </h3>
                </div>
                <div class="anchor" id="evaluacion_fin"></div>
                <div class="panel-heading">
                    <h3 class="panel-title">
                        11.1 Evaluación de fin de carrera
                    </h3>
                </div>
                <div class="panel-body">
                    <ui-textbox floating-label label="Evaluación de fin de carrera" multi-line
                                rows="8" required v-model="plan.eval_fin_carrera"></ui-textbox>
                </div>

                <div class="anchor" id="requisitos_egreso"></div>
                <div class="panel-heading">
                    <h3 class="panel-title">
                        11.2 Requisitos de egreso
                    </h3>
                </div>
                <div class="panel-body">
                    <ui-textbox floating-label label="Requisitos de egreso" multi-line
                                rows="8" required v-model="plan.requisitos_egreso"></ui-textbox>
                </div>

                <div class="anchor" id="requisitos_grado"></div>
                <div class="panel-heading">
                    <h3 class="panel-title">
                        11.3 Requisitos para obtener el grado de bachiller
                    </h3>
                </div>
                <div class="panel-body">
                    <ui-textbox floating-label label="Requisitos de bachiller" multi-line
                                rows="8" required v-model="plan.requisitos_bachiller"></ui-textbox>
                </div>

                <div class="anchor" id="requisitos_titulacion"></div>
                <div class="panel-heading">
                    <h3 class="panel-title">
                        11.4 Requisitos para la titulación
                    </h3>
                </div>
                <div class="panel-body">
                    <ui-textbox floating-label label="Requisitos para la titulación" multi-line
                                rows="8" required v-model="plan.requisitos_titulo"></ui-textbox>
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
                <div class="badge badge-success badge-icon badge-fw pull-left">11</div>
                Graduación y titulación
            </h6>
        </div>
        <div class="list-group bg-trans">
            <a href="#evaluacion_fin" class="list-group-item list-item-sm">
                <span class="badge badge-primary badge-icon badge-fw pull-left"></span>
                11.1 Evaluación de fin de carrera
            </a>
            <a href="#requisitos_egreso" class="list-group-item list-item-sm">
                <span class="badge badge-primary badge-icon badge-fw pull-left"></span>
                11.2 Requisitos de egreso
            </a>
            <a href="#requisitos_grado" class="list-group-item list-item-sm">
                <span class="badge badge-primary badge-icon badge-fw pull-left"></span>
                11.3 Requisitos para obtener el grado de bachiller
            </a>
            <a href="#requisitos_titulacion" class="list-group-item list-item-sm">
                <span class="badge badge-primary badge-icon badge-fw pull-left"></span>
                11.4 Requisitos para la titulación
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
                    certificaciones: []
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
                    this.$http.get('/api/plan_estudios/plan/' + '{{ $plan->id }}' + '/graduacion').then(function(response) {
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
                    this.$http.post('/api/plan_estudios/plan/' + '{{ $plan->id }}' + '/graduacion', this.plan).then(function(response) {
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
