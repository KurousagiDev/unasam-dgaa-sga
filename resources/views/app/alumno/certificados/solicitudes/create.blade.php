@extends('layout.principal')
@section('pagetitle', 'Registrar nuevo formato de identificación')

{{--Cabecera--}}
@section('title')
    <h1 class="page-header text-overflow">Registrar nuevo formato de identificación</h1>
@endsection

{{--Content--}}
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-bordered-primary">
                <div class="eq-height clearfix">
                    <div class="col-md-4 eq-box-md text-center box-vmiddle-wrap bord-hor">
                        <div class="box-vmiddle pad-all">
                            <h3 class="text-main">Fotografía</h3>

                            <div class="pad-ver">
                                <i class="demo-pli-bag-coins icon-5x"></i>
                            </div>
                            <div class="col-md-12">
                                <img class="img-lg img-border" src="/res/fotos/{{user()->getId()}}.jpg"
                                     alt="Foto de perfil" id="image"
                                     onerror="{{'this.src="'.asset("images/av".(!user()->Varon?'6':'1').".png".'"')}}">
                            </div>
                            <div class="col-md-12">
                                <hr>
                            </div>
                            <p class="pad-btn text-sm">O entregue de forma física (tamaño carnet) a nuestra oficina OGE
                                <br>
                                <a class="btn-link add-tooltip" data-toggle="tooltip" href="#"
                                   data-original-title="Fondo blanco y traje elegante">¿Cómo debe ser la foto?</a>
                            </p>

                            <div class="btn btn-primary btn-file">
                                Seleccionar... <input type="file" name="foto" class="form-control" id="imgInp">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8 eq-box-md eq-no-panel">
                        <div id="demo-main-wz">
                            <ul class="row wz-step wz-icon-bw wz-nav-off mar-top wz-steps">
                                <li class="col-xs-3 active">
                                    <a data-toggle="tab" href="#tab_datos_personales" aria-expanded="true">
                                        <span class="text-danger"><i class="demo-pli-information icon-2x"></i></span>

                                        <p class="text-semibold mar-no">Actualizar Datos Personales</p>
                                    </a>
                                </li>
                                <li class="col-xs-3">
                                    <a data-toggle="tab" href="#tab_sobre_certificado">
                                        <span class="text-warning"><i class="demo-pli-male icon-2x"></i></span>

                                        <p class="text-semibold mar-no">Sobre el certificado</p>
                                    </a>
                                </li>
                                <li class="col-xs-3">
                                    <a data-toggle="tab" href="#tab_modalidad_pago">
                                        <span class="text-info"><i class="demo-pli-home icon-2x"></i></span>

                                        <p class="text-semibold mar-no">Modalidad de Pago</p>
                                    </a>
                                </li>
                                <li class="col-xs-3">
                                    <a data-toggle="tab" href="#tab_finalizar">
                                        <span class="text-success"><i class="demo-pli-medal-2 icon-2x"></i></span>

                                        <p class="text-semibold mar-no">Finalizar</p>
                                    </a>
                                </li>
                            </ul>
                            <div class="progress progress-xs">
                                <div class="progress-bar progress-bar-primary"
                                     style="width: 25%; left: 0%; position: relative; transition: all 0.5s;"></div>
                            </div>
                            <form class="form-horizontal">
                                <div class="panel-body">
                                    <div class="tab-content">
                                        <div id="tab_datos_personales" class="tab-pane active in">
                                            <div class="row">
                                                <div class="col-md-8">
                                                    <div class="form-group">
                                                        <label class="control-label"
                                                               for="demo-text-input">Domicilio</label>
                                                        <input style='text-transform:uppercase' type="text"
                                                               name="Direccion"
                                                               class="form-control"
                                                               placeholder="Jr/Av/Psje." value="{{$datos->Direccion}}">
                                                        <small class="help-block">Por favor actualice su dirección
                                                        </small>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="control-label" for="demo-email-input">Correo
                                                            Electrónico</label>
                                                        <input style='text-transform:uppercase' type="email"
                                                               name="Email"
                                                               class="form-control" value='{{$datos->Email}}'
                                                               placeholder="xxxxx @ xxxxx">
                                                        <small class="help-block">Por favor escriba su e-mail</small>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 col-md-offset-1">
                                                    <div class="form-group">

                                                        <label class="control-label"
                                                               for="demo-text-input">Celular</label>
                                                        <input type="text" name="Celular" class="form-control"
                                                               placeholder="(999) 999-99" value="{{$datos->Celular}}">
                                                        <small class="help-block">Por favor actualice su número celular
                                                        </small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div id="tab_sobre_certificado" class="tab-pane fade">
                                            <div class="form-group">
                                                <label class="col-md-3 control-label" for="demo-text-input">Razón de
                                                    Solicitud
                                                    (Tipo)</label>

                                                <div class="col-md-6">
                                                    <select name="tipocertificado" class="form-control">
                                                        <option value="1">Para Grado Académico de Bachiller</option>
                                                        <option value="2">Para Traslado Externo</option>
                                                        <option value="3">Para Convalidaciones (Todos los cursos)
                                                        </option>
                                                        <option value="4">Para Convalidaciones (Cursos Específicos)
                                                        </option>
                                                        <option value="5">Para Estudios de Maestría o Doctorado</option>
                                                        <option value="6">Para Estudios de Colegiatura</option>
                                                        <option value="7">Para Segunda Especialización</option>
                                                    </select>
                                                    <small class="help-block">Elija la razón por favor</small>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-md-3 control-label"
                                                       for="demo-text-input">Cantidad</label>

                                                <div class="col-md-2">
                                                    <input type="number" name="copias" id="copias"
                                                           onchange="handleChange(this);"
                                                           min='1' maxlength="2" value="1"
                                                           class="form-control">

                                                </div>
                                                <small class="help-block">Una copia equivale al mismo precio <br> Ejm:
                                                    Un
                                                    certificado a 100 soles, 2 a 200 soles
                                                </small>

                                            </div>
                                        </div>
                                        <div id="tab_modalidad_pago" class="tab-pane">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-block">
                                                        <p>De tener alguna <strong>Excepcionalidad del Pago </strong>,
                                                            elegir el
                                                            motivo</p>

                                                        <label id="demo-alert-type-1"
                                                               class="form-radio form-icon form-text active">
                                                            <input type="radio" name="exceptPago" checked="checked"
                                                                   value="0">Ninguna

                                                        </label>
                                                        <label id="demo-alert-type-2"
                                                               class="form-radio form-icon form-text">Trabajador
                                                            activo o con Padre/Madre en Planilla
                                                            <input type="radio" name="exceptPago" value="1">
                                                        </label>
                                                        <label id="demo-alert-type-4"
                                                               class="form-radio form-icon form-text">Ayudantía
                                                            de
                                                            Cátedra
                                                            <input type="radio" name="exceptPago" value="2">
                                                        </label>
                                                        <label id="demo-alert-type-3"
                                                               class="form-radio form-icon form-text active"> Otro
                                                            razón
                                                            <input type="radio" name="exceptPago" value="3">
                                                        </label>


                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-12">

                                                    <div id="demo-preview-alert-1" class="demo-preview-alert"
                                                         style="display: block;">

                                                        <!-- Alert layout example -->
                                                        <div class="alert alert-success media fade in">
                                                            <h4 class="alert-title">Continue</h4>
                                                            Averigue si forma parte de los beneficios de pago
                                                        </div>
                                                        <!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->

                                                    </div>
                                                    <div id="demo-preview-alert-2" class="demo-preview-alert"
                                                         style="display: none;">

                                                        <!-- Alert layout example -->
                                                        <div class="alert alert-info media fade in">
                                                            <h4 class="alert-title">Descuento por ser Trabajador en la
                                                                universidad o
                                                                progenitor en Planilla</h4>

                                                            <p class="alert-message">Adjuntar constancia de trabajo del
                                                                progenitor o su
                                                                constancia de trabajador de serlo usted
                                                                <!--<a href="#" class="alert-link text-bold">inbox</a> -->
                                                            </p>
                                                        </div>
                                                        <!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->

                                                    </div>
                                                    <div id="demo-preview-alert-3" class="demo-preview-alert"
                                                         style="display: none;">

                                                        <!-- Alert layout example -->
                                                        <div class="alert alert-warning media fade in">
                                                            <div class="media-left">
													<span class="icon-wrap icon-wrap-xs icon-circle alert-icon">
														<i class="fa fa-bolt fa-lg"></i>
													</span>
                                                            </div>
                                                            <div class="media-body">
                                                                <h4 class="alert-title">Adjuntar Resolución</h4>

                                                                <p class="alert-message">Deberá adjuntarla y especificar
                                                                    la
                                                                    razón</p>
                                                            </div>
                                                        </div>
                                                        <!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->

                                                    </div>
                                                    <div id="demo-preview-alert-4" class="demo-preview-alert"
                                                         style="display: none;">

                                                        <!-- Alert layout example -->
                                                        <div class="alert alert-primary media fade in">
                                                            <h4 class="alert-title">Excepción por Ayudantía de
                                                                Cátedra</h4>

                                                            <p class="alert-message">Adjuntar constancia de ayudantía
                                                                expedida
                                                                por su
                                                                Dirección de Escuela

                                                            </p>
                                                        </div>
                                                        <!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->

                                                    </div>

                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-3"></div>
                                                <div class="col-md-6">
                                                    <a class="btn btn-purple btn-rounded btn-labeled fa fa-gift"
                                                       name="pago" onclick="calcular()">Calcule el
                                                        Monto de Pago
                                                    </a>
                                                </div>
                                                <div class="col-md-3">
                                                    <input type="text" id="monto" readonly class="form-control"
                                                           placeholder="S/. nuevos soles">
                                                </div>
                                            </div>
                                            <div class="row">
                                                <hr>
                                                <br>
                                            </div>
                                        </div>
                                        <div id="tab_finalizar" class="tab-pane">
                                            <h4>Has completado tu solicitud correctamente</h4>

                                            <p class="text-muted">
                                                A continuación deberás completar el pago calculado en tesorería y si
                                                convalidaste o formas parte de una excepecionalidad
                                                de pago debes contar con tus documentos correspondientes* para
                                                entregarlos en la
                                                oficina de OGE.<BR>
                                                <strong> ¿Ya cuentas con todo?</strong> Entonces continua y llena los
                                                datos de
                                                tus boletas y documentos adjuntos*</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="pull-right pad-rgt mar-btm" style=" position: absolute; bottom: 0;">
                                    <button type="button" class="previous btn btn-primary disabled">Anterior</button>
                                    <button type="button" class="next btn btn-primary">Siguiente</button>
                                    <button type="button" class="finish btn btn-success" disabled=""
                                            style="display: none;">Finalizar
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

