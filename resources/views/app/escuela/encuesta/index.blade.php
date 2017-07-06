@extends('layout.principal')
{{--Titulo--}}
@section('title')
    <h1 class="page-header text-overflow">Reporte de encuestas por alumno
    </h1>
@endsection
{{--Contenido--}}
@section('content')
    <div class="row" id="app">
        <div class="col-md-3 col-xs-12">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">Filtros</h3>
                </div>
                <div class="panel-body" id="panel_filtros" data-target="#panel_filtros">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="semestre" class="control-label">Semestre</label>
                            <select class="form-control" id="semestre" name="semestre" v-model="semestre">
                                <option :value="semestre.Semestre"
                                        v-for="semestre in semestres">@{{semestre.Semestre}}</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="escuela" class="control-label">Escuela</label>
                            <select class="form-control" id="escuela" name="escuela" v-model="escuela">
                                <option :value="escuela.escuela_id"
                                        v-for="escuela in escuelas">@{{escuela.nombre}}</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <button type="submit" @click="buscarCursos()" class="btn btn-primary pull-right btn-labeled fa fa-send">
                            Seleccionar
                        </button>
                    </div>
                    <hr>
                </div>
            </div>
        </div>
        <div class="col-md-9 col-xs-12" id="panel_cursos" data-target="#panel_cursos" v-show="cursos.length > 0">
            <div class="panel">
                <div class="panel-body">
                    <table class="table" id="tabla_cursos">
                        <thead>
                        <tr>
                            <th>N°</th>
                            <th>Currícula</th>
                            <th>Ciclo</th>
                            <th>Curso</th>
                            <th>Nombre</th>
                            <th>Sección</th>
                            <th>Docente</th>
                            <th>Matriculados</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr v-for="(index, curso) in cursos">
                            <td>@{{ index + 1 }}</td>
                            <td>@{{ curso.curricula }}</td>
                            <td>@{{ curso.ciclo }}</td>
                            <td>@{{ curso.curso }}</td>
                            <td>@{{ curso.nombre }}</td>
                            <td>@{{ curso.seccion }}</td>
                            <td>@{{ curso.docente }}</td>
                            <td>@{{ curso.matriculados }}</td>
                        </tr>
                        </tbody>
                    </table>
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

                $("#panel_filtros").niftyOverlay('show');
                this.$http.get('/api/escuela').then(function (response) {
                    this.escuelas = response.data.escuelas;
                    this.escuela = response.data.escuela;
                    $("#panel_filtros").niftyOverlay('hide');
                }).catch(function (response) {
                    swal('Error', response.data, 'error');
                    $("#panel_filtros").niftyOverlay('hide');
                });
                this.$http.get('/api/semestres').then(function (response) {
                    this.semestres = response.data.semestres;
                    this.semestre = response.data.semestre_activo;
                    $("#panel_filtros").niftyOverlay('hide');
                }).catch(function (response) {
                    swal('Error', response.data, 'error');
                    $("#panel_filtros").niftyOverlay('hide');
                });
            },
            methods: {
                buscarCursos: function(){
                    $("#panel_cursos").niftyOverlay('show');

                    this.$http.get('/escuela/'+this.escuela+'/encuesta',{
                        semestre: this.semestre
                    }).then(function (response) {
                        this.cursos = response.data.cursos;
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
