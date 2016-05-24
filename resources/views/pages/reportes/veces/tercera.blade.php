@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Inicio</h1>
@endsection
@section('breadcrumb')

@endsection
@section('content')
    <div class="row">
        <div class="panel panel-primary panel-bordered-primary" id="app">
            <div class="panel-heading">
                <h3 class="panel-title">Alumnos matriculados por 3ra vez</h3>
            </div>
            <div class="panel-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <input type="hidden" id="escuelas" value="{{$escuelas}}">
                            <label for="escuela" class="control-label">Semestre: </label>
                            <select class="form-control" id="escuela" v-model="escuela"
                                    v-on:change="getAlumnos(escuela)">
                                <option value="@{{ escuela.id }}"
                                        v-for="(index, escuela) in escuelas">@{{ escuela.nombre }}</option>
                            </select>

                        </div>
                    </div>

                </div>
                <div class="row">
                    <div class="col-md-12">
                        <table class="table table-bordered table-striped" v-if="alumnos.length > 0">
                            <thead>
                            <tr>
                                <th>Código del alumno</th>
                                <th>Apellidos y Nombres</th>
                                <th>Código del curso</th>
                                <th>Curso</th>
                                <th>Veces</th>
                                <th>Ver</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr v-for="alumno in alumnos">
                                <td>@{{ alumno.alumno }}</td>
                                <td>@{{ alumno.nombres }}</td>
                                <td>@{{ alumno.codigo_curso }}</td>
                                <td>@{{ alumno.curso }}</td>
                                <td>@{{ alumno.veces }}</td>
                                <td>
                                    <a :href="'/alumno/'+alumno.alumno" class="btn btn-xs btn-labeled btn-mint fa fa-external-link">Ver datos</a>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script>
        new Vue({
            el: '#app',
            data: {
                escuelas: [],
                alumnos: []
            },
            ready: function () {
                this.escuelas = JSON.parse($("#escuelas").val());
                $("#escuelas").remove();
            },
            methods: {
                getAlumnos: function (escuela) {
                    this.$http.get('/terceravez', {
                        escuela: escuela
                    }).then(function (response) {
                        this.alumnos = response.data.alumnos
                    });
                }
            }
        });
    </script>
    <script>
        $('#tercera').addClass('active');
    </script>
@endsection