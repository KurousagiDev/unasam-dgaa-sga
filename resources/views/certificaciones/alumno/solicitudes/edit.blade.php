@extends('layout.principal')
@section('pagetitle', 'Modificar solicitud - S' . sprintf('%05d', $solicitud->id))

{{--Cabecera--}}
@section('title')
    <h1 class="page-header text-overflow">Modificar solicitud de certificados - S{{sprintf('%05d',$solicitud->id)}}</h1>
@endsection

{{--Content--}}
@section('content')
    <div class="col-md-12" id="app" data-target="#app">
        <div class="tab-base tab-stacked-left">

            <!--Nav tabs-->
            <ul class="nav nav-tabs">
                <input type="hidden" id="ruta_boletas_index"
                       value="{{route('certificados.solicitud.boletas.index', $solicitud)}}">
                @include('certificados.alumno.solicitudes.edit.tab_header')
            </ul>

            <!--Tabs Content-->
            <div class="tab-content">
                <div id="demo-stk-lft-tab-1" class="tab-pane fade">
                    <h4 class="text-thin">Registre los datos de su(s) boleta(s)</h4>
                    <div class="panel" id="panel-boletas">
                        <input type="hidden" id="ruta_boletas_store"
                               value="{{route('certificados.solicitud.boletas.store', $solicitud)}}">
                        <form method="POST" @submit.prevent="" id="form_boletas">
                            {!! csrf_field() !!}
                            @include('certificados.alumno.solicitudes.edit.tab_boletas')
                        </form>
                    </div>
                </div>
                <div id="demo-stk-lft-tab-2" class="tab-pane fade">
                    <h4 class="text-thin">Registre el Número de Constancia de no adeudar a la Biblioteca</h4>
                    <p class="text-warning">Si es la segunda vez que solicita un certificado, no es necesario que
                        cuente con esta constancia</p>
                    <div class="panel">
                        <input type="hidden" id="ruta_solicitud_update"
                               value="{{route('certificados.alumno.solicitudes.update', [$alumno, $solicitud])}}">
                        <form method="POST" action="guardarConstancia">
                            {!! csrf_field() !!}
                            <input type="hidden" name="numsolicitud" value="1">
                            @include('certificados.alumno.solicitudes.edit.tab_constancia')
                        </form>
                    </div>
                </div>
                {{--}} <div id="demo-stk-lft-tab-3" class="tab-pane fade">
                     <h4 class="text-thin">Registrar Resoluciones</h4>
                     <div class="panel">
                         <form method="POST" action="guardarResolucion">
                             {!! csrf_field() !!}
                             <input type="hidden" name="numsolicitud" value="1">
                             @include('certificados.alumno.solicitudes.edit.tab_otros_documentos')
                         </form>
                     </div>
                 </div>--}}
                <div id="demo-stk-lft-tab-4" class="tab-pane fade active in">
                    <h4 class="text-thin">Resumen de la solicitud</h4>
                    <input type="hidden" id="ruta_solicitud_index"
                           value="{{route('certificados.alumno.solicitudes.index', $alumno)}}">
                    <div class="panel">
                        @include('certificados.alumno.solicitudes.edit.tab_resumen')
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

