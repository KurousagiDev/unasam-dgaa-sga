@extends('layout.principal')

@section('content')
    <div class="row" id="app">
        <input type="hidden" id="ruta_datos"
               value="{{route('asistencia.trabajador.clase.show', [$docente->Trabajador, $clase_id])}}">
        <div class="col-md-8">
            <div class="panel panel-bordered-primary" id="panel" data-target="#panel">
                <div class="panel-heading">
                    <h3 class="panel-title text-center">Registrar Asistencia de Sesión de Clases</h3>
                </div>
               
                <div class="panel-heading">
                    <div class="panel-control">
                        <div class="input-group-wrap">
                            <div class="input-group">
                                <input type="text" v-model="busqueda" class="form-control" placeholder="Buscar">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row table-responsive" v-if="alumnos.length > 0">
                    <div class="col-md-12">
                        <table class="table table-condensed table-bordered" style="font-size: 11px"
                               v-if="clase.tema">

                            <thead>
                            <tr>
                                <th class="text-center">N°</th>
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
                                <td class="text-bold text-center">@{{a.alumno.codigo}}</td>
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
                                <strong>Debe registrar el tema antes de llenar su asistencia</strong>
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
        </div>
        <div class="col-md-4">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <div class="panel-control">
                        <a href="{{ route('asistencia.trabajador.clase.validaciones', [$docente->Trabajador, $clase_id]) }}"
                           class="btn btn-xs btn-default"
                           target="_blank">
                            Ver intentos
                        </a>
                    </div>
                    <h3 class="panel-title">Validación</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="form-group">
                            <label for="delegado">Delegado</label>
                            <select name="delegado" id="delegado" v-model="delegado" class="form-control"
                                    :disabled="!!clase.alumno">
                                <option :value="alumno.alumno"
                                        v-for="alumno in alumnos">@{{ alumno.alumno.nombre }}</option>
                            </select>
                        </div>
                    </div>
                    <div class="row" style="margin-bottom: 10px">
                        <div class="col-md-12">
                            <table class="table table-condensed table-bordered" style="font-size: 12px; margin-bottom: 10px">
                                <tbody>
                                <tr>
                                    <td class="text-muted">Hora inicio</td>
                                    <td class="text-bold text-right">@{{ formatearHora(clase.fecha_inicio) }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Hora fin</td>
                                    <td class="text-bold text-right">@{{ formatearHora(clase.fecha_fin) }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Hora actual</td>
                                    <td class="text-bold text-right text-primary">@{{ horaActualTexto }}</td>
                                </tr>
                                </tbody>
                            </table>
                            <p class="text-muted" style="margin-bottom: 4px; font-size: 12px">
                                Inicio:
                                <span v-if="clase.validacion_inicio_at" class="text-success">
                                    Registrada
                                    <span v-if="clase.validacion_inicio_en_ventana"> (en ventana)</span>
                                    <span v-else> (fuera de ventana)</span>
                                </span>
                                <span v-else>Pendiente</span>
                            </p>
                            <p class="text-muted" style="margin-bottom: 8px; font-size: 12px">
                                Fin:
                                <span v-if="clase.validacion_fin_at" class="text-success">
                                    Registrada
                                    <span v-if="clase.validacion_fin_en_ventana"> (en ventana)</span>
                                    <span v-else> (fuera de ventana)</span>
                                </span>
                                <span v-else>Pendiente</span>
                            </p>
                        </div>
                    </div>

                    <div class="alert alert-danger" v-if="mostrarAlertaSinInicio" style="margin-bottom: 12px">
                        <strong>No se registró la validación de inicio</strong> y el periodo de validación de fin está activo.
                    </div>

                    {{-- Ningún periodo activo: tema + botones lado a lado --}}
                    <div v-if="!focoValidacion">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="tema" class="control-label">Tema</label>
                                    <input type="text" class="form-control" id="tema" name="tema" v-model="clase.tema"
                                           style="border-color: #25476a"
                                           placeholder="Se registrará al validar inicio o fin">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 col-xs-6">
                                <button class="btn btn-info btn-block"
                                        @click="validar('inicio')"
                                        :disabled="!!clase.validacion_inicio_at">
                                    Validar inicio
                                </button>
                            </div>
                            <div class="col-md-6 col-xs-6">
                                <button class="btn btn-warning btn-block"
                                        @click="validar('fin')"
                                        :disabled="!!clase.validacion_fin_at">
                                    Validar fin
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- Periodo inicio activo: tema dentro del card resaltado --}}
                    <div v-if="focoValidacion === 'inicio'">
                        <div class="validacion-minicard validacion-minicard--info">
                            <p class="validacion-minicard__label">Validación de inicio</p>
                            <div class="form-group" style="margin-bottom: 10px">
                                <label for="tema" class="control-label">Tema</label>
                                <input type="text" class="form-control" id="tema" name="tema" v-model="clase.tema"
                                       style="border-color: #25476a"
                                       placeholder="Se registrará al validar inicio o fin">
                            </div>
                            <button class="btn btn-info btn-block"
                                    @click="validar('inicio')"
                                    :disabled="!!clase.validacion_inicio_at">
                                Validar inicio
                            </button>
                        </div>
                        <div class="validacion-minicard__secundario">
                            <button class="btn btn-warning btn-block"
                                    @click="validar('fin')"
                                    :disabled="!!clase.validacion_fin_at">
                                Validar fin
                            </button>
                        </div>
                    </div>

                    {{-- Periodo fin activo: tema dentro del card resaltado --}}
                    <div v-if="focoValidacion === 'fin'">
                        <div class="validacion-minicard validacion-minicard--warning">
                            <p class="validacion-minicard__label">Validación de fin</p>
                            <div class="form-group" style="margin-bottom: 10px">
                                <label for="tema" class="control-label">Tema</label>
                                <input type="text" class="form-control" id="tema" name="tema" v-model="clase.tema"
                                       style="border-color: #25476a"
                                       placeholder="Se registrará al validar inicio o fin">
                            </div>
                            <button class="btn btn-warning btn-block"
                                    @click="validar('fin')"
                                    :disabled="!!clase.validacion_fin_at">
                                Validar fin
                            </button>
                        </div>
                        <div class="validacion-minicard__secundario">
                            <button class="btn btn-info btn-block"
                                    @click="validar('inicio')"
                                    :disabled="!!clase.validacion_inicio_at">
                                Validar inicio
                            </button>
                        </div>
                    </div>

                    @if (user()->administrador())
                        <div class="row" style="margin-top: 14px">
                            <div class="col-md-12">
                                <label class="control-label" style="display:block; margin-bottom: 6px">
                                    Forzar foco (admin)
                                </label>
                                <label class="checkbox-inline">
                                    <input type="checkbox"
                                           :checked="focoOverride === 'inicio'"
                                           @click.prevent="forzarFoco('inicio')">
                                    Inicio activo
                                </label>
                                <label class="checkbox-inline">
                                    <input type="checkbox"
                                           :checked="focoOverride === 'nada'"
                                           @click.prevent="forzarFoco('nada')">
                                    Nada activo
                                </label>
                                <label class="checkbox-inline">
                                    <input type="checkbox"
                                           :checked="focoOverride === 'fin'"
                                           @click.prevent="forzarFoco('fin')">
                                    Fin activo
                                </label>
                            </div>
                        </div>
                    @endif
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
                                        Ausentes
                                    </td>
                                    <td><label class="label label-danger">@{{ inasistentes }}</label></td>
                                    <td> @{{ porcentaje(inasistentes,(asistentes+inasistentes))}}</td>
                                </tr>
                                <tr>
                                    <td>
                                        <button class="btn btn-xs btn-info btn-rounded" disabled>P</button>
                                        Presentes
                                    </td>
                                    <td><label class="label label-info"> @{{ asistentes }}</label></td>
                                    <td>@{{ porcentaje(asistentes,(asistentes+inasistentes))}}</td>
                                </tr>
                                <td>TOTAL</td>
                                <td>@{{inasistentes+asistentes}}</td>
                                <td>100%</td>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="modal_1" role="dialog" tabindex="-1">
            <div class="modal-dialog" style="z-index: 10000 !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        Validación de
                        <span v-if="tipo_validacion === 'inicio'">inicio</span>
                        <span v-else-if="tipo_validacion === 'fin'">fin</span>
                        <span v-else>registro</span>
                        de asistencia
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="contra" class="control-label">Password</label>
                                    <input type="password" class="form-control" id="contra" name="contra"
                                           v-model="contra">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div class="row">
                            <div class="col-md-12 text-center">
                                <button type="submit" class="btn btn-bordered-primary btn-rounded btn-hover-primary"
                                        @click="validado">
                                    Validar
                                </button>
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
                                                Ausentes
                                            </td>
                                            <td><label class="label label-danger">@{{ inasistentes }}</label></td>
                                            <td> @{{ porcentaje(inasistentes,(asistentes+inasistentes))}}</td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <button class="btn btn-xs btn-info btn-rounded" disabled>P</button>
                                                Presentes
                                            </td>
                                            <td><label class="label label-info"> @{{ asistentes }}</label></td>
                                            <td>@{{ porcentaje(asistentes,(asistentes+inasistentes))}}</td>
                                        </tr>
                                        <td>TOTAL</td>
                                        <td>@{{inasistentes+asistentes}}</td>
                                        <td>100%</td>
                                        </tbody>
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
@section('css')
    <style>
        td {
            vertical-align: middle !important;
        }

        .validacion-minicard {
            border-radius: 4px;
            padding: 12px;
            margin-bottom: 10px;
            border: 1px solid transparent;
        }

        .validacion-minicard--info {
            background: #d9edf7;
            border-color: #bce8f1;
        }

        .validacion-minicard--warning {
            background: #fcf8e3;
            border-color: #faebcc;
        }

        .validacion-minicard__label {
            margin: 0 0 8px;
            font-size: 12px;
            font-weight: 600;
            text-align: center;
        }

        .validacion-minicard--info .validacion-minicard__label {
            color: #31708f;
        }

        .validacion-minicard--warning .validacion-minicard__label {
            color: #8a6d3b;
        }

        .validacion-minicard__secundario {
            margin-top: 4px;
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
                clase: {
                    tema: '',
                    id: 0,
                    alumno: null,
                    fecha_inicio: null,
                    fecha_fin: null,
                    validacion_inicio_at: null,
                    validacion_inicio_en_ventana: null,
                    usuario_validador_inicio_id: null,
                    validacion_fin_at: null,
                    validacion_fin_en_ventana: null,
                    usuario_validador_fin_id: null
                },
                busqueda: '',
                contra: '',
                delegado: '',
                tipo_validacion: null,
                ahora: Date.now(),
                _relojVentana: null,
                focoOverride: null
            },
            ready: function () {
                var self = this;
                $("#panel").niftyOverlay();
                this.listarAlumnos();
                this._relojVentana = setInterval(function () {
                    self.ahora = Date.now();
                }, 1000);
            },
            methods: {
                formatearHora: function (fecha) {
                    var ms = this.parseFechaClase(fecha);
                    if (ms === null) {
                        return '--:-- --';
                    }
                    return this.formatearHora12(ms, false);
                },
                formatearHora12: function (ms, conSegundos) {
                    var d = new Date(ms);
                    var horas24 = d.getHours();
                    var ampm = horas24 >= 12 ? 'pm' : 'am';
                    var horas12 = horas24 % 12;
                    if (horas12 === 0) {
                        horas12 = 12;
                    }
                    var h = ('0' + horas12).slice(-2);
                    var m = ('0' + d.getMinutes()).slice(-2);
                    if (conSegundos) {
                        var s = ('0' + d.getSeconds()).slice(-2);
                        return h + ':' + m + ':' + s + ' ' + ampm;
                    }
                    return h + ':' + m + ' ' + ampm;
                },
                listarAlumnos: function () {
                    var ruta = $("#ruta_datos").val();
                    var self = this;
                    $("#panel").niftyOverlay('show');
                    this.$http.get(ruta, {
                        'curso_programado_id': '{{$curso_programado_id}}', 'tipo': '{{$tipo}}',
                        'curso_programado_type': '{{$curso_programado_type}}'
                    }).then(function (response) {
                        this.alumnos = response.data.alumnos;
                        this.aplicarClase(response.data.clase);
                        this.ahora = Date.now();
                        $("#panel").niftyOverlay('hide');
                        setTimeout(function () {
                            $('[data-toggle="tooltip"]').tooltip();
                            self.seleccionarDelegadoGuardado();
                        }, 10);
                    }).catch(function (response) {
                        $("#panel").niftyOverlay('hide');
                        setTimeout(function () {
                            $('[data-toggle="tooltip"]').tooltip();
                        }, 10);
                    })
                },
                aplicarClase: function (clase) {
                    this.clase.tema = clase.tema || '';
                    this.clase.id = clase.id;
                    this.clase.TipoHora = clase.TipoHora;
                    this.clase.alumno = clase.alumno;
                    this.clase.fecha_inicio = clase.fecha_inicio;
                    this.clase.fecha_fin = clase.fecha_fin;
                    this.clase.validacion_inicio_at = clase.validacion_inicio_at;
                    this.clase.validacion_inicio_en_ventana = clase.validacion_inicio_en_ventana;
                    this.clase.usuario_validador_inicio_id = clase.usuario_validador_inicio_id;
                    this.clase.validacion_fin_at = clase.validacion_fin_at;
                    this.clase.validacion_fin_en_ventana = clase.validacion_fin_en_ventana;
                    this.clase.usuario_validador_fin_id = clase.usuario_validador_fin_id;
                },
                parseFechaClase: function (fecha) {
                    if (!fecha) {
                        return null;
                    }
                    if (fecha instanceof Date) {
                        return fecha.getTime();
                    }
                    var texto = String(fecha).trim();
                    // SQL Server / Carbon: "YYYY-MM-DD HH:mm:ss(.fff)"
                    var normalizado = texto.indexOf('T') === -1
                        ? texto.replace(' ', 'T')
                        : texto;
                    var ms = Date.parse(normalizado);
                    return isNaN(ms) ? null : ms;
                },
                estaEnVentana: function (fechaRef) {
                    var ref = this.parseFechaClase(fechaRef);
                    if (ref === null) {
                        return false;
                    }
                    var holguraMs = 10 * 60 * 1000;
                    var ahora = this.ahora;
                    return ahora >= (ref - holguraMs) && ahora <= (ref + holguraMs);
                },
                forzarFoco: function (tipo) {
                    // Toggle exclusivo: volver a marcar el mismo lo desactiva (auto)
                    this.focoOverride = (this.focoOverride === tipo) ? null : tipo;
                },
                seleccionarDelegadoGuardado: function () {
                    if (!this.clase.alumno || !this.alumnos.length) {
                        return;
                    }
                    var codigo = this.clase.alumno;
                    for (var i = 0; i < this.alumnos.length; i++) {
                        if (this.alumnos[i].alumno && this.alumnos[i].alumno.codigo == codigo) {
                            this.delegado = this.alumnos[i].alumno;
                            break;
                        }
                    }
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
                validar: function (tipo) {
                    if (!this.clase.tema || !this.clase.tema.length) {
                        swal('Error', 'Debe ingresar el tema de la sesión', 'error');
                        return;
                    }
                    if (!this.delegado) {
                        swal('Error', 'Debe seleccionar un delegado', 'error');
                        return;
                    }
                    this.tipo_validacion = tipo;
                    this.contra = '';
                    $("#modal_1").modal('show');
                },
                validado: function () {
                    var self = this;
                    if (!this.tipo_validacion) {
                        return;
                    }
                    this.$http.patch('/asistencia/trabajador/{{$docente->Trabajador}}/clase/{{$clase_id}}', {
                        'tipo_validacion': this.tipo_validacion,
                        'tema': this.clase.tema,
                        'contra': this.contra,
                        'delegado': this.delegado.codigo
                    }).then(function (data) {
                        if (data.data.clase) {
                            self.aplicarClase(data.data.clase);
                            self.seleccionarDelegadoGuardado();
                        }
                        self.ahora = Date.now();
                        swal('Completado', data.data.message, 'success');
                    }).catch(function (data) {
                        var mensaje = (data.data && data.data.message) ? data.data.message : 'No se pudo validar';
                        swal('Error', mensaje, 'error');
                    });
                    $("#modal_1").modal('hide');
                    this.tipo_validacion = null;
                    this.contra = '';
                },
                porcentaje: function (a, b) {
                    return (a / b * 100).toFixed(2);
                }
            },

            computed: {
                horaActualTexto: function () {
                    return this.formatearHora12(this.ahora, false);
                },
                ventanaInicioActiva: function () {
                    this.ahora; // dependencia reactiva
                    return this.estaEnVentana(this.clase.fecha_inicio);
                },
                ventanaFinActiva: function () {
                    this.ahora;
                    return this.estaEnVentana(this.clase.fecha_fin);
                },
                // Si ambas ventanas coinciden (clase corta), prioriza inicio
                focoValidacion: function () {
                    if (this.focoOverride === 'inicio') {
                        return 'inicio';
                    }
                    if (this.focoOverride === 'nada') {
                        return null;
                    }
                    if (this.focoOverride === 'fin') {
                        return 'fin';
                    }
                    if (this.ventanaInicioActiva) {
                        return 'inicio';
                    }
                    if (this.ventanaFinActiva) {
                        return 'fin';
                    }
                    return null;
                },
                mostrarAlertaSinInicio: function () {
                    return this.focoValidacion === 'fin' && !this.clase.validacion_inicio_at;
                },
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