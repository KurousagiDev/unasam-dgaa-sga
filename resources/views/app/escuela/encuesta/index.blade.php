@extends('layout.principal')
{{--Titulo--}}
@section('pagetitle','Reporte de encuestas por alumno')
@section('title')
    <h1 class="page-header text-overflow">Reporte de encuestas por alumno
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


                        <div class="col-md-12">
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

                        <div class="col-md-12">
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

                        <div class="col-md-12">
                            <button type="submit" @click="buscarCursos()" class="
                        btn btn-primary pull-right btn-labeled fa fa-send">
                            Seleccionar
                            </button>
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
                <div class="panel-body" id="panel_cursos" data-target="#panel_cursos">
                    <table v-if="cursos.length > 0" class="table" id="tabla_cursos">
                        <thead>
                        <tr>
                            <th width="3%">N°</th>
                            <th>Cur.</th>
                            <th width="3%">Ci.</th>
                            <th>Curso</th>
                            <th>Nombre</th>
                            <th width="3%">Sec.</th>
                            <th>Docente</th>
                            <th width="3%">Mat.</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr v-for="(index, curso) in cursos">
                            <td>@{{ index + 1 }}</td>
                            <td>@{{ curso.curricula }}</td>
                            <td>@{{ curso.ciclo }}</td>
                            <td>
                                @{{ curso.curso }}
                            </td>
                            <td>
                                <a class="text-purple" :href="'/escuela/'+ curso.escuela + '/encuesta/'+ curso.CursoProgramado">
                                    @{{ curso.nombre }}
                                </a>
                            </td>
                            <td>@{{ curso.seccion }}</td>
                            <td>@{{ curso.docente }}</td>
                            <td>@{{ curso.matriculados }}</td>
                        </tr>
                        </tbody>
                    </table>
                    <div class="row" v-else>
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
    <script src="{{asset('js/plugins/echarts/dist/echarts-all-english-v2.js')}}"></script>
    <script>
        $('#escuela_encuesta_index').attr('class', 'active');

        new Vue({
            el: "#app",
            data: {
                escuelas: [],
                escuela: 0,
                semestres: [],
                semestre: '',
                cursos: []
            },
            ready: function () {
                $("#panel_filtros").niftyOverlay();
                $("#panel_cursos").niftyOverlay();

                this.cargarEscuelas("#panel_filtros");
                this.cargarSemestres();
            },
            methods: {
                buscarCursos: function () {
                    var self = this;
                    $("#panel_cursos").niftyOverlay('show');
                    $("#tabla_cursos").DataTable().destroy();
                    this.$http.get('/api/escuela/' + this.escuela + '/encuesta', {
                        semestre: this.semestre
                    }).then(function (response) {
                        this.cursos = response.data.cursos;
                        Vue.nextTick(function(){
                            self.iniciarDataTable('#tabla_cursos','#table_buttons_container');
                        });
                        $("#panel_cursos").niftyOverlay('hide');
                    }).catch(function (response) {
                        swal('Error', response.data, 'error');
                        $("#panel_cursos").niftyOverlay('hide');
                    });
                }
            }
        });
    </script>
@endsection
