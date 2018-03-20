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
                    <div class="wz-heading pad-top">

                        <!--Nav-->
                        <ul class="row wz-step wz-icon-bw wz-nav-off mar-top wz-steps">
                            <li class="col-xs-3 active bv-tab-error">
                                <a data-toggle="tab" href="#inconsistencias-tab1" aria-expanded="true">
                                    <span class="text-danger"><i class="demo-pli-information icon-2x"></i></span>

                                    <p class="text-semibold mar-no">Cruces de horario</p>
                                </a>
                            </li>
                            <li class="col-xs-3">
                                <a data-toggle="tab" href="#inconsistencias-tab2">
                                    <span class="text-warning"><i class="demo-pli-male icon-2x"></i></span>

                                    <p class="text-semibold mar-no">Inconsistencias</p>
                                </a>
                            </li>
                            <li class="col-xs-3">
                                <a data-toggle="tab" href="#inconsistencias-tab3">
                                    <span class="text-info"><i class="demo-pli-home icon-2x"></i></span>

                                    <p class="text-semibold mar-no">Distribución de horas</p>
                                </a>
                            </li>
                            <li class="col-xs-3">
                                <a data-toggle="tab" href="#inconsistencias-tab4">
                                    <span class="text-success"><i class="demo-pli-medal-2 icon-2x"></i></span>

                                    <p class="text-semibold mar-no">Final</p>
                                </a>
                            </li>
                        </ul>
                    </div>

                    <!--progress bar-->
                    <div class="progress progress-xs">
                        <div class="progress-bar progress-bar-primary"
                             style="width: 25%; left: 0%; position: relative; transition: all 0.5s;"></div>
                    </div>


                    <!--Form-->
                    <form id="inconsistencias-wz-form" class="form-horizontal bv-form" novalidate="novalidate">
                        <button type="submit" class="bv-hidden-submit" style="display: none; width: 0px; height: 0px;"
                                disabled="disabled"></button>
                        <div class="panel-body">
                            <div class="tab-content">

                                <!--First tab-->
                                <div id="inconsistencias-tab1" data-target="#inconsistencias-tab1"
                                     class="tab-pane active in">
                                    <div style="min-height: 200px" class="row">
                                        <input type="hidden" id="route_api_validacion_horarios_edit"
                                               value="{{route('api.escuela.validacion_horario.edit',[$escuela, $horario])}}">

                                        <div class="col-md-8">
                                            <div class="list-group">
                                                <a href="#" class="list-group-item  list-item-sm"
                                                   v-for="(index, cruce) in cruces_por_curso_ordenado">

                                                    <div class="media-left pos-rel" style="vertical-align: middle;">
                                                        <div class="icon-wrap icon-wrap-sm icon-circle bg-danger"
                                                             v-if="cruce.alumnos-cruce.cruces < cruce.alumnos_requeridos_minimos">
                                                            <i class="fa fa-remove"></i>
                                                        </div>
                                                        <div class="icon-wrap icon-wrap-sm icon-circle bg-warning"
                                                             v-else
                                                             v-if="cruce.alumnos-cruce.cruces < cruce.alumnos_requeridos">
                                                            <i class="fa fa-warning"></i>
                                                        </div>
                                                        <div class="icon-wrap icon-wrap-sm icon-circle bg-success"
                                                             v-if="cruce.alumnos-cruce.cruces >= cruce.alumnos_requeridos">
                                                            <i class="fa fa-check"></i>
                                                        </div>
                                                    </div>
                                                    <div class="media-body">
                                                        <div class="add-tooltip" data-toggle="tooltip"
                                                             style="float: right"
                                                             data-original-title="@{{cruce.cruces}} de @{{cruce.alumnos}} (@{{cruce.porcentaje_cruces}}%) alumnos tienen cruces de horario en este curso, por lo que su matrícula sería eliminada">
                                                         <span class="badge badge-primary">
                                                           @{{cruce.porcentaje_cruces}}% de cruces</span>
                                                        </div>
                                                        <h5>@{{cruce.curso}}
                                                            <small>@{{cruce.curso_id}}</small>
                                                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                        </h5>
                                                        <p>
                                                            Ciclo: <b>@{{cruce.ciclo}}</b>,
                                                            Curso: <b>@{{cruce.tipo=='O'?'Obligatorio':'Electivo'}}</b>,
                                                            Sección: <b>@{{cruce.seccion}}</b>
                                                              <span style="float: right !important;">
                                                           Se eliminarán <b>@{{ cruce.cruces }}
                                                                      matrícula(s), </b> quedan <b>@{{ cruce.alumnos - cruce.cruces }}
                                                                      alumno(s).</b>
                                                        </span>
                                                        </p>


                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="row">
                                                <div class="col-md-11 col-md-offset-1">
                                                    <div class="form-group">
                                                        <label for="ordenar_por" class="control-label">Ordenar
                                                            por: </label>
                                                        <select class="form-control" id="ordenar_por"
                                                                v-model="ordenar_cruces_por">
                                                            <option value="porcentaje_cruces">Porcentaje de cruces
                                                            </option>
                                                            <option value="cruces">Número de cruces</option>
                                                            <option value="valor">Ciclo</option>
                                                            <option value="curso">Curso</option>
                                                            <option value="curso_id">Código</option>
                                                            <option value="tipo">Tipo de curso</option>
                                                            <option value="seccion">Sección</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr>
                                            <div class="row">
                                                <div class="list-group">
                                                    <div class="list-group-item">
                                                        <div class="media-left pos-rel" style="vertical-align: middle">
                                                            <div class="icon-wrap icon-wrap-sm icon-circle bg-danger">
                                                                <i class="fa fa-remove"></i>
                                                            </div>
                                                        </div>
                                                        <div class="media-body">
                                                            <h4>No permitido</h4>

                                                            <p>Este curso tiene demasiados cruces de horarios, lo que
                                                                ocasionaría que el curso se cierre afectando la
                                                                programación de carga.</p>
                                                        </div>
                                                    </div>
                                                    <div class="list-group-item">
                                                        <div class="media-left pos-rel" style="vertical-align: middle">
                                                            <div class="icon-wrap icon-wrap-sm icon-circle bg-warning">
                                                                <i class="fa fa-warning"></i>
                                                            </div>
                                                        </div>
                                                        <div class="media-body">
                                                            <h4>Precaución</h4>

                                                            <p>Este curso tiene cruces de horarios, por lo que podría
                                                                cerrarse de no estar inmerso en la VlGÉSIMA DISPOSICIÖN
                                                                COMPLEMENTARIA de la Directiva de implementación de este
                                                                semestre.</p>
                                                        </div>
                                                    </div>
                                                    <div class="list-group-item">
                                                        <div class="media-left pos-rel" style="vertical-align: middle">
                                                            <div class="icon-wrap icon-wrap-sm icon-circle bg-success">
                                                                <i class="fa fa-check"></i>
                                                            </div>
                                                        </div>
                                                        <div class="media-body">
                                                            <h4>Permitido</h4>

                                                            <p>Este curso tiene cruces de horarios, pero a pesar de eso
                                                                cumple con el número mínimo de estudiantes necesarios
                                                                para que se aperture el curso.</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!--Second tab-->
                                <div id="inconsistencias-tab2" class="tab-pane fade">
                                    <div class="form-group has-feedback">
                                        <label class="col-lg-3 control-label">First name</label>

                                        <div class="col-lg-7">
                                            <input type="text" placeholder="First name" name="firstName"
                                                   class="form-control" data-bv-field="firstName"><i
                                                    class="form-control-feedback" data-bv-icon-for="firstName"
                                                    style="display: none;"></i>
                                            <small class="help-block" data-bv-validator="notEmpty"
                                                   data-bv-for="firstName" data-bv-result="NOT_VALIDATED"
                                                   style="display: none;">The first name is required and cannot be empty
                                            </small>
                                            <small class="help-block" data-bv-validator="regexp" data-bv-for="firstName"
                                                   data-bv-result="NOT_VALIDATED" style="display: none;">The first name
                                                can only consist of alphabetical characters and spaces
                                            </small>
                                        </div>
                                    </div>
                                    <div class="form-group has-feedback">
                                        <label class="col-lg-3 control-label">Last name</label>

                                        <div class="col-lg-7">
                                            <input type="text" placeholder="Last name" name="lastName"
                                                   class="form-control" data-bv-field="lastName"><i
                                                    class="form-control-feedback" data-bv-icon-for="lastName"
                                                    style="display: none;"></i>
                                            <small class="help-block" data-bv-validator="notEmpty"
                                                   data-bv-for="lastName" data-bv-result="NOT_VALIDATED"
                                                   style="display: none;">The last name is required and cannot be empty
                                            </small>
                                            <small class="help-block" data-bv-validator="regexp" data-bv-for="lastName"
                                                   data-bv-result="NOT_VALIDATED" style="display: none;">The last name
                                                can only consist of alphabetical characters and spaces
                                            </small>
                                        </div>
                                    </div>
                                </div>

                                <!--Third tab-->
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
                        <div class="panel-footer text-right">
                            <div class="box-inline">
                                <button type="button" class="previous btn btn-primary disabled">Previous</button>
                                <button type="button" class="next btn btn-primary">Next</button>
                                <button type="button" class="finish btn btn-warning" disabled="" style="display: none;">
                                    Finish
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
                <!--===================================================-->
                <!-- End Form wizard with Validation -->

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
                ordenar_cruces_por: 'cruces'
            },
            ready: function () {
                $("#inconsistencias-tab1").niftyOverlay();
                this.obtenerCrucesHorarios();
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