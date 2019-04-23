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
                                <hr>
                                <div class="row">
                                    <button type="button" class="next btn btn-primary btn-lg pull-right">
                                        Siguiente paso <i class="ti-arrow-right"></i>
                                    </button>
                                </div>
                            </div>

                            {{-- Inconsistencias --}}
                            <div id="inconsistencias-tab2" class="tab-pane fade">
                                <div style="min-height: 200px" class="row">
                                    <input type="hidden" id="route_api_inconsistencias_horarios_edit"
                                           value="{{route('api.escuela.inconsistencias.show',[$escuela, $horario->semestre])}}">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <h3>Inconsistencias de horarios</h3>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="row">
                                        <div class="col-md-12">
                                            @include('app.escuela.horario.validacion.edit.horarios_partes_impares')
                                        </div>
                                    </div>
                                <div class="row">
                                        <div class="col-md-6">

                                            @include('app.escuela.horario.validacion.edit.minimo_numero')

                                        </div>
                                        {{--<div class="col-md-6">
                                            @include('app.escuela.horario.validacion.edit.maximo_numero')                                        </div>--}}
                                    </div>
                                    <hr>

                                    <div class="row">
                                        <div class="col-md-9">
                                            {{--}} <h5>Horarios programados en un turno que no les
                                                  corresponde: @{{ inconsistencias_criterio('horarios_ciclos_pares') + inconsistencias_criterio('horarios_ciclos_impares')}}
                                                  justificados
                                                  de @{{ calculaObjectoLength(inconsistencias.horarios_ciclos_pares) + calculaObjectoLength(inconsistencias.horarios_ciclos_impares)}}
                                                  <span class="label label-success"
                                                        v-if="par_impar_justificado"><i
                                                              class="fa fa-check"></i> Todo justificado</span>
                                              </h5>
                                              <h5>Cursos que sobrepasan el límite de alumnos por
                                                  sección: @{{ inconsistencias_criterio('cursos_sobrepasan_cupos') }}
                                                  justificados de @{{ inconsistencias.cursos_sobrepasan_cupos.length}}
                                                  <span class="label label-success"
                                                        v-if="maximo_justificado"><i
                                                              class="fa fa-check"></i> Todo justificado</span>
                                              </h5>
                                              <h5>Cursos que no llegan al mínimo número de
                                                  alumnos: @{{ inconsistencias_criterio('cursos_sin_numero_minimo') }}
                                                  justificados de @{{ inconsistencias.cursos_sin_numero_minimo.length}}
                                                  <span class="label label-success"
                                                        v-if="minimo_justificado"><i
                                                              class="fa fa-check"></i> Todo justificado</span>
                                              </h5>
  --}}
                                        </div>
                                        <div class="col-md-3">

                                            <div class="row">
                                                <button type="button" class="next btn btn-primary btn-lg"
                                                        {{--:disabled="!maximo_justificado || !minimo_justificado || !par_impar_justificado"--}}>
                                                    Siguiente paso <i class="ti-arrow-right"></i>
                                                </button>
                                            </div>
                                            <!--div class="row">
                                                <h5 class="text-danger"
                                                    v-if="!maximo_justificado || !minimo_justificado || !par_impar_justificado">
                                                    Debe justificar todas las inconsistencias</h5>
                                            </div-->
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{--Distribución--}}
                            <div id="inconsistencias-tab3" class="tab-pane fade">
                                <div style="min-height: 200px" class="row">
                                    <input type="hidden" id="route_api_distribucion_horarios_edit"
                                           value="{{route('api.escuela.distribucion.show',[$escuela, $horario->semestre])}}">

                                    @include('app.escuela.horario.validacion.edit.distribucion_horas')
                                    <hr>
                                    <div class="row">
                                        <button type="button" class="next btn btn-primary btn-lg pull-right">
                                            Siguiente paso <i class="ti-arrow-right"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            {{--Finalización--}}
                            <div id="inconsistencias-tab4" class="tab-pane mar-btm">
                                <h3>Finalizar validación</h3>
                                @include('app.escuela.horario.validacion.edit.finalizar')
                            </div>
                        </div>
                    </div>

                    <!--Footer button-->
                    <div class="panel-footer">
                        <div class="">
                            <button type="button" class="previous btn btn-primary disabled">
                                <i class="ti-arrow-left"></i> Anterior
                            </button>
                            @if(user()->administrador())
                                <div class="row">
                                    <button type="button" class="next btn btn-primary btn-lg pull-right">
                                        Siguiente paso <i class="ti-arrow-right"></i>
                                    </button>
                                </div>
                            @endif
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
                            $(".nano").nanoScroller();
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
                        self.$http.patch(ruta_cruces_curso, {
                            datos: self.$data
                        }).then(function (response) {
                            swal('Correcto', 'Solicitud enviada', 'success');
                            window.location = ruta_horario;
                        }).catch(function () {
                            swal('Error', 'No se envió, revise su conexión a internet.', 'error');
                        });
                        ;
                    });

                },
                inconsistencias_criterio: function (criterio) {
                    var total = _.countBy(this.inconsistencias[criterio], function (cruce) {
                        return cruce.justificacion.length > 0;
                    }).true;
                    return total ? total : 0;
                },
            },
            computed: {
                cruces_por_curso_ordenado: function () {
                    var self = this;
                    return _.sortBy(self.cruces_por_curso, function (cruce) {
                        return cruce[self.ordenar_cruces_por];
                    });
                },
                inconsistencias_cruces: function () {
                    var total = _.countBy(this.cruces_por_curso, function (cruce) {
                        return (cruce.alumnos - cruce.cruces) < cruce.alumnos_requeridos_minimos;
                    }).true;

                    return total ? total : 0;
                },
                par_impar_justificado: function () {
                    return true;
                    /*    var justificadas = this.inconsistencias_criterio('horarios_ciclos_pares') + this.inconsistencias_criterio('horarios_ciclos_impares');
                     var totales = this.calculaObjectoLength(this.inconsistencias.horarios_ciclos_pares) + this.calculaObjectoLength(this.inconsistencias.horarios_ciclos_impares);
                     return justificadas == totales;
                     */
                },
                maximo_justificado: function () {
                    return this.inconsistencias_criterio('cursos_sobrepasan_cupos') == this.inconsistencias.cursos_sobrepasan_cupos.length;
                },
                minimo_justificado: function () {
                    return this.inconsistencias_criterio('cursos_sin_numero_minimo') == this.inconsistencias.cursos_sin_numero_minimo.length;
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