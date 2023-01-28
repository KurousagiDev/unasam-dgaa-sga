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
        <div class="col-md-8">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">
                        Realizar supervisión
                    </h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <input type="hidden" id="ruta_store"
                               value="{{route('supervision.departamento.s04.store', $departamento)}}">
                        <input type="hidden" id="ruta_create"
                               value="{{route('supervision.departamento.s04.create', $departamento->id)}}">
                        <div class="col-md-12">
                            <h3>Docente: <span class="text-normal">{{ $docente->NombreCompleto }}</span></h3>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3 col-xs-6">
                            <label for="semana_lectiva" class="control-label">Semana</label>
                            <select v-model="docente.supervision.semana" id="semana_lectiva" class="form-control">
                                <option v-for="i in 16" :value="i+1">@{{ i+1 }}</option>
                            </select>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-6 col-xs-12">
                            <label for="asignatura" class="control-label">Asignatura</label><br>
                            {{$curso->Nombre}}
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
                                       v-model="docente.supervision.modalidad"
                                       value="N" data-labelauty="No integrado">
                                <input type="radio" class="form-control labelauty" id="modalidad_integrado_padre"
                                       name="modalidad"
                                       v-model="docente.supervision.modalidad"
                                       value="P" data-labelauty="Padre">
                                <input type="radio" class="form-control labelauty" id="modalidad_integrado_hijo"
                                       name="modalidad"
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
                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-group">
                                <label for="tema" class="control-label">Tema: </label>
                                <input type="text" class="form-control" id="tema" name="tema"
                                       placeholder="Tema" v-model="docente.supervision.tema">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="corresponse" class="control-label">Corresponse a lo programado: </label><br>
                                <input type="radio" class="form-control labelauty" id="corresponse"
                                       name="corresponse"
                                       v-model="docente.supervision.tema_correcto"
                                       value="1" data-labelauty="Sí">
                                <input type="radio" class="form-control labelauty" id="corresponse1"
                                       name="corresponse"
                                       v-model="docente.supervision.tema_correcto"
                                       value="0" data-labelauty="No">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="matriculados" class="control-label">Matriculados: </label>
                                <input type="number" class="form-control" id="matriculados" name="matriculados"
                                       placeholder="Matriculados" v-model="docente.supervision.matriculados">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="asistentes" class="control-label">Asistentes: </label>
                                <input type="number" class="form-control" id="asistentes" name="asistentes"
                                       placeholder="Asistentes" v-model="docente.supervision.asistentes">
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-12">
                            <h4>Ocurrencias</h4>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-12">
                                    <input type="checkbox" class="form-control labelauty" id="docente_ubicado"
                                           name="ocurrencias" v-model="docente.supervision.docente_ubicado"
                                           data-labelauty="Docente NO ubicado|Docente ubicado"><br>
                                </div>
                            </div>
                            <div class="row" v-show="!docente.supervision.docente_ubicado">
                                <div class="col-md-12">
                                    <input type="checkbox" class="form-control labelauty"
                                           v-show="!docente.supervision.docente_ubicado" id="tiene_licencia"
                                           name="ocurrencias" v-model="docente.supervision.tiene_licencia"
                                           data-labelauty="NO tiene licencia|Tiene licencia"><br>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <input type="checkbox" class="form-control labelauty" id="horario_modificado"
                                           name="ocurrencias" v-model="docente.supervision.horario_modificado"
                                           data-labelauty="Horario NO modificado|Horario modificado"><br>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <input type="checkbox" class="form-control labelauty" id="docente_suplantado"
                                           name="ocurrencias" v-model="docente.supervision.docente_suplantado"
                                           data-labelauty="Docente NO suplantado|Docente suplantado"><br>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="observaciones" class="control-label">Observaciones</label>
                                <textarea name="observaciones" v-modei="docente.supervision.observaciones"
                                          class="form-control"
                                          id="observaciones" cols="30" rows="5"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="panel-footer">
                    <div class="row">
                        <div style="vertical-align: middle !important;" class="col-md-12 text-center">
                            <button class="btn btn-labeled btn-primary" @click="guardarSupervision">
                                <i class="btn-label pli-save"></i>Guardar supervisión</a>
                            </button>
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
                        fecha: '{{\Carbon\Carbon::now()->toDateString()}}',
                        hora: '{{\Carbon\Carbon::now()->format('H:i:s')}}',
                        tipo_clases_programadas: 'TP',
                        modalidad: 'N',
                        tema: '',
                        tema_correcto: 1,
                        matriculados: '{{$clase->sesion->curso_programado()->joinRendimientos()->count()}}',
                        asistentes: 0,
                        docente_ubicado: 1,
                        tiene_licencia: 0,
                        horario_modificado: 0,
                        docente_suplantado: 0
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
                },
                guardarSupervision: function () {
                    this.$http.post($("#ruta_store").val(), {
                        supervision: this.docente.supervision,
                        clase_id: '{{$clase->id}}'
                    }).then(function (response) {
                        swal('Correcto', 'Guardado correctamente', 'success');
                        setTimeout(function () {
                            window.location = $("#ruta_create").val();
                        }, 1000);
                    });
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
