@extends('layout.principal')
@section('pagetitle', 'Lista de matriculados')
@section('title')
    <h1 class="page-header text-overflow">Lista de matriculados - {{$curso->datoscurso->Nombre}}
        - {{$curso->Semestre}}<br>
    </h1>
@endsection
{{--Content--}}
@section('content')
    <div class="row" id="app">
        <div class="col-md-3">
            <div class="panel">
                <div class="panel-heading">
                    <h3 class="panel-title">Filtros</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="form-group" id="table_buttons_container"></div>
                    </div>
                </div>
            </div>

        </div>
        <div class="col-md-9">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <div class="panel-control">
                        <button class="btn btn-default" id="btn_alumnos"
                                data-target="#panel_alumnos" v-on:click="fetchAlumno()"
                                data-toggle="panel-overlay">
                            <i class="fa fa-rotate-right fa-fw"></i> Recargar
                        </button>
                        <a class="btn btn-primary btn-labeled fa fa-print" target="_blank"
                           href="">Imprimir</a>
                    </div>
                    <h3 class="panel-title">{{$curso->datoscurso->Nombre}}</h3>
                </div>
                <div class="panel-body" id="panel_alumnos">
                    <div class="row">
                        <div class="col-md-6">
                            <h4>Escuela:
                                <small>{{$escuela->nombre}}</small>
                            </h4>
                        </div>
                        <div class="col-md-6">
                            <h4>Docente:
                                <small></small>
                            </h4>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3">
                            <h4>Sección:
                                <small></small>
                            </h4>
                        </div>
                        <div class="col-md-3">
                            <h4>Grupo:
                                <small></small>
                            </h4>
                        </div>
                        <div class="col-md-3">
                            <h4>Semestre:
                                <small>{{$curso->Semestre}}</small>
                            </h4>
                        </div>
                    </div>
                    <div class="row">
                        <input type="hidden" id="curso" value="{{$curso_json}}">

                        <div class="col-md-12" v-if="alumnos.length > 0">
                            <table class="table table-bordered table-hover table-condensed" id="tabla_alumnos"
                                   style="width: 100%; font-size: 11px">
                                <thead class="bg-gray-dark">
                                <tr>
                                    <th width="5%">N°</th>
                                    <th>Código</th>
                                    <th>Alumno</th>
                                    <th width="15%">Sec</th>
                                    <th width="5%">Vez</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="(index, alumno) in alumnos" v-show="getSeleccionado(alumno)">
                                    <td>@{{ index + 1 }}</td>
                                    <td>@{{ alumno.codigo }}</td>
                                    <td>@{{ alumno.nombre }}</td>
                                    <td>
                                        <select class="form-control pad-no" v-model="alumno.seccion_seleccionada"
                                                v-on:change="cambiarGrupo(alumno)">
                                            <option :value="seccion.seccion+'-'+seccion.grupo"
                                                    :disabled="alumno.cargando"
                                                    v-for="seccion in secciones">
                                                @{{ seccion.seccion }} - @{{ seccion.grupo }}
                                            </option>
                                        </select>
                                    </td>
                                    <td v-if="!alumno.cargando">
                                        <span v-if="alumno.veces <= 1"
                                              class="label label-success">@{{ alumno.veces }}</span>
                                        <span v-if="alumno.veces == 2"
                                              class="label label-warning">@{{ alumno.veces }}</span>
                                        <span v-if="alumno.veces >= 3"
                                              class="label label-danger">@{{ alumno.veces }}</span>
                                    </td>
                                    <td v-else>
                                        <div class="cssload-loader">Cargando</div>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
{{--Custom Imports--}}
@section('css')
    <style>
        td {
            vertical-align: middle !important;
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
    <script>
        new Vue({
            el: "#app",
            data: {
                alumnos: [],
                secciones: [],
                seccion: 0,
                curso: {}
            },
            ready: function () {
                this.curso = JSON.parse($("#curso").val());
                $("#curso").remove();
                this.fetchAlumno();
            },
            methods: {
                fetchAlumno: function () {
                    var self = this;
                    $("#btn_alumnos").niftyOverlay();
                    $("#btn_alumnos").niftyOverlay('show');
                    $("#tabla_alumnos").DataTable().destroy();
                    this.$http.get('/api/escuela/' + this.curso.Escuela + '/cambio_grupos/' + this.curso.Semestre, {
                        curso: this.curso.Curso,
                        curricula: this.curso.Curricula,
                        seccion: this.curso.Seccion
                    }).then(function (response) {
                        this.alumnos = response.data.alumnos;
                        this.secciones = response.data.secciones;
                        Vue.nextTick(function () {
                            self.iniciarDataTable('#tabla_alumnos', '#table_buttons_container');
                        });
                        $("#btn_alumnos").niftyOverlay('hide');
                    }).catch(function (response) {
                        swal('Error', response.data.msg, 'error');
                        $("#btn_alumnos").niftyOverlay('hide');
                    });
                },
                getSeleccionado: function (alumno) {
                    if (this.solo_seccion) {
                        return true;
                    }
                    ;
                    return alumno.grupo == this.seccion;
                },
                cambiarGrupo: function (alumno) {
                    alumno.cargando = true;
                    this.$http.patch('/api/escuela/' + this.curso.Escuela + '/cambio_grupos/' + alumno.rendimiento, {
                        seccion: alumno.seccion_seleccionada
                    }).then(function (response) {
                        alumno.cargando = false;
                        alumno.seccion_seleccionada = response.data.seccion_seleccionada;
                    }).catch(function (response) {
                        this.notify('danger', 'Error', response.data.message);
                        alumno.cargando = false;
                        alumno.seccion_seleccionada = response.data.seccion_seleccionada ? response.data.seccion_seleccionada : '1-1';

                    });
                }
            },
            computed: {
                solo_seccion: function () {
                    return this.seccion == 0;
                }
            }
        });
    </script>
@endsection