@extends('layout.principal')

@section('pagetitle', 'Validación de horarios - ' . $escuela->abreviatura)
@section('title')
    <h2 class="page-header text-overflow"> Validación de horarios - {{$escuela->nombre}}
        <small> Semestre {{$horario->semestre}}</small>
    </h2>
@endsection
@section('content')
    <div id="app" class="row">

        <div class="col-md-12">
            <div class="panel panel-bordered-primary">

                <div id="panel_wz_inconsistencias">

                    @include('app.escuela.horario.validacion.edit.cabecera')

                    <div class="panel-body">
                        <div class="tab-content">

                            {{-- Cruces de Horarios --}}
                            <div id="inconsistencias-tab1" data-target="#inconsistencias-tab1"
                                 class="tab-pane active in">
                                <div style="min-height: 200px" class="row">
                                    <input type="hidden" id="route_api_validacion_horarios_edit"
                                           value="{{route('api.escuela.validacion_horario.edit',[$escuela, $horario])}}">
                                    <input type="hidden" id="route_api_validacion_horarios_show"
                                           value="{{route('api.escuela.validacion_horario.show',[$escuela, $horario])}}">
                                    <input type="hidden" id="route_horario"
                                           value="{{route('escuela.horario.show', [$escuela, $horario->semestre, 'ciclo' => 'All'])}}">
                                    @include('app.escuela.horario.validacion.edit.cruces')
                                </div>
                            </div>

                            {{-- Inconsistencias --}}
                            <div id="inconsistencias-tab2" class="tab-pane fade">
                                <div style="min-height: 200px" class="row">
                                    <input type="hidden" id="route_api_inconsistencias_horarios_edit"
                                           value="{{route('api.escuela.inconsistencias.show',[$escuela, $horario->semestre])}}">

                                    <div class="row">
                                        <div class="col-md-12">
                                            @include('app.escuela.horario.validacion.edit.horarios_partes_impares')
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="col-md-6">
                                        @include('app.escuela.horario.validacion.edit.maximo_numero')
                                    </div>
                                    <div class="col-md-6">
                                        @include('app.escuela.horario.validacion.edit.minimo_numero')
                                    </div>
                                </div>
                            </div>
                            {{--Distribución--}}
                            <div id="inconsistencias-tab3" class="tab-pane fade">
                                <div style="min-height: 200px" class="row">
                                    <input type="hidden" id="route_api_distribucion_horarios_edit"
                                           value="{{route('api.escuela.distribucion.show',[$escuela, $horario->semestre])}}">

                                    <div class="row">
                                        <div class="col-md-4">
                                            <h4>Ocupación diaria de horarios</h4>
                                        </div>
                                        <div class="col-md-8">
                                            <h4>Distribución diaria</h4>
                                        </div>
                                    </div>
                                    <div class="row">

                                        <div class="col-md-4">
                                            <p>Debe intentar tener un porcentaje de uso diario con poca variación.</p>

                                            <p><b>Lunes: </b> 88%</p>

                                            <div class="row">
                                                <div class="col-xs-12">
                                                    <table class="table">
                                                        <tr>
                                                            <td class="danger"></td>
                                                            <td class="danger"></td>
                                                            <td class="danger"></td>
                                                            <td class="danger"></td>
                                                            <td class="danger"></td>
                                                            <td class="danger"></td>
                                                            <td class="danger"></td>
                                                            <td class="danger"></td>
                                                            <td class="danger"></td>
                                                            <td></td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>

                                            <p><b>Martes: </b> 84%</p>

                                            <div class="row">
                                                <div class="col-xs-12">
                                                    <table class="table">
                                                        <tr>
                                                            <td class="danger"></td>
                                                            <td class="danger"></td>
                                                            <td class="danger"></td>
                                                            <td class="danger"></td>
                                                            <td class="danger"></td>
                                                            <td class="danger"></td>
                                                            <td class="danger"></td>
                                                            <td class="danger"></td>
                                                            <td></td>
                                                            <td></td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>

                                            <p><b>Miercoles: </b> 91%</p>

                                            <div class="row">
                                                <div class="col-xs-12">
                                                    <table class="table">
                                                        <tr>
                                                            <td class="danger"></td>
                                                            <td class="danger"></td>
                                                            <td class="danger"></td>
                                                            <td class="danger"></td>
                                                            <td class="danger"></td>
                                                            <td class="danger"></td>
                                                            <td class="danger"></td>
                                                            <td class="danger"></td>
                                                            <td class="danger"></td>
                                                            <td></td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>

                                            <p><b>Jueves: </b> 81%</p>

                                            <div class="row">
                                                <div class="col-xs-12">
                                                    <table class="table">
                                                        <tr>
                                                            <td class="success"></td>
                                                            <td class="success"></td>
                                                            <td class="success"></td>
                                                            <td class="success"></td>
                                                            <td class="success"></td>
                                                            <td class="success"></td>
                                                            <td class="success"></td>
                                                            <td class="success"></td>
                                                            <td></td>
                                                            <td></td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                            <p><b>Viernes: </b> 69%</p>

                                            <div class="row">
                                                <div class="col-xs-12">
                                                    <table class="table">
                                                        <tr>
                                                            <td class="success"></td>
                                                            <td class="success"></td>
                                                            <td class="success"></td>
                                                            <td class="success"></td>
                                                            <td class="success"></td>
                                                            <td class="success"></td>
                                                            <td class="success"></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                            <p><b>Sábado: </b> 0%</p>

                                            <hr>
                                            <p><b>Objetivo: </b> 80%</p>

                                            <div class="row">
                                                <div class="col-xs-12">
                                                    <table class="table">
                                                        <tr>
                                                            <td class="bg-primary"></td>
                                                            <td class="bg-primary"></td>
                                                            <td class="bg-primary"></td>
                                                            <td class="bg-primary"></td>
                                                            <td class="bg-primary"></td>
                                                            <td class="bg-primary"></td>
                                                            <td class="bg-primary"></td>
                                                            <td class="bg-primary"></td>
                                                            <td></td>
                                                            <td></td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="col-md-8 table-responsive">
                                            <table class="table table-bordered table-condensed" style="font-size: 12px">
                                                <thead>
                                                <tr>
                                                    <th>H. Inicio</th>
                                                    <th>H. Fin</th>
                                                    <th>Lunes</th>
                                                    <th>Martes</th>
                                                    <th>Miércoles</th>
                                                    <th>Jueves</th>
                                                    <th>Viernes</th>
                                                    <th>Sábado</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <tr v-for="distribucion in distribuciones">
                                                    <td class="text-center" width="11%">@{{ distribucion.inicio }}</td>
                                                    <td class="text-center" width="11%">@{{ distribucion.fin }}</td>
                                                    <td width="10%" class="text-center"
                                                        v-on:mouseenter="distribucion.visible_lunes = true"
                                                        v-on:mouseleave="distribucion.visible_lunes = false"
                                                        v-bind:style="'background-color: rgb(239,83,80, '+distribucion.lunes_porcentaje/100+' )'">
                                                        <div class="label label-default" data-toggle="modal"
                                                             data-target="#modal_mostrar"
                                                             v-show="distribucion.visible_lunes">
                                                            <b>@{{ distribucion.lunes_porcentaje }}%</b></div>
                                                    </td>
                                                    <td width="10%" class="text-center"
                                                        v-on:mouseenter="distribucion.visible_martes = true"
                                                        v-on:mouseleave="distribucion.visible_martes = false"
                                                        v-bind:style="'background-color: rgb(239,83,80, '+ distribucion.martes_porcentaje/100+')'">
                                                        <div class="label label-default" data-toggle="modal"
                                                             data-target="#modal_mostrar"
                                                             v-show="distribucion.visible_martes">
                                                            <b>@{{ distribucion.martes_porcentaje }}%</b></div>
                                                    </td>
                                                    <td width="10%" class="text-center"
                                                        v-on:mouseenter="distribucion.visible_miercoles = true"
                                                        v-on:mouseleave="distribucion.visible_miercoles = false"
                                                        v-bind:style="'background-color: rgb(239,83,80, '+ distribucion.miercoles_porcentaje/100+')'">
                                                        <div class="label label-default" data-toggle="modal"
                                                             data-target="#modal_mostrar"
                                                             v-show="distribucion.visible_miercoles">
                                                            <b>@{{ distribucion.miercoles_porcentaje }}%</b></div>
                                                    </td>
                                                    <td width="10%" class="text-center"
                                                        v-on:mouseenter="distribucion.visible_jueves = true"
                                                        v-on:mouseleave="distribucion.visible_jueves = false"
                                                        v-bind:style="'background-color: rgb(239,83,80, '+ distribucion.jueves_porcentaje/100+')'">
                                                        <div class="label label-default" data-toggle="modal"
                                                             data-target="#modal_mostrar"
                                                             v-show="distribucion.visible_jueves">
                                                            <b>@{{ distribucion.jueves_porcentaje }}%</b></div>
                                                    </td>
                                                    <td width="10%" class="text-center"
                                                        v-on:mouseenter="distribucion.visible_viernes = true"
                                                        v-on:mouseleave="distribucion.visible_viernes = false"
                                                        v-bind:style="'background-color: rgb(239,83,80, '+ distribucion.viernes_porcentaje/100+')'">
                                                        <div class="label label-default" data-toggle="modal"
                                                             data-target="#modal_mostrar"
                                                             v-show="distribucion.visible_viernes">
                                                            <b>@{{ distribucion.viernes_porcentaje }}%</b></div>
                                                    </td>
                                                    <td width="10%" class="text-center"
                                                        v-on:mouseenter="distribucion.visible_sabado = true"
                                                        v-on:mouseleave="distribucion.visible_sabado = false"
                                                        v-bind:style="'background-color: rgb(239,83,80, '+ distribucion.sabado_porcentaje/100+')'">
                                                        <div class="label label-default" data-toggle="modal"
                                                             data-target="#modal_mostrar"
                                                             v-show="distribucion.visible_sabado">
                                                            <b>@{{ distribucion.sabado_porcentaje }}%</b></div>
                                                    </td>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!--Fourth tab-->
                            <div id="inconsistencias-tab4" class="tab-pane mar-btm">
                                <h3>Finalizar validación</h3>

                                <div class="row">
                                    <div class="col-md-6">
                                        <p>A continuación se le muestra un resumen del horario a validar:</p>

                                        <h4>Cruces de horarios</h4>

                                        <p><b>Número de cursos que tienen cruces de
                                                horarios: </b>@{{ cruces_por_curso.length }}</p>
                                        <span class="label label-success">Correcto</span>
                                        <hr>

                                        <h4>Inconsistencias</h4>

                                        <p><b>Horarios programados en un turno que no les
                                                corresponde: </b>@{{ calculaObjectoLength(inconsistencias.horarios_ciclos_pares) + calculaObjectoLength(inconsistencias.horarios_ciclos_impares)}}
                                        </p>
                                        <span class="label label-success">Todo justificado <i
                                                    class="fa fa-check"></i></span>

                                        <p><b>Cursos que sobrepasan el límite de alumnos por
                                                grupo: </b>@{{ inconsistencias.cursos_sobrepasan_cupos.length}}</p>
                                        <span class="label label-success">Todo justificado <i
                                                    class="fa fa-check"></i></span>

                                        <p><b>Cursos que no llegan al mínimo número de
                                                alumnos: </b>@{{ inconsistencias.cursos_sin_numero_minimo.length}}</p>
                                        <span class="label label-success">Todo justificado <i
                                                    class="fa fa-check"></i></span>
                                        <hr>
                                        <h4>Distribución de horas</h4>

                                        <div class="row">
                                            <div class="col-md-4">
                                                <p><b>Lunes: </b> 88%</p>
                                            </div>
                                            <div class="col-md-4">
                                                <p><b>Martes: </b> 84%</p>
                                            </div>
                                            <div class="col-md-4">
                                                <p><b>Miercoles: </b> 91%</p>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <p><b>Jueves: </b> 81%</p>
                                            </div>
                                            <div class="col-md-4">
                                                <p><b>Viernes: </b> 69%</p>
                                            </div>
                                            <div class="col-md-4">
                                                <p><b>Sábado: </b> 0%</p>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <p><b>Objetivo: </b> 80%</p>
