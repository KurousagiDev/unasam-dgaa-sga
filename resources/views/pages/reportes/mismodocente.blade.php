@extends('layout.principal')

@section('content')
    <div class="row">
        <div class="panel panel-bordered-primary" id="app">
            <div class="panel-heading">
                <h3 class="panel-title">Reporte de Alumnos que llevan un curso con el mismo docente por tercera vez o
                    más</h3>
            </div>
            <div class="panel-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <input type="hidden" id="escuelas" value="{{$escuelas}}">
                            <label for="escuela" class="control-label">Escuela: </label>
                            <select class="form-control" id="escuela" v-model="escuela">
                                <option :value="escuela.id"
                                        v-for="(index, escuela) in escuelas | orderBy 'nombre'">@{{ escuela.nombre }}</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <label>&nbsp;</label><br>
                        <button class="btn btn-primary btn-labeled fa fa-search" v-on:click="getAlumnos()">Buscar
                        </button>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <table id="table_mismo_docente" class="table table-bordered table-striped table-condensed"
                               v-if="alumnos.length > 0" style="font-size: 11px">
                            <thead>
                            <tr>
                                <th>Código del alumno</th>
                                <th>Apellidos y Nombres</th>
                                <th>Código del curso</th>
                                <th>Curso</th>
                                <th>Docente</th>
                                <th>Veces</th>
                                <th width="20%">Ver</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr v-for="alumno in alumnos | orderBy 'nombres'">
                                <td>@{{ alumno.alumno_id }}</td>
                                <td>@{{ alumno.alumno }}</td>
                                <td>@{{ alumno.curso_id }}</td>
                                <td>@{{ alumno.curso }}</td>
                                <td>@{{ alumno.trabajador }}</td>
                                <td>@{{ alumno.veces }}</td>
                                <td>
                                    <div class="btn-group">
                                        <a :href="'/alumno/'+alumno.alumno_id+'/analisis_academico/2017-2'"
                                           class="btn btn-default btn-sm btn-hover-mint">Análisis académico</a>
                                        <button class="btn btn-default btn-sm btn-hover-mint dropdown-toggle dropdown-toggle-icon"
                                                data-toggle="dropdown" type="button" aria-expanded="false">
                                            <i class="dropdown-caret"></i>
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li><a :href="'/alumno/'+alumno.alumno_id+'/ficha'">Ficha
                                                    Socioeconómica</a></li>
                                            <li><a :href="'/alumno/'+alumno.alumno_id+'/notas/2016-1'">Boleta de
                                                    notas</a>
                                            </li>
                                            <li class="divider"></li>
                                            <li><a :href="'/alumno/'+alumno.alumno_id+'/matricula/create'">Pre
                                                    Matricula</a></li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                        <h3 class="text-danger" v-if="alumnos.length == 0 && consultado">No se encontraron datos para su
                            consulta</h3>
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
    </style>
@endsection
@section('js')

    <script>
        new Vue({
            el: '#app',
            data: {
                escuelas: [],
                alumnos: [],
                escuela: '',
                vez: 4,
                veces: [2, 3, 4],
                consultado: false
            },
            ready: function () {
                this.escuelas = JSON.parse($("#escuelas").val());
                $("#escuelas").remove();

                this.escuela = this.escuelas[0].id;
            },
            methods: {
                getAlumnos: function () {
                    $("#table_mismo_docente").DataTable().destroy();
                    this.$http.get('/mismodocente', {
                        escuela: this.escuela,
                        veces: this.vez
                    }).then(function (response) {
                        this.alumnos = response.data.alumnos;
                        this.consultado = true;
                        Vue.nextTick(function () {
                            $("#table_mismo_docente").DataTable();
                        });
                    });
                }
            }
        });
    </script>
    <script>
        $('#tercera').addClass('active');
    </script>
@endsection