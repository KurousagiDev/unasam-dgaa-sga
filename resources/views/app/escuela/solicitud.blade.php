@extends('layout.principal')
@section('content')
    <div class="row" id="app">
        <div class="col-md-8 col-md-offset-2">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">Registrar una solicitud</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="motivo" class="control-label">Motivo</label>
                                <input type="text" class="form-control" id="motivo" name="motivo" v-model="motivo">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="solicitud" class="control-label">Solicitud</label>
                                <textarea class="form-control" id="solicitud" name="solicitud"
                                       v-model="solicitud" rows="50"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="justificacion" class="control-label">Justificacion</label>
                            <textarea class="form-control" id="justificacion" name="justificacion"
                                      v-model="justificacion" rows="50"></textarea>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-4 col-md-offset-4">
                            <button class="btn btn-block btn-primary btn-rounded"
                                    v-on:click="enviarSolicitud">Enviar solicitud
                            </button>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <p>En este módulo, usted puede registrar una nueva solicitud de cambio de horarios, modificacion
                            de grupos, etc.
                            a la Oficina General de Estudios, para que sea evaluada y posteriormente ejecutada.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
@section('js')
    <script>
        new Vue({
            el: "#app",
            data: {
                motivo: '',
                solicitud: '',
                justificacion: ''
            },
            methods: {
                enviarSolicitud: function () {
                    swal({
                        title: "Enviar solicitud",
                        text: "¿Enviar solicitud para que sea evaluada?",
                        type: "warning",
                        showCancelButton: true,
                        closeOnConfirm: false,
                        cancelButtonText: 'Cancelar',
                        confirmButtonText: 'Sí, envíar',
                        showLoaderOnConfirm: true
                    }, function () {
                        setTimeout(function () {
                            swal('Correcto', 'Solicitud enviada', 'success');
                        }, 1000);
                    });
                }
            }
        });
    </script>
@endsection