<span class="label label-success">Variación del  2,6%<i
            class="fa fa-check"></i></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 text-center" style="vertical-align: middle">
                                        <h4>Todo está listo para terminar la validación</h4>

                                        <p>Presione el siguiente botón para terminar la validación y publicar los
                                            horarios finales.
                                            Recuerde que no podrá hacer más cambios a los horarios después de completar
                                            este proceso.</p>

                                        <hr>
                                        <button class="btn btn-bordered-mint btn-hover-mint  btn-rounded"
                                                v-on:clicK="publicarHorarios">
                                            <i class="ti-check"></i>
                                            Terminar validación y publicar horarios
                                        </button>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    <!--Footer button-->
                    <div class="panel-footer">
                        <div class="">
                            <button type="button" class="previous btn btn-primary disabled">
                                <i class="ti-arrow-left"></i> Anterior
                            </button>
                            <button type="button" class="next btn btn-primary pull-right">
                                Siguiente paso <i class="ti-arrow-right"></i>
                            </button>
                            <button type="button" class="finish btn btn-warning pull-right" disabled=""
                                    style="display: none;">
                                Finalizar validación
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @include('app.escuela.horario.validacion.edit.modal')
        @include('app.escuela.horario.validacion.edit.modal_mostrar_cruces_alumnos')

    </div>
