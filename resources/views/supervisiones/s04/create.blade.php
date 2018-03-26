@extends('layout.principal')
{{--Titulo--}}
@section('title')
    <h1 class="page-header text-overflow">Formato de supervisión S04
        <small>Formato de control de avance académico y asistencia a clases</small>
    </h1>
@endsection
{{--Contenido--}}
@section('content')
    <div class="row" id="app">
        <div class="col-md-4">
            <div class="panel panel-bordered-primary  panel-overlay-wrap">
                <div class="panel-overlay" v-if="!docente_modificable">
                    <div class="panel-overlay-content pad-all unselectable"><span
                                class="panel-overlay-icon text-dark"><i
                                    class="fa fa-wrench fa-spin fa-2x"></i></span><h4 class="panel-overlay-title">
                            No se puede modificar</h4>

                        <p>Esta programando una supervisión para este docente</p></div>
                </div>
                <div class="panel-heading">
                    <h3 class="panel-title">
                        Selección de docente
                        <input type="hidden" id="ruta_get_supervisiones"
                               value="{{route("api.supervision.escuela.s04.create", [$escuela])}}">
                    </h3>
                </div>
                <div class="panel-body ">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="docente" class="control-label">Docente: </label>
                                <select class="form-control" id="docente" v-model="trabajador" placeholder="Docente">
                                    <option value="0">Seleccione el docente...</option>
                                    @foreach($docentes as $key => $docente)
                                        <option value="{{$docente->id}}">
                                            {{utf8_encode($docente->nombres)}}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12" v-show="trabajador != 0">
                            <button class="btn btn-bordered-primary btn-hover-primary"
                                    v-on:click="seleccionarDocente()">Seleccionar docente
                            </button>
                        </div>
                    </div>
                </div>
                <div class="panel-heading">
                    <h3 class="panel-title">
                        Selección de supervisión
                    </h3>
                </div>
                <div class="panel-body">
                    <div class="alert alert-info" v-if="!consulta_realizada">
                        <div class="media-body">
                            <p class="alert-message">
                                Debe seleccionar un docente para poder escoger que supervisión realizar
                            </p>
                        </div>
                    </div>
                    <div class="row" v-else>
                        <div class="col-md-12">
                            <table class="table table-bordered table-condensed">
                                <thead>
                                <tr>
                                    <th>N°</th>
                                    <th>Estado</th>
                                    <th>Control</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="i in 4" :class="{'info': editando[i]}">
                                    <td class="text-center">0@{{ i+1 }}</td>
                                    <td class="text-center">
                                        <span class="label label-bordered-mint"
                                              v-if="docente.supervisiones[i+1]">Registrada</span>
                                        <span v-else class="label label-danger">Pendiente</span>
                                    </td>
                                    <td>
                                        <span v-if="docente.supervisiones[i+1]"></span>
                                        <button v-else v-on:click="realizarSupervision(i+1, docente)"
                                                class="btn btn-bordered-primary btn-hover-primary btn-rounded btn-sm">
                                            Realizar <i class="ti-arrow-right"></i>
                                        </button>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-8" {{--}}v-if="!docente_modificable"--}}>
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">
                        Realizar supervisión
                    </h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12">
                            <h3>Docente: <span class="text-normal">@{{ docente.datos.nombres }}</span></h3>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 col-xs-6">
                            <h4>Supervisión N°: <span
                                        class="text-normal">@{{ docente.supervision.numero_supervision  }}</span></h4>
                        </div>
                        <div class="col-md-3 col-xs-6">
                            <label for="semana_lectiva" class="control-label">Semana</label>
                            <select v-model="docente.supervision.semana" id="semana_lectiva" class="form-control">
                                <option v-for="i in 18" :value="i+1">@{{ i+1 }}</option>
                            </select>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-6 col-xs-12">
                            <label for="asignatura" class="control-label">Asignatura</label>
                            <select class="form-control" id="asignatura" v-model="docente.supervision.curso">
                                <option value="0">Seleccione un curso</option>
                                <option :value="curso" v-for="curso in docente.cursos">
                                    @{{ curso.curso }}, T(@{{ curso.seccion }})
                                </option>
                            </select>
                        </div>
                        <div class="col-md-3 col-xs-6">
                            <div class="form-group">
                                <label for="fecha" class="control-label">Fecha: </label>
                                <input type="date" class="form-control"
                                       style="line-height: 1"
                                       id="fecha" v-model="docente.supervision.fecha">
                            </div>
                        </div>
                        <div class="col-md-3 col-xs-6">
                            <div class="form-group">
                                <label for="hora" class="control-label">Hora: </label>
                                <input type="time" class="form-control"
                                       style="line-height: 1"
                                       id="fecha" v-model="docente.supervision.hora">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-group">
                                <label for="modalidad" class="control-label">Modalidad: </label>
                                <input type="radio" class="form-control labelauty" id="modalidad_no_integrado"
                                       name="modalidad"
                                       :disabled="'N' != docente.supervision.curso.tipo_integracion"
                                       v-model="docente.supervision.modalidad"
                                       value="N" data-labelauty="No integrado">
                                <input type="radio" class="form-control labelauty" id="modalidad_integrado_padre"
                                       name="modalidad" :disabled="'P' != docente.supervision.curso.tipo_integracion"
                                       v-model="docente.supervision.modalidad"
                                       value="P" data-labelauty="Padre">
                                <input type="radio" class="form-control labelauty" id="modalidad_integrado_hijo"
                                       name="modalidad" :disabled="'H' != docente.supervision.curso.tipo_integracion"
                                       v-model="docente.supervision.modalidad"
                                       value="H" data-labelauty="Hijo">
                                <input type="radio" class="form-control labelauty" id="modalidad_dirigido"
                                       name="modalidad"
                                       v-model="docente.supervision.modalidad"
                                       value="D" data-labelauty="Dirigido">
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="form-group">
                                <label for="clases_programadas" class="control-label">Clases programadas: </label>
                                <input type="radio" class="form-control labelauty" id="clases_programadas_teoria"
                                       name="clases_programadas"
                                       v-model="docente.supervision.tipo_clases_programadas"
                                       value="T" data-labelauty="Teoría">
                                <input type="radio" class="form-control labelauty" id="clases_programadas_practica"
                                       name="clases_programadas"
                                       v-model="docente.supervision.tipo_clases_programadas"
                                       value="P" data-labelauty="Práctica">
                                <input type="radio" class="form-control labelauty"
                                       id="clases_programadas_teoriapractica"
                                       name="clases_programadas"
                                       v-model="docente.supervision.tipo_clases_programadas"
                                       value="TP" data-labelauty="Teoria-Práctica">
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
    <style>
        input.labelauty + label {
            display: inline-block;
        }

        .control-label {
            font-weight: bold;
        }
    </style>
