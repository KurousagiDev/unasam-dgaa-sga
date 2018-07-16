@extends('layout.principal')
@section('pagetitle', 'Registrar nuevo formato de identificación')

{{--Cabecera--}}
@section('title')
    <h1 class="page-header text-overflow">Registrar nuevo formato de identificación</h1>
@endsection

{{--Content--}}
@section('content')
    <div class="row" id="app">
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
                            @include('certificados.alumno.solicitudes.create._header')
                            <form class="form-horizontal" method="POST"
                                  action="{{route('certificados.alumno.solicitudes.store', $alumno->getId())}}">
                                {{csrf_field()}}
                                <div class="panel-body">
                                    <div class="tab-content">
                                        <div id="tab_datos_personales" class="tab-pane active in">
                                            @include('certificados.alumno.solicitudes.create._datos_personales')
                                        </div>
                                        <div id="tab_sobre_certificado" class="tab-pane fade">
                                            @include('certificados.alumno.solicitudes.create._sobre_certificado')
                                        </div>
                                        <div id="tab_modalidad_pago" class="tab-pane">
                                            @include('certificados.alumno.solicitudes.create._excepcionalidades_pago')
                                        </div>
                                        <div id="tab_finalizar" class="tab-pane">
                                            <div class="row">
                                                <h4>Finalize su solicitud</h4>

                                                <div class="row">
                                                    <p class="text-muted">
                                                        Revise los datos a continuación, de estar correctos deberá
                                                        completar
                                                        el
                                                        pago calculado en tesorería y si
                                                        convalidaste o formas parte de una excepcionalidad
                                                        de pago debes contar con tus documentos correspondientes* para
                                                        entregarlos en la
                                                        oficina de OGE.<BR>
                                                        <strong> ¿Ya cuentas con todo?</strong> Entonces continua y
                                                        llena
                                                        los
                                                        datos de
                                                        tus boletas y documentos adjuntos*</p>
                                                </div>
                                                <hr>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <p><b>Semestres
                                                                estudiados: </b>{{$alumno->semestres_estudiados}}
                                                        </p>

                                                        <p><b>Cantidad de certificados
                                                                solicitados: </b> @{{ certificado.cantidad }}</p>

                                                        <p><b>Descuento por
                                                                excepcionalidades: @{{ certificado.descuento }}%
                                                                (@{{ excepcionalidad.descripcion }})</b></p>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <p><b>Total: </b>
                                                            @{{ (11*certificado.cantidad)*(certificado.descuento/100) }}
                                                        </p>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <div class="pull-right pad-rgt mar-btm" style=" position: absolute; bottom: 0;">
                                    <button type="button" class="previous btn btn-primary disabled">Anterior</button>
                                    <button type="button" class="next btn btn-primary">Siguiente</button>
                                    <button type="submit" class="finish btn btn-success" disabled=""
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
    <link rel="stylesheet" href="{{asset('css/plugins/wizard_components.css')}}">
@endsection
@section('js')
    <script src="{{asset('js/plugins/wizard_components.js')}}"></script>
    <script>
        $('#solicitud_index').addClass('active');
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
    <script>
        new Vue({
            el: "#app",
            data: {
                certificado: {
                    tipo_id: 1,
                    cantidad: 1,
                    descuento: 1,
                    excepcionalidad_id: 1,
                },
                excepcionalidad: {},
                excepcionalidades: []
            },
            created: function () {
                var excepcionalidades = $("#excepcionalidades");
                this.excepcionalidades = JSON.parse(excepcionalidades.val());
                excepcionalidades.remove();
            },
            ready: function () {
                setTimeout(function () {
                    $(".labelauty-async").labelauty();
                }, 250)
            },
            watch: {
                excepcionalidades: function () {
                    for (excep in this.excepcionalidades) {
                        if (this.excepcionalidades[excep].descuento == 0) {
                            this.excepcionalidad = this.excepcionalidades[excep];
                            break;
                        }
                    }
                },
                excepcionalidad: function () {
                    this.certificado.excepcionalidad_id = this.excepcionalidad.id;
                    this.certificado.descuento = this.excepcionalidad.descuento;
                }
            }
        });
    </script>
@endsection