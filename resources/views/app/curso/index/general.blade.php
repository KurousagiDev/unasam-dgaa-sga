@extends('layout.principal')
@section('content')
    <h1 class="page-header text-overflow">Cursos
        <small>Listado general del recurso</small>
    </h1>
    <div class="row" id="app">
        <div class="col-md-10 col-md-offset-1">
            <div class="panel panel-primary">
                <div class="panel-body">

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="curso" class="control-label">Curso</label>
                                <input type="text" class="form-control" id="curso" name="curso" v-model="curso"
                                       placeholder="Curso">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <label>&nbsp;</label><br>
                            <button @click.prevent="fetchCursos()"
                                    class="btn btn-default btn-hover-primary btn-labeled fa fa-search">Buscar
                            </button>
                        </div>
                    </div>
                    <hr>
                    <div class="table-responsive" id="table_div" style="font-size: 12px">
                        <table class="table table-condensed">
                            <thead>
                                <tr>
                                    <th>Escuela</th>
                                    <th>Curricula</th>
                                    <th>Semestre</th>
                                    <th>Codigo</th>
                                    <th>Curso</th>
                                    <th>Ciclo</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                            <tr v-for="curso in cursos">
                                <td>@{{ curso.nombre_escuela }}</td>
                                <td>@{{ curso.curricula }}</td>
                                <td>@{{ curso.semestre }}</td>
                                <td>@{{ curso.codigo }}</td>
                                <td>@{{ curso.nombre }}</td>
                                <td>@{{ curso.ciclo }}</td>
                                <td>
                                    <a :href="'/nota/'+curso.CursoProgramado" target="_blank" class="btn btn-xs btn-default btn-hover-mint">Seleccionar</a>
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
    <script src="{{asset('js/plugins/lodash.js')}}"></script>
    <script>
        new Vue({
            el: "#app",
            data: {
                cursos: [],
                curso: ''
            },
            methods: {
                fetchCursos: function () {
                    this.$http.get('/api/cursos', {
                        criterio: this.curso
                    }).then(function (response) {
                        this.cursos = response.data.cursos;
                    }).catch(function (response) {
                        swal('Error', response.data.msg, 'error');
                    })
                }
            }
        });
    </script>
@endsection

