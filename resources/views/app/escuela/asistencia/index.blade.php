@extends('layout.principal')
{{--Titulo--}}
@section('pagetitle','Reporte de asistencias por curso')
@section('title')
    <h1 class="page-header text-overflow">Reporte de asistencias por curso
    </h1>
@endsection
{{--Contenido--}}
@section('content')
    <div class="row" id="app">
        <div class="col-md-3 col-xs-12">
            <div class="panel">
                <div class="panel-heading">
                    <h3 class="panel-title">Filtros</h3>
                </div>
                <div class="panel-body" id="panel_filtros" data-target="#panel_filtros">
                    <div class="row">
                        <div class="col-md-12 col-sm-12">
                            <div class="form-group">
                                <label for="semestre" class="control-label">Semestre</label>
                                <select class="form-control" id="semestre" name="semestre" v-model="semestre">
                                    <option :value="semestre.Semestre"
                                            v-for="semestre in semestres">@{{semestre.Semestre}}</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 col-sm-12">
                            <div class="form-group">
                                <label for="tipo" class="control-label">Tipo de reporte</label>
                                <select class="form-control" id="tipo" name="tipo" v-model="tipo"
                                        v-on:change="cambiaSeleccion()">
                                    <option value="2">General</option>
                                    <option value="0">Por sección</option>
                                    <option value="1">Por grupo</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 col-sm-12">
                            <div class="form-group">
                                <label for="escuela" class="control-label">Escuela</label>
                                <select class="form-control" id="escuela" name="escuela" v-model="escuela">
                                    <option :value="escuela.id"
                                            v-for="escuela in escuelas">@{{escuela.nombre}}</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">

                        <div class="col-md-6">
                            <button type="submit" @click="buscarCursos()" class="
                       btn btn-primary pull-right btn-labeled fa fa-send">
                                Seleccionar
                            </button>
                        </div>
                        <div class="col-md-6">
                            <a type="submit" target="_blank"
                               :href="'/escuela/'+escuela+'/alumnos/'+semestre+'/edit?tipo='+tipo_selccionado"
                               class="btn btn-default bth-hover-mint pull-right btn-labeled fa fa-print">
                                Imprimir
                            </a>
                        </div>
                    </div>
                    <hr>

                    <div class="row">
                        <div class="col-md-12" id="table_buttons_container">

                        </div>
                    </div>

                </div>
            </div>
        </div>
        <div class="col-md-9 col-xs-12">
            <div class="panel panel-bordered-primary">
                <div class="panel-body" id="panel_alumnos" data-target="#panel_alumnos">

                    <table v-if="cursos.length > 0 " class="table" id="tabla_alumnos">
                        <thead>
                        <tr>
                            <th width="3%">N°</th>
                            <th>Código</th>
                            <th>Curso</th>
                            <th>Docente</th>
                            <th>Sección</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr v-for="(index, curso) in cursos">
                            <td>@{{ index + 1 }}</td>
                            <td>@{{curso.Curso}}</td>
                            <td><a class="btn-link" :href="'/asistencia/s03/'+curso.Curso+'?seccion='+curso.Seccion+'&curricula='+curso.Curricula+
                            '&escuela='+curso.Escuela+'&semestre='+curso.Semestre+'&tipo=App%5CCursoProgramado&trabajador='+curso.TrabajadorTeoria">@{{curso.datoscurso.Nombre}}</a></td>
                            <td>@{{curso.trabajador?curso.trabajador.NombreCompleto:'- No definido -'}}</td>
                            <td>@{{curso.Seccion}}</td>
                        </tr>
                        </tbody>
                    </table>
                    <div class="row" v-if="cursos.length == 0">
                        <div class="col-md-12">
                            <div class="alert alert-info">
                                Debe seleccionar una escuela y un semestre, y hacer click en
                                <strong>Seleccionar.</strong>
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
        .breadcrumb {
            padding: 0;
            margin: 0;
        }

        table {
            font-size: 11px !important;
        }
    </style>
@endsection
@section('js')
    <script>
        $('#escuela_encuesta_index').attr('class', 'active');

        new Vue({
            el: "#app",
            data: {
                escuelas: [],
                escuela: 0,
                semestres: [],
                semestre: '',
                tipo: 2,
                tipo_selccionado: 2,
                cursos: [],
                cargado: false
            },
            ready: function () {
                $("#panel_alumnos").niftyOverlay();

                $("#panel_filtros").niftyOverlay();
                this.cargarEscuelas("#panel_filtros");
                this.cargarSemestres();
            },
            methods: {
                cambiaSeleccion: function () {
                    this.cargado = false;
                },
                buscarCursos: function () {
                    var self = this;
                    $("#panel_alumnos").niftyOverlay('show');
                    $("#tabla_alumnos").DataTable().destroy();
                    this.$http.get('/escuela/' + this.escuela + '/asistencia/' + this.semestre).then(function (response) {
                        this.cursos = response.data;
                        Vue.nextTick(function () {
                            self.iniciarDataTable('#tabla_alumnos', '#table_buttons_container');
                        });

                        $("#panel_alumnos").niftyOverlay('hide');
                    }).catch(function (response) {
                        //    swal('Error', response.data, 'error');
                        $("#panel_alumnos").niftyOverlay('hide');
                    });
                },
                redondea: function (numero) {
                    return parseFloat(numero).toFixed(2);
                }
            }
        });
    </script>
@endsection
