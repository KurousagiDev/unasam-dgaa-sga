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

                <!-- Form wizard with Validation -->
                <!--===================================================-->
                <div id="panel_wz_inconsistencias">

                    @include('app.escuela.horario.validacion.edit.cabecera')

                    <div class="panel-body">
                        <div class="tab-content">

                            {{-- Cruces de Horarios --}}
                            <div id="inconsistencias-tab1" data-target="#inconsistencias-tab1"
                                 class="tab-pane fade">
                                <div style="min-height: 200px" class="row">
                                    <input type="hidden" id="route_api_validacion_horarios_edit"
                                           value="{{route('api.escuela.validacion_horario.edit',[$escuela, $horario])}}">
                                    @include('app.escuela.horario.validacion.edit.cruces')
                                </div>
                            </div>

                            {{-- Inconsistencias --}}
                            <div id="inconsistencias-tab2" class="tab-pane active in">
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
                                        <div class="row">
                                            <h4>Máximo número de estudiantes</h4>

                                            <h5>Directiva de implementación del semestre 2018-1, Art. 5.1 <b>C.</b></h5>

                                            <p>Tener <b>cincuenta (50)</b> estudiantes matriculados como máximo en cada
                                                materia
                                                para los ciclos que se ofertan durante el semestre 2018-1.

                                                <span data-original-title="En caso de exceder esta
                                                cantidad, la materia se dividirá en 2 secciones. Podrán dictarse materias con más de
                                                50 estudiantes previa coordinación con el Director de Escuela Profesional y
                                                siempre que se cuente con la oferta docente, aulas de suficiente capacidad e
                                                infraestructura" data-toggle="tooltip" class="add-tooltip"
                                                      data-placement="left">
                                                    <i class="ti-info-alt"></i>
                                                </span></p>
                                        </div>
                                        <div class="row">
                                            <table class="table table-condensed">
                                                <thead></thead>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <h4>Mínimo número de estudiantes</h4>

                                            <h5>Directiva de implementación del semestre 2018-1, Art. 5.1 <b>C.</b></h5>

                                            <p>Tener <b>cincuenta (50)</b> estudiantes matriculados como máximo en cada
                                                materia
                                                para los ciclos que se ofertan durante el semestre 2018-1.

                                                <span data-original-title="En caso de exceder esta
                                                cantidad, la materia se dividirá en 2 secciones. Podrán dictarse materias con más de
                                                50 estudiantes previa coordinación con el Director de Escuela Profesional y
                                                siempre que se cuente con la oferta docente, aulas de suficiente capacidad e
                                                infraestructura" data-toggle="tooltip" class="add-tooltip"
                                                      data-placement="left">
                                                    <i class="ti-info-alt"></i>
                                                </span></p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{--Distribución--}}
                            <div id="inconsistencias-tab3" class="tab-pane">
                                <div class="form-group has-feedback">
                                    <label class="col-lg-3 control-label">Phone Number</label>

                                    <div class="col-lg-7">
                                        <input type="text" placeholder="Phone number" name="phoneNumber"
                                               class="form-control" data-bv-field="phoneNumber"><i
                                                class="form-control-feedback" data-bv-icon-for="phoneNumber"
                                                style="display: none;"></i>
                                        <small class="help-block" data-bv-validator="notEmpty"
                                               data-bv-for="phoneNumber" data-bv-result="NOT_VALIDATED"
                                               style="display: none;">The phone number is required and cannot be
                                            empty
                                        </small>
                                        <small class="help-block" data-bv-validator="digits"
                                               data-bv-for="phoneNumber" data-bv-result="NOT_VALIDATED"
                                               style="display: none;">The value can contain only digits
                                        </small>
                                    </div>
                                </div>
                                <div class="form-group has-feedback">
                                    <label class="col-lg-3 control-label">Address</label>

                                    <div class="col-lg-7">
                                        <input type="text" placeholder="Phone number" name="address"
                                               class="form-control" data-bv-field="address"><i
                                                class="form-control-feedback" data-bv-icon-for="address"
                                                style="display: none;"></i>
                                        <small class="help-block" data-bv-validator="notEmpty" data-bv-for="address"
                                               data-bv-result="NOT_VALIDATED" style="display: none;">The address is
                                            required
                                        </small>
                                    </div>
                                </div>
                            </div>

                            <!--Fourth tab-->
                            <div id="inconsistencias-tab4" class="tab-pane  mar-btm text-center">
                                <h4>Thank you</h4>

                                <p class="text-muted">Lorem ipsum dolor sit amet, consectetuer adipiscing elit, sed
                                    diam nonummy nibh euismod tincidunt ut laoreet dolore magna aliquam erat
                                    volutpat. </p>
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
    </div>
@endsection
@section('css')
    <style>
        td {
            border-color: #7f7f7f !important;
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
                inconsistencias: {
                    horarios_ciclos_pares: [],
                    horarios_ciclos_impares: [],
                    cursos_sobrepasan_cupos: []
                },
                ordenar_cruces_por: 'cruces'
            },
            ready: function () {
                $("#inconsistencias-tab1").niftyOverlay();
                this.obtenerCrucesHorarios();
                this.obtenerInconsistencias();
            },
            methods: {
                obtenerCrucesHorarios: function () {
                    $("#inconsistencias-tab1").niftyOverlay('show');
                    var ruta_cruces_curso = $("#route_api_validacion_horarios_edit").val();
                    this.$http.get(ruta_cruces_curso).then(function (response) {
                        this.cruces_por_curso = response.data;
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
                        this.inconsistencias.cursos_sobrepasan_cupos = response.data.cursos_sobrepasan_cupos;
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
        });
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