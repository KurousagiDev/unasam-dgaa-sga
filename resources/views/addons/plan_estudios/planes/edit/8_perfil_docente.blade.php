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
                <div class="anchor" id="perfil_docente"></div>
                <div class="panel-heading">
                    <h3 class="panel-title">
                        8 Perfil docente
                        <ui-button color="primary" type="secondary" icon="add"
                                   @click="agregar(plan.perfil_docente, {descripcion:''})">
                            Agregar
                        </ui-button>
                    </h3>
                </div>
                <div class="panel-body">
                    <div class="row" v-for="(perfil, index) in plan.perfil_docente">
                        <div class="col-md-12">
                            <div class="input-group mar-btm-xs">
                                <input type="text" class="form-control" required
                                       v-model="perfil.descripcion"
                                       placeholder="Perfil docente">
                                <div class="input-group-btn">
                                    <ui-button color="red" type="secondary" icon="remove"
                                               @click="quitar(plan.perfil_docente, index)">
                                        Eliminar
                                    </ui-button>
                                </div>
                            </div>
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
                <div class="badge badge-success badge-icon badge-fw pull-left">8</div>
                Perfil docente
            </h6>
        </div>
        <div class="list-group bg-trans">
            <a href="#perfil_docente" class="list-group-item list-item-sm">
                <span class="badge badge-primary badge-icon badge-fw pull-left"></span>
                8 Perfil docente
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
                    perfil_docente: []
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
                    this.$http.get('/api/plan_estudios/plan/' + '{{ $plan->id }}' + '/perfil_docente').then(function(response) {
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
                    this.$http.post('/api/plan_estudios/plan/' + '{{ $plan->id }}' + '/perfil_docente', this.plan).then(function(response) {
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
