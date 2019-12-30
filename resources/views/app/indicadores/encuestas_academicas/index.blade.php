@extends('layouts.indicadores.app')
@section('title')
    <h1 class="page-header text-overflow">Supervisión académica permanente</h1>
@endsection
@section('breadcrumb')
    <li>Indicadores</li>
    <li class="active">Encuestas</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-4">
            <div class="panel panel-bordered-default" id="app" data-target="#app">
                <div class="panel-heading">
                    <h3 class="panel-title">Filtros</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="semestre" class="control-label">Semestre</label>
                                <select class="form-control" id="semestre" name="semestre" v-model="semestre">
                                    @foreach($semestres as $s)
                                        <option value="{{$s->Semestre}}">{{$s->Semestre}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="radio">
                                <input id="demo-inline-form-radio" class="magic-radio" type="radio"
                                       name="inline-form-radio" v-model="tipo" value="A">
                                <label for="demo-inline-form-radio">Por curso</label>
                                <input id="demo-inline-form-radio-2" class="magic-radio" type="radio"
                                       name="inline-form-radio" v-model="tipo" value="B">
                                <label for="demo-inline-form-radio-2">Por docente</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <button class="btn btn-mint" @click="buscar">Seleccionar</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-8" v-if="resultados.length > 0">
            <div class="panel panel-bordered-default">
                <div class="panel-heading">
                    <h3 class="panel-title">Encuesta académica al desempeño docente</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12">
                            <table class="table table-bordered-2 table-condensed">
                                <thead>
                                <tr>
                                    <th>Calificación</th>
                                    <th>Total</th>
                                    <th>Porcentaje</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="resultado in resultados">
                                    <td>@{{ resultado.calificacion }}</td>
                                    <td>@{{ resultado.items }}</td>
                                    <td>@{{ resultado.porcentaje }}%</td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            Total: <b>@{{ total_items }}</b>
                        </div>
                    </div>
                </div>
                <div class="panel-heading">
                    <h3 class="panel-title">Actividad semestral</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-4">
                            Total ingresados: <b>@{{ actividades }}</b>
                        </div>
                        <div class="col-md-4">
                            Total esperado: <b>@{{ docentes }}</b>
                        </div>
                        <div class="col-md-4">
                            Porcentaje: <b>@{{ (100*actividades/docentes).toFixed(2) }}%</b>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <ui-progress-linear color="primary" type="determinate"
                                                :progress="100*actividades/docentes"></ui-progress-linear>
                        </div>
                    </div>
                </div>
                <div class="panel-heading">
                    <h3 class="panel-title">Legajos docentes</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-4">
                            Total ingresados: <b>@{{ legajos }}</b>
                        </div>
                        <div class="col-md-4">
                            Total esperado: <b>@{{ docentes }}</b>
                        </div>
                        <div class="col-md-4">
                            Porcentaje: <b>@{{ (100*legajos/docentes).toFixed(2) }}%</b>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <ui-progress-linear color="primary" type="determinate"
                                                :progress="100*legajos/docentes"></ui-progress-linear>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script>
        new Vue({
            el: "#main_app",
            data: {
                semestre: '{{config('settings.semestre')}}',
                tipo: 'B',
                resultados: [],
                total_items: 0,
                actividades: 0,
                legajos: 0,
                docentes: 0
            },
            mounted: function () {
                $("#app").niftyOverlay();
                $("#plan_index4").addClass('active-sub active');
            },
            methods: {
                buscar: function () {
                    $("#app").niftyOverlay('show');
                    this.$http.get('/indicadores/encuestas_academicas/' + this.semestre, {
                        params: {
                            tipo: this.tipo
                        }
                    }).then(function (response) {
                        $("#app").niftyOverlay('hide');
                        this.resultados = response.data.resultados;
                        this.total_items = response.data.total_items;
                        this.actividades = response.data.actividades;
                        this.legajos = response.data.legajos;
                        this.docentes = response.data.docentes;
                    }).catch(function (response) {
                        $("#app").niftyOverlay('hide');
                        $.niftyNoty({
                            type: 'error',
                            container: "floating",
                            title: 'Error',
                            message: 'No se pudo cargar',
                            closeBtn: true,
                            timer: 3000
                        });
                    })
                }
            }
        });
    </script>
@endsection