@endsection
@section('js')
    <script>
        new Vue({
            el: "#app",
            data: {
                trabajador: 0,
                consulta_realizada: false,
                docente_modificable: true,
                supervision: 0,
                docente: {
                    supervisiones: [],
                    cursos: [],
                    datos: {},
                    supervision: {
                        numero_supervision: 0,
                        semana: 1,
                        curso: 0,
                        fecha: '',
                        tipo_clases_programadas: 'TP',
                        modalidad: 'N'
                    }
                },
                editando: []
            },
            methods: {
                seleccionarDocente: function () {
                    this.$http.get($("#ruta_get_supervisiones").val(), {
                        docente: this.trabajador
                    }).then(function (response) {
                        this.docente.supervisiones = response.data.supervisiones;
                        this.docente.cursos = response.data.cursos;
                        this.docente.datos = response.data.trabajador;
                        this.consulta_realizada = true;
                    });
                },
                realizarSupervision: function (numero, docente) {
                    this.supervision = numero;

                    if (this.docente_modificable)
                        this.docente.supervision.numero_supervision = numero;

                    this.docente_modificable = false;
                }
            },
            watch: {
                'docente.supervision.curso': function () {
                    this.docente.supervision.modalidad = this.docente.supervision.curso.tipo_integracion;
                    this.docente.supervision.tipo_clases_programadas = this.docente.supervision.curso.tipo_hora;
                }
            }
        });
    </script>
@endsection
