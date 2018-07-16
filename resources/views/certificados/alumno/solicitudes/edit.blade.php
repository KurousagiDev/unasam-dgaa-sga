@extends('layout.principal')
@section('pagetitle', 'Modificar solicitud - S' . sprintf('%05d', $solicitud->id))

{{--Cabecera--}}
@section('title')
    <h1 class="page-header text-overflow">Modificar solicitud de certificados - S{{sprintf('%05d',$solicitud->id)}}</h1>
@endsection

{{--Content--}}
@section('content')
    <div class="col-md-12" id="app">
        <div class="tab-base tab-stacked-left">

            <!--Nav tabs-->
            <ul class="nav nav-tabs">
                <li class="active">
                    <a data-toggle="tab" href="#demo-stk-lft-tab-1" aria-expanded="true">
                            <span class="icon-wrap icon-wrap-xs icon-circle bg-dark">
                            <span class="wz-icon icon-txt text-bold">1</span>

													</span> Registrar Boleta</a>
                </li>
                <li class="">
                    <a data-toggle="tab" href="#demo-stk-lft-tab-2" aria-expanded="false"><span
                                class="icon-wrap icon-wrap-xs icon-circle bg-dark">
                            <span class="wz-icon icon-txt text-bold">2</span>

													</span> Constancia
                        de Biblioteca</a>
                </li>
                <li class="">
                    <a data-toggle="tab" href="#demo-stk-lft-tab-3" aria-expanded="false"><span
                                class="icon-wrap icon-wrap-xs icon-circle bg-dark">
                            <span class="wz-icon icon-txt text-bold">3</span>

													</span> Resoluciones
                        (Convalidación, otros)</a>
                </li>
            </ul>

            <!--Tabs Content-->
            <div class="tab-content">
                <div id="demo-stk-lft-tab-1" class="tab-pane fade active in">
                    <h4 class="text-thin">Registre los datos de su(s) boleta(s)</h4>

                    <div class="panel" id="panel-boletas">

                        <form method="POST" action="guardarBoleta" @submit.prevent="guardar">
                            {!! csrf_field() !!}
                            <div class="panel-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group  has-feedback"><label for="demo-msk-resol">Nro. de
                                                Boleta:</label>
                                            <input type="text" id="demo-msk-resol" name="numBoleta"
                                                   class="form-control"
                                                   placeholder="999999" v-model="boleta.numero" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group has-feedback"><label>Monto:</label>
                                            <input type="number" name="monto" id="copias"
                                                   onchange="handleChange(this);"
                                                   min='1' maxlength="2" value="1" required="required"
                                                   class="form-control" v-model="boleta.monto">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group has-feedback"><label>Fecha:</label>

                                            <div id="demo-dp-component">
                                                <div class="input-group date">
                                                    <input type="date" name="fecha" id="performDateView"
                                                           class="form-control " v-model="boleta.fecha">
                                                    <span class="input-group-addon"><i class="fa fa-calendar fa-lg"></i></span>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">

                                            <table id="example2" class="table table-bordered table-hover">
                                                <thead>
                                                <tr>
                                                    <th>Manejar</th>
                                                    <th>Boleta</th>
                                                    <th>Fecha</th>
                                                    <th>Monto</th>
                                                </tr>
                                                </thead>
                                                <tbody>

                                                <tr v-for="boleta in boletas">
                                                    <td>
                                                        <div class="btn-group btn-group-xs">
                                                            <button type="button" @click="boletas.$remove(boleta)"
                                                               class="btn bg-purple" data-toggle="tooltip"
                                                               title="Eliminar">
                                                                <i
                                                                        class="fa fa-trash"></i>
                                                            </button>
                                                        </div>
                                                    </td>
                                                    <td>@{{ boleta.numboleta }} </td>
                                                    <td>@{{ boleta.fechaboleta}}</td>
                                                    <td>@{{ boleta.monto}}</td>
                                                </tr>

                                                </tbody>
                                            </table>

                                        </div>

                                    </div>
                                    <hr>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <button class="btn btn-info" type="button" v-on:click="addBoleta">Agregar
                                            </button>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            {{--}} <p>Le falta pagar S/. @foreach ($monto as $mon) {{$mon->Monto}} @endforeach
                                                 sol(es)</p>--}}
                                        </div>
                                    </div>
                                </div>
                                <div class="panel-footer text-right">

                                    @if (user()->administrador())
                                        <a href="/certificados/public/registrarIngreso/1"
                                           class="btn btn-info" data-toggle="tooltip"
                                           title="Aceptar Solicitud">
                                            Aceptar Solicitud
                                        </a>
                                    @endif
                                </div>

                            </div>
                        </form>
                    </div>
                </div>
                <div id="demo-stk-lft-tab-2" class="tab-pane fade">
                    <h4 class="text-thin">Registre el Número de Constancia de no adeudar a la Biblioteca</h4>

                    <p class="text-warning">Si es la segunda vez que solicita un certificado, no es necesario que
                        cuente con esta constancia</p>

                    <div class="panel">


                        <!--Block Styled Form -->
                        <!--=============== ====================================-->
                        <form method="POST" action="guardarConstancia">
                            {!! csrf_field() !!}
                            <input type="hidden" name="numsolicitud" value="1">

                            <div class="panel-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group"><label>CONSTANCIA N°</label>

                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" name="numBiblioteca" class="form-control"
                                               placeholder="xxx-201x">
                                        {{--}} @foreach($constancias as $constancia)value="{{$constancia->nroconstbiblio}}"@endforeach>--}}
                                    </div>
                                </div>


                            </div>
                            <div class="panel-footer text-right">
                                <button class="btn btn-info" type="button" v-on:click="guardaBiblioteca">Guardar
                                </button>
                                @if (user()->administrador())
                                    <a href="/certificados/public/registrarIngreso/1"
                                       class="btn btn-warning" data-toggle="tooltip"
                                       title="Aceptar Solicitud">
                                        Aceptar Solicitud
                                    </a>
                                @endif
                            </div>
                        </form>
                    </div>
                </div>
                <div id="demo-stk-lft-tab-3" class="tab-pane fade">
                    <h4 class="text-thin">Registrar Resoluciones</h4>

                    <div class="panel">


                        <!--Block Styled Form -->
                        <!--=============== ====================================-->
                        <form method="POST" action="guardarResolucion">
                            {!! csrf_field() !!}
                            <input type="hidden" name="numsolicitud" value="1">

                            <div class="panel-body">

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="col-md-6">

                                            <div class="form-group"><label for="demo-msk-resol">Número de
                                                    Resolución:</label>
                                                <input type="text" style="text-transform:uppercase"
                                                       name="Resoluciones"
                                                       class="form-control" maxlength="13"
                                                       placeholder="FAC/XXXXXX">
                                            </div>
                                        </div>

                                        <div class="col-md-6">

                                            <div class="form-group"><label>Fecha de Resolución:</label>
                                                <input type="date" name="fecharesol" class="form-control"
                                                       min=”1900-10-08″
                                                ></div>
                                        </div>
                                        <div class="form-group">
                                            <label>Tipo:
                                            </label>

                                            <div class="pad-ver">
                                                <label class="form-radio form-icon btn btn-primary form-text active">CONVALIDACION
                                                    POR CAMBIO
                                                    CURRICULAR
                                                    <input type="radio" name="tiporesol" checked="checked"
                                                           value="CE">
                                                </label>
                                                <!--<label class="form-radio form-icon btn btn-primary form-text active">GRADOS
                                                    Y TITULOS
                                                    <input type="radio" name="tiporesol" value="GR">
                                                </label>
                                                <label class="form-radio form-icon btn btn-primary form-text active">RESERVA
                                                    <input type="radio" name="tiporesol" value="RE">
                                                </label>-->
                                                <label class="form-radio form-icon btn btn-primary form-text active">SUFICIENCIA
                                                    <input type="radio" name="tiporesol" value="SU">
                                                </label>
                                                <label class="form-radio form-icon btn btn-primary form-text active">CONVALIDACIÓN
                                                    POR TRASLADO
                                                    INTERNO
                                                    <input type="radio" name="tiporesol" value="TI">
                                                </label>
                                                <label class="form-radio form-icon btn btn-primary form-text active">CONVALIDACIÓN
                                                    POR TRASLADO
                                                    EXTERNO
                                                    <input type="radio" name="tiporesol" value="TX">
                                                </label>
                                                <label class="form-radio form-icon btn btn-primary form-text active">
                                                    AYUDANTÍA DE CÁTEDRA
                                                    <input type="radio" name="tiporesol" value="CA">
                                                </label>
                                                <label class="form-radio form-icon btn btn-primary form-text active">TRABAJADOR
                                                    EN PLANILLA
                                                    <input type="radio" name="tiporesol" value="CT">
                                                </label>


                                                <label class="form-radio form-icon btn btn-primary form-text active">OTRO
                                                    MOTIVO
                                                    <input type="radio" id="tiporesolOT" name="tiporesol" value="OT"
                                                           onchange="displayTextBox()">

                                                </label>
                                                <br>
                                                <label>Otros: Detalle el motivo de la resolución</label>
                                                <input type="text" name="razon" id="razon" class="form-control"
                                                       placeholder="Motivo de la Resolución" disabled>


                                            </div>
                                        </div>
                                    </div>


                                </div>


                            </div>
                            <div class="panel-footer text-right">
                                <button class="btn btn-info" type="submit">Guardar</button>
                                @if (user()->administrador())
                                    <a href="/certificados/public/registrarIngreso/1"
                                       class="btn btn-warning" data-toggle="tooltip"
                                       title="Aceptar Solicitud">
                                        Aceptar Solicitud
                                    </a>
                                @endif
                            </div>
                        </form>
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-md-12">

                                    <table id="example3" class="table table-bordered table-hover">
                                        <thead>
                                        <tr>
                                            <th>Manejar</th>
                                            <th>Resolucion</th>
                                            <th>Tipo</th>
                                            <th>Fecha</th>
                                            <th>Razon</th>
                                        </tr>
                                        </thead>
                                        {{--}}    <tbody>
                                            @foreach($resoluciones as $resolucion)
                                                <tr>
                                                    <td>
                                                        <div class="btn-group btn-group-xs">
                                                            <form method='post'
                                                                  action="eliminar/res">
                                                                {!! csrf_field() !!}
                                                                <input type="hidden" name="numeroRes"
                                                                       value="{{$resolucion->nroresolucion  }}">
                                                                <button type="submit"
                                                                        class="btn bg-purple" data-toggle="tooltip"
                                                                        title="Eliminar">
                                                                    <i
                                                                            class="fa fa-trash"></i>
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </td>
                                                    <td>{{ $resolucion->nroresolucion }} </td>
                                                    <td>{{ $resolucion->TipoResolucion}}</td>
                                                    <td>{{ $resolucion->fecharesol}}</td>
                                                    <td>{{ $resolucion->razonresol}}</td>
                                                </tr>
                                            @endforeach
                                            </tbody>--}}
                                    </table>
                                </div>
                            </div>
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
        new Vue({
            el: "#app",
            data: {
                boleta: {monto: '', fecha: '', numero: ''},
                boletas: []
            },
            methods: {
                addBoleta: function () {
                    this.boletas.push(this.boleta);
                },
                guardaBiblioteca: function () {
                    swal('Completado', '', 'success');
                }
            }
        })
    </script>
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