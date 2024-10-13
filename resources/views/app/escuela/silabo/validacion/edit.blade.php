@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Validación de sílabos</h1>
@endsection
@section('breadcrumb')
    <li>{{$escuela->nombre}}</li>
    <li>{{$silabo->curso_programado->Semestre}}</li>
    <li class="active">{{$silabo->curso_programado->datoscurso->Nombre}}</li>
@endsection
@section('content')
    <div class="row" id="app" data-target="#app">
        <input type="hidden" id="ruta_update"
               value="{{route('escuela.validacion_silabo.update', [$escuela->escuela_id, $silabo->id])}}">
        <input type="hidden" id="silabo_validado" value="{{$silabo->valido}}">
        <div class="col-md-9">
            @include('app.escuela.silabo.validacion.edit._panel_ver_silabo')
        </div>
        <div class="col-md-3">
            @include('app.escuela.silabo.validacion.edit._panel_validacion')
        </div>
    </div>
@endsection
@section('css')
    <style>
        td {
            text-align: justify !important;
        }
    </style>
@endsection
@section('js')
    <script type="text/x-mathjax-config">
        MathJax.Hub.Config({
            tex2jax: {inlineMath: [["$","$"],["\\(","\\)"]]}
        });

    </script>
    <script src="/MathJax.js?config=TeX-AMS-MML_HTMLorMML"></script>
    <script>
        new Vue({
            el: "#app",
            data: {
                valido: false,
                mensaje: ''
            },
            ready: function () {
                $("#app").niftyOverlay();
                this.valido = !!$("#silabo_validado").val();
            },
            methods: {
                validar: function (valido) {
                    let ruta = $("#ruta_update").val();
                    let self = this;

                    let titulo = valido ? '¿Validar sílabo?' : '¿Marcar como no válido?';
                    let subtitulo = valido ? '¿Está seguro de que desea validar este sílabo? El docente podrá socializar el sílabo una vez que esté validado.' : 'Puede insertar una notificación al docente en la parte inferior';
                    swal({
                            title: titulo, text: subtitulo, type: "warning", showCancelButton: true, closeOnConfirm: false,
                            cancelButtonText: 'Cancelar', confirmButtonText: 'Sí', showLoaderOnConfirm: true
                        }, function () {
                            self.$http.patch(ruta, {
                                valido: valido
                            }).then(function (response) {
                                swal('Correcto', 'Sílabo validado', 'success');
                                self.valido = response.data.valido;
                            }).catch(function (response) {
                                swal('Error', response.data.message, 'error');
                            });
                        }
                    );
                },
                notificar(){
                    let self = this;
                    swal({
                            title: 'Enviar notificación',
                            text: '¿Desea enviar esta notificación al docente?',
                            type: "warning",
                            showCancelButton: true,
                            closeOnConfirm: false,
                            cancelButtonText: 'Cancelar',
                            confirmButtonText: 'Sí, enviar',
                            showLoaderOnConfirm: true
                        }, function () {
                            let trabajador = "{!!$silabo->curso_programado->TrabajadorTeoria!!}";
                            self.$http.post('/api/notificacion_incumplimiento', {
                                mensaje: self.mensaje,
                                curso_programado_id: '{{$silabo->curso_programado->CursoProgramado}}',
                                url: '/trabajador/'+trabajador+'/silabo_competencias/{{$silabo->curso_programado->CursoProgramado}}/mostrarSilabo',
                                motivo_notificacion: 'silabo_competencias',
                                trabajador_id: '{{$silabo->curso_programado->TrabajadorTeoria}}',
                                semestre: '{{$silabo->curso_programado->Semestre}}',
                                color: 'mint'
                            }).then(function (response) {
                                swal('Correcto', 'Notificado', 'success');
                                //self.valido = response.data.valido;
                            }).catch(function (response) {
                                swal('Error', response.data.message, 'error');
                            });
                        }
                    );
                }
            }
        });
    </script>
@endsection