{{--Custom Imports--}}
@section('css')
@endsection
@section('js')
    <script src="{{asset('js/plugins/lodash.js')}}"></script>

    <script>
        new Vue({
            el: "#app",
            data: {
                boleta: {
                    monto: '', fecha: '', numero: ''
                },
                solicitud: {
                    id: 0, semestre: '', cantidad: 0, monto: 0, fecha: '', estado: 0, tipo_id: 0, excepcionalidad_id: 0,
                    solicitante_id: '', solicitante_type: '', constancia_biblioteca: '', constancia_anterior: '',
                    boletas: []
                }
            },
            ready: function () {
                $("#panel_boletas").niftyOverlay();
                $("#panel_biblioteca").niftyOverlay();
                this.obtenerSolicitud();
            },
            methods: {
                obtenerSolicitud: function () {
                    this.$http.get($("#ruta_boletas_index").val()).then(function (response) {
                        this.solicitud.id = response.data.solicitud.id;
                        this.solicitud.semestre = response.data.solicitud.semestre;
                        this.solicitud.constancia_biblioteca = response.data.solicitud.constancia_biblioteca;
                        this.solicitud.constancia_anterior = response.data.solicitud.constancia_biblioteca;
                        this.solicitud.cantidad = response.data.solicitud.cantidad;
                        this.solicitud.monto = response.data.solicitud.monto;
                        this.solicitud.fecha = response.data.solicitud.fecha;
                        this.solicitud.estado = response.data.solicitud.estado;
                        this.solicitud.tipo_id = response.data.solicitud.tipo_id;
                        this.solicitud.excepcionalidad_id = response.data.solicitud.excepcionalidad_id;
                        this.solicitud.solicitante_id = response.data.solicitud.solicitante_id;
                        this.solicitud.solicitante_type = response.data.solicitud.solicitante_type;
                        this.solicitud.boletas = response.data.solicitud.boletas;
                    });
                },
                agregarBoleta: function () {
                    if (!$('#form_boletas')[0].checkValidity()) {
                        this.notify('warning', 'Cuidado', 'Está intentando ingresar datos incorrectos');
                        $('<input type="submit">').hide().appendTo('#form_boletas').click().remove();
                        return;
                    }

                    let self = this;
                    swal({
                            title: "Agregar boleta",
                            text: "¿Está seguro de que desea agregar esta boleta?",
                            type: "warning",
                            showCancelButton: true,
                            closeOnConfirm: false,
                            cancelButtonText: 'Cancelar',
                            confirmButtonText: 'Sí, agregar',
                            showLoaderOnConfirm: true
                        }, function () {
                            $("#panel_boletas").niftyOverlay('show');
                            self.$http.post($("#ruta_boletas_store").val(), {
                                boleta: self.boleta
                            }).then(function (response) {
                                swal('Completado', 'Boleta agregada', 'success');
                                self.solicitud.boletas.push(response.data.boleta);
                                $("#panel_boletas").niftyOverlay('hide');
                            }).catch(function (response) {
                                swal('Error', response.data.message, 'error');
                                $("#panel_boletas").niftyOverlay('hide');
                            });
                        }
                    );
                },
                eliminarBoleta: function (boleta) {
                    this.solicitud.boletas.$remove(boleta);
                },
                guardarConstanciaBiblioteca: function () {
                    let self = this;
                    swal({
                            title: "Guardar constancia",
                            text: "¿Está seguro de que desea guardar esta constancia de no adeudo?",
                            type: "warning",
                            showCancelButton: true,
                            closeOnConfirm: false,
                            cancelButtonText: 'Cancelar',
                            confirmButtonText: 'Sí, guardar',
                            showLoaderOnConfirm: true
                        }, function () {
                            $("#panel_biblioteca").niftyOverlay('show');
                            self.$http.patch($("#ruta_solicitud_update").val(), {
                                constancia_biblioteca: self.solicitud.constancia_biblioteca
                            }).then(function (response) {
                                swal('Completado', 'Constancia guardada', 'success');
                                self.solicitud.constancia_biblioteca = response.data.solicitud.constancia_biblioteca;
                                self.solicitud.constancia_anterior = response.data.solicitud.constancia_biblioteca;
                                $("#panel_biblioteca").niftyOverlay('hide');
                            }).catch(function (response) {
                                swal('Error', response.data.message, 'error');
                                self.solicitud.constancia_biblioteca = self.solicitud.constancia_anterior;
                                $("#panel_biblioteca").niftyOverlay('hide');
                            });
                        }
                    );
                },
                aprobarSolicitud: function () {
                    let self = this;
                    swal({
                            title: "Aprobar solicitud",
                            text: "¿Está seguro de que desea aprobar esta solicitud de certificado?",
                            type: "warning",
                            showCancelButton: true,
                            closeOnConfirm: false,
                            cancelButtonText: 'Cancelar',
                            confirmButtonText: 'Sí, aprobar',
                            showLoaderOnConfirm: true
                        }, function () {
                            $("#panel_biblioteca").niftyOverlay('show');
                            self.$http.patch($("#ruta_solicitud_update").val(), {
                                estado: 1
                            }).then(function (response) {
                                swal('Completado', 'Solicitud aprobada', 'success');
                                window.location = $("#ruta_solicitud_index").val();
                                $("#panel_biblioteca").niftyOverlay('hide');
                            }).catch(function (response) {
                                swal('Error', response.data.message, 'error');
                                $("#panel_biblioteca").niftyOverlay('hide');
                            });
                        }
                    );
                },
                formatea_numero: function (n, d) {
                    return n.toFixed(d);
                },
                sumar: function (datos, criterio) {
                    return _.sumBy(datos, criterio)
                }
            },
            computed: {
                boleta_monto_restante: function () {
                    let monto_restante = this.solicitud.monto - this.sumar(this.solicitud.boletas, 'monto');
                    return monto_restante < 0 ? 0 : monto_restante;
                }
            }
        })
    </script>
@endsection