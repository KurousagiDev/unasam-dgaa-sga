@extends('layout.principal')
{{-- Titulo --}}
@section('title')
    <h1 class="page-header text-overflow">Formato de supervisión S05</h1>
    <p class="text-light">Registro del monitoreo del desempéño docente en una sesión de clase</p>
@endsection
{{-- Contenido --}}
@section('content')
    <div class="row" id="app">
        <div class="col-md-12 col-xs-12">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <div class="panel-control">
                        <span class="label label-info">Tipo: {{ $clase->sesion->tipo_sesion }}</span>
                        <span class="label label-success">Semana: {{ $clase->numero_semana }}</span>
                        <span class="label label-danger">Sesión: {{ $clase->sesion->numero_sesion }}</span>
                    </div>
                    <h3 class="panel-title">{{ $curso->Nombre }}</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <input type="hidden" id="ruta_store"
                               value="{{ route('supervision.departamento.s05.store', $departamento) }}">
                        <input type="hidden" id="ruta_create"
                               value="{{ route('supervision.departamento.s05.create', $departamento->id) }}">
                        <div class="col-xs-12">
                            <h5>{{ $curso->escuela->nombre }}</h5>
                        </div>
                        <div class="col-xs-12">
                            <p>
                                {{ $docente->NombreCompleto }}
                            </p>
                        </div>
                    </div>
                    <hr>
                    <div class="row mar-top">
                        <div class="col-md-12 col-xs-12">
                            <div class="form-group">
                                <label for="semana_lectiva" class="control-label">Nombre del monitor</label>
                                <input type="text" class="form-control" name="nombre_monitor" v-model="docente.supervision.nombre_monitor">
                            </div>
                        </div>
                    </div>
                    <div class="row">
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
                                <label for="tema" class="control-label">Tema: </label>
                                <input type="text" class="form-control" id="tema" name="tema"
                                       placeholder="Tema" v-model="docente.supervision.tema">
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
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="observaciones" class="control-label">Observaciones</label>
                                <textarea name="observaciones" v-model="docente.supervision.observaciones"
                                          class="form-control"
                                          id="observaciones" cols="30" rows="5"></textarea>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-xs-12">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th class="text-center">N°</th>
                                        <th>Item</th>
                                        <th class="text-center">Alternativas</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(index, pregunta) in preguntas">
                                        <td class="text-center">@{{ index + 1 }}</td>
                                        <td>@{{ pregunta.descripcion }}</td>
                                        <td class="text-center">
                                            <div class="btn-group">
                                                <label v-for="alternativa in pregunta.alternativas"
                                                       class="mar-no form-radio btn btn-default" :class="alternativa.letra">
                                                    <input type="radio" :name="'pregunta' + pregunta.id" :value="alternativa.id"
                                                           v-model="pregunta.alternativa_id">
                                                    @{{ alternativa.descripcion }}
                                                </label>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <input type="hidden" id="preguntas" value="{{ $preguntas }}">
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
{{-- Custom Imports --}}
@section('css')
    <style>
        input.labelauty+label {
            display: inline-block;
        }

        .control-label {
            font-weight: bold;
        }

        td,
        th {
            vertical-align: middle !important;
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
                preguntas: [],
                docente: {
                    supervisiones: [],
                    cursos: [],
                    datos: {},
                    supervision: {
                        numero_supervision: 0,
                        semana: 1,
                        fecha: '{{ \Carbon\Carbon::now()->toDateString() }}',
                        hora: '{{ \Carbon\Carbon::now()->format('H:i:s') }}',
                        tipo_clases_programadas: 'TP',
                        modalidad: 'N',
                        tema: '',
                        matriculados: '{{ $clase->sesion->curso_programado()->joinRendimientos()->count() }}',
                        asistentes: 0,
                        nombre_monitor: ''
                    }
                },
                editando: []
            },
            created() {
                this.preguntas = JSON.parse($("#preguntas").val());
            },
            methods: {
                seleccionarDocente: function() {
                    this.$http.get($("#ruta_get_supervisiones").val(), {
                        docente: this.trabajador
                    }).then(function(response) {
                        this.docente.supervisiones = response.data.supervisiones;
                        this.docente.cursos = response.data.cursos;
                        this.docente.datos = response.data.trabajador;
                        this.consulta_realizada = true;
                    });
                },
                realizarSupervision: function(numero, docente) {
                    this.supervision = numero;

                    if (this.docente_modificable)
                        this.docente.supervision.numero_supervision = numero;

                    this.docente_modificable = false;
                },
                guardarSupervision: function() {
                    this.$http.post($("#ruta_store").val(), {
                        supervision: this.docente.supervision,
                        clase_id: '{{ $clase->id }}',
                        preguntas: this.preguntas
                    }).then(function(response) {
                        swal('Correcto', 'Guardado correctamente', 'success');
                        setTimeout(function() {
                            window.location = $("#ruta_create").val();
                        }, 1000);
                    });
                }
            },
            watch: {
                'docente.supervision.curso': function() {
                    this.docente.supervision.modalidad = this.docente.supervision.curso.tipo_integracion;
                    this.docente.supervision.tipo_clases_programadas = this.docente.supervision.curso.tipo_hora;
                }
            }
        });
    </script>
@endsection