{{--Custom Imports--}}
@section('css')
    <link rel="stylesheet" href="{{asset('css/jquery-ui.min.css')}}">
    <link rel="stylesheet" href="{{asset('css/plugins/cropper.min.css')}}">
    <link rel="stylesheet" href="{{asset('css/plugins/wizard_components.css')}}">
@endsection
@section('js')
    <script src="{{asset('js/jquery-ui.min.js')}}"></script>
    <script src="{{asset('js/plugins/wizard_components.js')}}"></script>
    <script src="{{asset('js/plugins/cropper.min.js')}}"></script>
    <script>
        $('solicitud').DataTable({
            "responsive": true,
            "stateSave": true,
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.9/i18n/Spanish.json",
            }
        });

        $('#solicitud_index').addClass('active');

        $(document).ready(function () {
            // Apply jrac on some image.
            $('#imagen').cropper({
                minCropBoxWidth: 240,
                minCropBoxHeight: 288,
                crop: function (e) {

                }
            });

            function readURL(input) {

                if (input.files && input.files[0]) {
                    var reader = new FileReader();

                    reader.onload = function (e) {
                        $('#image').attr('src', e.target.result);
                    };

                    reader.readAsDataURL(input.files[0]);
                }
            }

            $("#imgInp").change(function () {
                readURL(this);
            });

        });

        $('#demo-main-wz').bootstrapWizard({
            tabClass: 'wz-steps',
            nextSelector: '.next',
            previousSelector: '.previous',
            onTabClick: function (tab, navigation, index) {
                return false;
            },
            onInit: function () {
                $('#demo-main-wz').find('.finish').hide().prop('disabled', true);
            },
            onTabShow: function (tab, navigation, index) {
                var $total = navigation.find('li').length;
                var $current = index + 1;
                var $percent = ($current / $total) * 100;
                var wdt = 100 / $total;
                var lft = wdt * index;

                $('#demo-main-wz').find('.progress-bar').css({
                    width: wdt + '%',
                    left: lft + "%",
                    'position': 'relative',
                    'transition': 'all .5s'
                });


                // If it's the last tab then hide the last button and show the finish instead
                if ($current >= $total) {
                    $('#demo-main-wz').find('.next').hide();
                    $('#demo-main-wz').find('.finish').show();
                    $('#demo-main-wz').find('.finish').prop('disabled', false);
                } else {
                    $('#demo-main-wz').find('.next').show();
                    $('#demo-main-wz').find('.finish').hide().prop('disabled', true);
                }
            }
        });
    </script>
@endsection