@extends('layout.principal')

@section('content')
    <div class="row" id="app">
        <input type="hidden" id="ruta_datos"
               value="{{route('asistencia.trabajador.clase.show', [$docente->Trabajador, $clase_id])}}">
        <div class="col-md-8">
            <div class="panel panel-bordered-primary" id="panel" data-target="#panel">
                <div class="panel-heading">
                    <h3 class="panel-title">Registrar Tema de Sesión de Clases</h3>
                </div>
                <div class="panel-body" id="panel_tema" data-target="#panel_tema" style="height: 80px">
                    <div class="row">
                        <div class="col-md-9 col-xs-9">
                            <div class="form-group">
                                <label for="tema" class="control-label">Tema</label>
                                <input type="text" class="form-control" id="tema" name="tema" v-model="clase.tema"
                                       style=" border-color: #25476a">
                            </div>
                        </div>
                        <div class="col-md-3 col-xs-3">
                            <div class="form-group" v-if="clase.tema">
                                <label class="control-label">&nbsp;</label><br>
                                <button class="btn btn-primary" @click="registrarTema" v-if="clase.tema.length > 0">
                                    Guardar tema
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="panel-body" id="panel_justificacion" data-target="#panel_justificacion" style="height: 80px">

                    <div class="row">
                        <div class="col-md-9 col-xs-9">
                            <div class="form-group">
                                <label for="justificacion" class="control-label">Justificación</label>
                                <input type="text" class="form-control" id="justificacion" name="justificacion"
                                       v-model="clase.justificacion"
                                       style=" border-color: #25476a">
                            </div>
                        </div>
                        <div class="col-md-3 col-xs-3">
                            <div class="form-group" v-if="clase.justificacion">
                                <label class="control-label">&nbsp;</label><br>
                                <button class="btn btn-primary" @click="registrarJustificacion"
                                        v-if="clase.justificacion.length > 0">
                                    Guardar justificación
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="panel-body" style="height:112px">
                    <div class="row">
                        <div class="col-md-4 text-center">
                            <div class="form-group">
                                <table class="table table-bordered" style="font-border: 14px">
                                    <tr>
                                        <td>
                                            <button class="btn btn-xs btn-info btn-rounded" disabled>P</button>
                                        </td>
                                        <td>Presente</td>
                                    <tr>
                                        <td>
                                            <button class="btn btn-xs btn-danger btn-rounded" disabled>A</button>
                                        </td>
                                        <td>Ausente</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="panel-heading">
                    <div class="panel-control">
                        <div class="input-group-wrap">
                            <div class="input-group">
                                <input type="text" v-model="busqueda" class="form-control" placeholder="Buscar">
                            </div>
                        </div>
                    </div>
                    <h3 class="panel-title">Alumnos</h3>
                </div>
                <div class="panel-body">
                    <div class="row table-responsive" v-if="alumnos.length > 0">
                        <div class="col-md-12">
                            <table class="table table-condensed table-bordered" style="font-size: 11px"
                                   v-if="clase.tema && clase.justificacion">

                                <thead>
                                <tr>
                                    <th>N°</th>
                                    <th>ESCUELA</th>
                                    <th>CODIGO</th>
                                    <th>ESTUDIANTE</th>
                                    <th>ASISTENCIA</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="(index, a) in alumnos | filterBy busqueda in 'alumno' 'NombreCompleto'">
                                    <td class="text-center">@{{ index + 1 }}</td>
                                    <td class="text-bold">@{{a.escuela.nombre}}</td>
                                    <td class="text-bold">@{{a.alumno.codigo}}</td>
                                    <td>@{{a.alumno.nombre}}</td>
                                    <td class="text-center" v-if="!a.cargando">
                                        <button data-original-title="Presente" data-toggle="tooltip"
                                                class="btn btn-info btn-rounded"
                                                v-on:click="registrarInasistencia(a)"
                                                v-if="!a.inasistencia_id">
                                            P
                                        </button>
                                        <button data-original-title="Ausente" data-toggle="tooltip"
                                                class="btn btn-danger btn-rounded"
                                                v-on:click="eliminarInasistencia(a)"
                                                v-else>
                                            A
                                        </button>
                                    </td>
                                    <td v-else style="height: 38px">
                                        <div class="cssload-loader">Cargando</div>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                            <div class="col-md-12" v-else>
                                <div class="alert alert-danger media fade in">
                                    <strong>Antes de regularizar su asistencia debe guardar el tema y la justificación por la cual no registró su
                                        asistencia dentro de las horas programadas.</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12" v-else>
                        <div class="alert alert-primary media fade in">
                            <button class="close"><i class="pci-cross pci-circle"></i></button>
                            <strong>No se encontraron alumnos</strong>
                        </div>
                    </div>
                </div>
                @if(user()->administrador())
                    <div class="panel-body" id="panel_observacion" data-target="#panel_observacion"
                         style="height: 80px">
                        <div class="row">
                            <div class="col-md-9 col-xs-9">
                                <div class="form-group">
                                    <label for="observacion" class="control-label">Observacion</label>
                                    <input type="text" class="form-control" id="observacion" name="observacion"
                                           v-model="clase.observacion"
                                           style=" border-color: #25476a">
                                </div>
                            </div>
                            <div class="col-md-3 col-xs-3">
                                <div class="form-group" v-if="clase.observacion">
                                    <label class="control-label">&nbsp;</label><br>
                                    <button class="btn btn-primary" @click="registrarObservacion"
                                            v-if="clase.observacion.length > 0">
                                        Guardar Observacion
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
        <div class="col-md-4">
            <div class="panel panel-bordered-primary">

                <div class="modal-footer">
                    <div class="row">
                        <div class="col-md-12 text-center">
                            <table class="table table-condensed table-bordered"
                                   style="font-size: 11px;font-border: 14px">
                                <tr>
                                    <td class="text-center">Semana</td>
                                    <td class="text-center">{{$clase->numero_semana}}</td>
                                </tr>
                                <tr>
                                    <td class="text-center">Sesión</td>
                                    <td class="text-center">{{$clase->sesion->numero_sesion}}</td>
                                </tr>
                                <tr>
                                    <td>Hora inicio</td>
                                    <td>{{Carbon::parse($clase->fecha_inicio)->format('H:i')}}</td>
                                </tr>
                                <tr>
                                    <td>Hora fin</td>
                                    <td>{{Carbon::parse($clase->fecha_fin)->format('H:i')}}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="row">
                        <div class="col-md-12 text-center">
                            <table class="table table-condensed table-bordered" style="font-size: 11px">
                                <thead>
                                <tr>
                                    <th class="text-center">CONDICIÓN</th>
                                    <th class="text-center">CANTIDAD</th>
                                    <th class="text-center">%</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td>
                                        <button class="btn btn-xs btn-danger btn-rounded" disabled>A</button>
                                    </td>
                                    <td>@{{ inasistentes }}</td>
                                    <td> @{{ porcentaje(inasistentes,(asistentes+inasistentes))}}</td>
                                </tr>
                                <tr>
                                    <td>
                                        <button class="btn btn-xs btn-info btn-rounded" disabled>P</button>
                                    </td>
                                    <td> @{{ asistentes }}</td>
                                    <td>@{{ porcentaje(asistentes,(asistentes+inasistentes))}}</td>
                                </tr>
                                <td>TOTAL</td>
                                <td>@{{inasistentes+asistentes}}</td>
                                <td></td>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @endsection
        @section('css')
            <style>
                td {
                    vertical-align: middle !important;
                }

                #altura {
                    height: 100px;
                    width: 800px;
                    overflow: hidden;
                }

                .cssload-loader {
                    width: 150px;
                    height: 30px;
                    line-height: 30px;
                    text-align: center;
                    position: absolute;
                    left: 65%;
                    transform: translate(-50%, -50%);
                    -o-transform: translate(-50%, -50%);
                    -ms-transform: translate(-50%, -50%);
                    -webkit-transform: translate(-50%, -50%);
                    -moz-transform: translate(-50%, -50%);
                    font-family: helvetica, arial, sans-serif;
                    text-transform: uppercase;
                    font-weight: 900;
                    font-size: 11px;
                    color: rgba(0, 0, 0, 0.75);
                    letter-spacing: 0.2em;
                }

                .cssload-loader::before, .cssload-loader::after {
                    content: "";
                    display: block;
                    width: 9px;
                    height: 9px;
                    background: rgb(8, 165, 204);
                    position: absolute;
                    animation: cssload-load 0.81s infinite alternate ease-in-out;
                    -o-animation: cssload-load 0.81s infinite alternate ease-in-out;
                    -ms-animation: cssload-load 0.81s infinite alternate ease-in-out;
                    -webkit-animation: cssload-load 0.81s infinite alternate ease-in-out;
                    -moz-animation: cssload-load 0.81s infinite alternate ease-in-out;
                }

                .cssload-loader::before {
                    top: 0;
                }

                .cssload-loader::after {
                    bottom: 0;
                }

                @keyframes cssload-load {
                    0% {
                        left: 0;
                        height: 18px;
                        width: 9px;
                    }
                    50% {
                        height: 5px;
                        width: 24px;
                    }
                    100% {
                        left: 141px;
                        height: 18px;
                        width: 9px;
                    }
                }

                @-o-keyframes cssload-load {
                    0% {
                        left: 0;
                        height: 18px;
                        width: 9px;
                    }
                    50% {
                        height: 5px;
                        width: 24px;
                    }
                    100% {
                        left: 141px;
                        height: 18px;
                        width: 9px;
                    }
                }

                @-ms-keyframes cssload-load {

                0
                %
                {
                    left: 0
                ;
                    height: 18px
                ;
                    width: 9px
                ;
                }
                50
                %
                {
                    height: 5px
                ;
                    width: 24px
                ;
                }
                100
                %
                {
                    left: 141px
                ;
                    height: 18px
                ;
                    width: 9px
                ;
                }
                }

                @-webkit-keyframes cssload-load {
                    0% {
                        left: 0;
                        height: 18px;
                        width: 9px;
                    }
                    50% {
                        height: 5px;
                        width: 24px;
                    }
                    100% {
                        left: 141px;
                        height: 18px;
                        width: 9px;
                    }
                }

                @-moz-keyframes cssload-load {
                    0% {
                        left: 0;
                        height: 18px;
                        width: 9px;
                    }
                    50% {
                        height: 5px;
                        width: 24px;
                    }
                    100% {
                        left: 141px;
                        height: 18px;
                        width: 9px;
                    }
                }
            </style>
        @endsection
        @section('js')
            <script src='{{asset('js/plugins/lodash.js')}}'></script>
            <script>
                new Vue({
                    el: "#app",
                    data: {
                        alumnos: [],
                        clase: {tema: '', id: 0, observacion: '',justificacion:''},
                        busqueda: '',
                        contra: '',
                        delegado: ''
                    },
                    ready: function () {
                        $("#panel").niftyOverlay();
                        $("#panel_tema").niftyOverlay();
                        $("#panel_obervacion").niftyOverlay();
                        $("#panel_justificacion").niftyOverlay();
                        this.listarAlumnos();
                    },
                    methods: {
                        registrarTema: function () {
                            var ruta = $("#ruta_datos").val();
                            $("#panel_tema").niftyOverlay('show');
                            this.$http.patch(ruta, {
                                tema: this.clase.tema
                            }).then(function (response) {
                                this.clase.tema = response.data;
                                $("#panel_tema").niftyOverlay('hide');
                                this.notify('success', 'Completado', '');
                            }).catch(function (response) {
                                this.notify('danger', 'No se guardó', '');

                                $("#panel_tema").niftyOverlay('hide');
                            });
                        },
                        registrarObservacion: function () {
                            var ruta = $("#ruta_datos").val();
                            $("#panel_observacion").niftyOverlay('show');
                            this.$http.patch(ruta, {
                                observacion: this.clase.observacion
                            }).then(function (response) {
                                this.clase.observacion = response.data;
                                $("#panel_observacion").niftyOverlay('hide');
                                this.notify('success', 'Completado', '');
                            }).catch(function (response) {
                                this.notify('danger', 'No se guardó', '');

                                $("#panel_observacion").niftyOverlay('hide');
                            });
                        },
                        registrarJustificacion: function () {
                            var ruta = $("#ruta_datos").val();
                            $("#panel_justificacion").niftyOverlay('show');
                            this.$http.patch(ruta, {
                                justificacion: this.clase.justificacion
                            }).then(function (response) {
                                this.clase.justificacion = response.data;
                                $("#panel_justificacion").niftyOverlay('hide');
                                this.notify('success', 'Justificación guardada', '');
                            }).catch(function (response) {
                                this.notify('danger', 'No se guardó', '');

                                $("#panel_justificacion").niftyOverlay('hide');
                            });
                        },

                        listarAlumnos: function () {
                            var ruta = $("#ruta_datos").val();
                            $("#panel").niftyOverlay('show');
                            this.$http.get(ruta, {
                                'curso_programado_id': '{{$curso_programado_id}}', 'tipo': '{{$tipo}}',
                                'curso_programado_type': '{{$curso_programado_type}}'
                            }).then(function (response) {
                                this.alumnos = response.data.alumnos;
                                this.clase.tema = response.data.clase.tema;
                                this.clase.justificacion = response.data.clase.justificacion;
                                this.clase.id = response.data.clase.id;
                                this.clase.TipoHora = response.data.clase.TipoHora;
                                $("#panel").niftyOverlay('hide');
                                setTimeout(function () {
                                    $('[data-toggle="tooltip"]').tooltip();
                                }, 10);
                            }).catch(function (response) {
                                $("#panel").niftyOverlay('hide');
                                setTimeout(function () {
                                    $('[data-toggle="tooltip"]').tooltip();
                                }, 10);
                            })
                        },
                        registrarInasistencia: function (a) {
                            a.cargando = true;
                            this.$http.post('/asistencia/asistencia/', {
                                alumno_id: a.alumno.codigo,
                                clase_id: a.clase_id
                            }).then(function (data) {
                                a.inasistencia_id = data.data.id;
                                a.cargando = false;
                            }).catch(function (data) {
                                a.cargando = false;
                            });
                        },
                        eliminarInasistencia: function (a) {
                            a.cargando = true;
                            this.$http.delete('/asistencia/asistencia/' + a.inasistencia_id).then(function (data) {
                                a.inasistencia_id = null;
                                a.cargando = false;
                            }).catch(function (data) {
                                a.cargando = false;
                            });
                        },
                        validar(){
                            $("#modal_1").modal('show');
                        },
                        validado(){
                            this.$http.patch('/asistencia/trabajador/{{$docente->Trabajador}}/clase/{{$clase_id}}', {
                                'validado': 1,
                                'contra': this.contra,
                                'delegado': this.delegado.codigo
                            }).then(function (data) {
                                swal('Completado', data.data.message, 'success');
                            }).catch(function (data) {
                                swal('Error', data.data.message, 'error');
                            });
                            $("#modal_1").modal('hide');
                        },
                        porcentaje: function (a, b) {
                            return (a / b * 100).toFixed(2);
                        }
                    },

                    computed: {
                        inasistentes: function () {
                            let asistentes = 0;
                            for (var i in this.alumnos) {
                                if (this.alumnos[i].inasistencia_id) {
                                    asistentes++;
                                }
                            }
                            return asistentes;
                        },
                        asistentes: function () {
                            let asistente = _.countBy(this.alumnos, function (alumno) {
                                return alumno.inasistencia_id == 0 || alumno.inasistencia_id == null;
                            }).true;
                            return asistente ? asistente : 0;
                        }
                    }
                })
            </script>
@endsection