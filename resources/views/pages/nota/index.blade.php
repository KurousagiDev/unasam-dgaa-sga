@extends('layout.principal')
@section('pagetitle', 'Ingreso de notas')

{{--Cabecera--}}
@section('title')
    <h1 class="page-header text-overflow">Ingreso de notas</h1>
@endsection
@section('breadcrumb')
    <li><a href="{{url('/')}}">Inicio</a></li>
    <li><a href="{{route('nota.index')}}">Notas</a></li>
@endsection

{{--Content--}}
@section('content')
    <div class="row">
        <div class="panel panel-colorful-primary panel-primary" id="app">
            <div class="panel-heading">
                <h3 class="panel-title">Cursos</h3>
            </div>
            <div class="panel-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="semestres" class="control-label">Semestre: </label>
                            <select class="form-control" id="semestres" v-model="semestre"
                                    v-on:change="showCursos(semestre)">
                                @foreach($semestres as $key => $semestre)
                                    <option value="{{$semestre}}" {{$key == 0?'selected':''}}>{{$semestre}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <input type="hidden" id="cursos" value="{{$cursos}}">

                        <div class="list-group">
                            <a v-for="curso in cursos" class="list-group-item" href="#" v-on:click='showFormula(curso)'>
                                <span v-if="!curso.notas.length > 0" class="badge badge-danger">Faltan notas</span>
                                <span v-if="!curso.variables.length > 0"
                                      class="badge badge-warning">Falta fórmula</span>
                                <span v-if="curso.notas.length > 0" class="badge badge-success">Notas ingresadas</span>
                                @{{ curso.nombre_curso }} - Sección @{{ curso.seccion }}
                                <br>
                                @{{ curso.nombre_escuela }}
                            </a>
                        </div>
                    </div>

                    <div class="col-md-8" v-if="curso">
                        <div class="row">
                                <h4 class="panel-title">@{{curso.nombre_escuela}}
                                    <br>
                                    <small>@{{ curso.nombre_curso }}</small>
                                </h4>
                                <form action="{{route('nota.create')}}">
                                    <input type="hidden" v-model="curso.curso_programado_id" name="curso">
                                    <input type="hidden" v-model="semestre" name="semestre">
                                    <div class="col-md-12">
                                        <button type="submit"
                                                class="btn btn-success btn-labeled fa fa-edit">
                                            Ingresar notas
                                        </button>
                                        <a :href="'nota/' + curso.curso_programado_id"
                                           class="btn btn-mint btn-labeled fa fa-external-link">
                                            Ver registro
                                        </a>
                                    </div>

                                </form>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <table v-show="curso.notas.length > 0" width="100%"
                                       class="table table-striped table-hover table-bordered">
                                    <thead>
                                    <tr>
                                        <th class="25%">Alumno</th>
                                        <th class="text-center"
                                            v-for="variable in curso.variables">@{{ variable.variable }}</th>
                                        <th class="text-center">Promedio</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr v-for="grupo in curso.notas">
                                        <td>@{{ grupo.alumno.id }}</td>
                                        <td v-for="nota in grupo">@{{ nota.valor }}</td>
                                        <td></td>
                                    </tr>
                                    </tbody>
                                </table>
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

@endsection
@section('js')
    <script>
        new Vue({
            el: '#app',
            data: {
                cursos: [],
                semestre: '',
                curso: ''
            },
            ready: function () {
                this.cursos = JSON.parse($('#cursos').val());
            },
            methods: {
                showCursos: function (semestre) {
                    this.$http.get('/silabo', {
                        semestre: semestre
                    }).then(function (response) {
                        console.log(response.data);
                        this.cursos = response.data;
                    });
                },
                showFormula: function (curso) {
                    if (!curso.variables.length > 0) {
                        this.notify('warning', 'Cuidado', 'Falta ingresar la fórmula de este curso');
                        return;
                    }
                    this.curso = curso;
                }
            }
        });
    </script>
@endsection