@endsection
@section('css')
    <style>
        td {
            border-color: #7f7f7f !important;
            vertical-align: middle !important;
        }
    </style>
    <link rel="stylesheet" href="{{asset('css/plugins/wizard_components.css')}}">
@endsection
@section('js')
    <script src="{{asset('js/plugins/lodash.js')}}"></script>
    <script src="{{asset('js/plugins/wizard_components.js')}}"></script>
    <script>
        new Vue({
            el: '#app',
            data: {
                cruces_por_curso: [],
                curso: {
                    datos: {},
                    cruces: []
                },
                inconsistencias: {
                    horarios_ciclos_pares: [],
                    horarios_ciclos_impares: [],
                    cursos_sobrepasan_cupos: [],
                    cursos_sin_numero_minimo: []
                },
                distribuciones: [],
                ordenar_cruces_por: 'cruces'
            },
            ready: function () {
                $("#inconsistencias-tab1").niftyOverlay();
                this.obtenerCrucesHorarios();
                this.obtenerInconsistencias();
                this.obtenerDistribucion();
            },
            methods: {
                obtenerCrucesHorarios: function () {
                    $("#inconsistencias-tab1").niftyOverlay('show');
                    var ruta_cruces_curso = $("#route_api_validacion_horarios_edit").val();
                    this.$http.get(ruta_cruces_curso).then(function (response) {
                        this.cruces_por_curso = response.data.cruces;
                        $("#inconsistencias-tab1").niftyOverlay('hide');
                        Vue.nextTick(function () {
                            $('[data-toggle="tooltip"]').tooltip();
                        });
                    });
                },
                obtenerInconsistencias: function () {
                    var ruta_inconsistencias = $("#route_api_inconsistencias_horarios_edit").val();
                    this.$http.get(ruta_inconsistencias).then(function (response) {
                        this.inconsistencias.horarios_ciclos_pares = response.data.horarios_ciclos_pares;
                        this.inconsistencias.horarios_ciclos_impares = response.data.horarios_ciclos_impares;
                        this.inconsistencias.cursos_sin_numero_minimo = response.data.cursos_sin_numero_minimo;
                        this.inconsistencias.cursos_sobrepasan_cupos = response.data.cursos_sobrepasan_cupos;
                        Vue.nextTick(function () {
                            $('[data-toggle="tooltip"]').tooltip();
                        });
                    });
                },
                obtenerDistribucion: function () {
                    var ruta_distribucion = $("#route_api_distribucion_horarios_edit").val();
                    this.$http.get(ruta_distribucion).then(function (response) {
                        this.distribuciones = response.data.distribuciones;
                        Vue.nextTick(function () {
                            $('[data-toggle="tooltip"]').tooltip();
                        });
                    });
                },
                calculaObjectoLength: function ($obj) {
                    return Object.keys($obj).length;
                },
                muestraAlumnos: function (cruce) {
                    $("#inconsistencias-tab1").niftyOverlay('show');
                    var ruta_cruces_curso = $("#route_api_validacion_horarios_show").val();
                    this.$http.get(ruta_cruces_curso, {
                        curso: cruce.curso_id,
                        seccion: cruce.seccion,
                        curricula: cruce.curricula
                    }).then(function (response) {
                        this.curso.datos = cruce;
                        this.curso.cruces = response.data.cruces;
                        $("#inconsistencias-tab1").niftyOverlay('hide');
                        $("#modal_mostrar_cruces").modal('show');
                    });
                },
                publicarHorarios: function () {
                    var self = this;
                    swal({
                        title: "Validar y pubicar horario",
                        text: "¿Está seguro de que desea validar este horario? Usted no podrá modificar el horario después de este proceso.",
                        type: "warning",
                        showCancelButton: true,
                        closeOnConfirm: false,
                        cancelButtonText: 'Cancelar',
                        confirmButtonText: 'Sí, validar',
                        showLoaderOnConfirm: true
                    }, function () {
                        var ruta_cruces_curso = $("#route_api_validacion_horarios_show").val();
                        var ruta_horario = $("#route_horario").val();
                        self.$http.patch(ruta_cruces_curso).then(function (response) {
                            window.location = ruta_horario;
                        });
                    });

                    var ruta_cruces_curso = $("#route_api_validacion_horarios_edit").val();
                    this.$http.get(ruta_cruces_curso).then(function (response) {
                        this.cruces_por_curso = response.data.cruces;
                        $("#inconsistencias-tab1").niftyOverlay('hide');
                        Vue.nextTick(function () {
                            $('[data-toggle="tooltip"]').tooltip();
                        });
                    });
                }
            },
            computed: {
                cruces_por_curso_ordenado: function () {
                    var self = this;
                    return _.sortBy(self.cruces_por_curso, function (cruce) {
                        return cruce[self.ordenar_cruces_por];
                    });
                }
            }
        })
        ;
    </script>
    <script>
        $('#panel_wz_inconsistencias').bootstrapWizard({
            tabClass: 'wz-steps',
            nextSelector: '.next',
            previousSelector: '.previous',
            onTabClick: function (tab, navigation, index) {
                return false;
            },
            onInit: function () {
                $('#panel_wz_inconsistencias').find('.finish').hide().prop('disabled', true);
            },
            onTabShow: function (tab, navigation, index) {
                var $total = navigation.find('li').length;
                var $current = index + 1;
                var $percent = ($current / $total) * 100;
                var wdt = 100 / $total;
                var lft = wdt * index;

                $('#panel_wz_inconsistencias').find('.progress-bar').css({
                    width: wdt + '%',
                    left: lft + "%",
                    'position': 'relative',
                    'transition': 'all .5s'
                });


                // If it's the last tab then hide the last button and show the finish instead
                if ($current >= $total) {
                    $('#panel_wz_inconsistencias').find('.next').hide();
                    $('#panel_wz_inconsistencias').find('.finish').show();
                    $('#panel_wz_inconsistencias').find('.finish').prop('disabled', false);
                } else {
                    $('#panel_wz_inconsistencias').find('.next').show();
                    $('#panel_wz_inconsistencias').find('.finish').hide().prop('disabled', true);
                }
            }
        });
    </script>
@endsection