@extends('layout.principal')
@section('pagetitle', 'Formulas')

{{--Cabecera--}}
@section('title')
    <h1 class="page-header text-overflow">Registrar nueva fórmula</h1>
@endsection
@section('breadcrumb')
    <li><a href="{{url('/')}}">Inicio</a></li>
@endsection

{{--Content--}}
@section('content')
    <div class="panel panel-bordered-primary panel-primary" id="app">
        <div class="panel-heading">
            <h3 class="panel-title">
                Fórmulas
            </h3>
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
                            <span v-if="!curso.formula" class="badge badge-danger">Falta fórmula</span>
                            <span v-if="curso.formula" class="badge badge-success">Correcto</span>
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
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <table class="table table-bordered">
                                <thead>
                                <tr>
                                    <td>Variable</td>
                                    <td>Descripción</td>
                                    <td>Peso</td>
                                    <td>Control</td>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="variable in variables">
                                    <td>
                                        <div class="form-group mar-no">
                                            <input type="text" class="form-control input-sm" v-model="variable.variable"
                                                   placeholder="Variable">
                                        </div>
                                    </td>
                                    <td>
                                        <div class="form-group mar-no">
                                            <input type="text" class="form-control  input-sm"
                                                   v-model="variable.descripcion"
                                                   placeholder="Descripcion">
                                        </div>
                                    </td>
                                    <td>
                                        <div class="form-group mar-no">
                                            <input type="number" class="form-control input-sm" v-model="variable.peso"
                                                   placeholder="Peso" min="0">
                                        </div>
                                    </td>
                                    <td>
                                        <button data-original-title="Eliminar" data-toggle="tooltip"
                                                v-on:click="destroy(variable)"
                                                class="add-tooltip btn btn-icon btn-default btn-hover-danger fa fa-remove">
                                        </button>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="row">

                        </div>
                        <div class="row">

                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <pre>@{{ $data  | json }}</pre>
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
                curso: '',
                variables: [
                    {variable: 'EP', descripcion: 'Examen parcial', peso: 2},
                    {variable: 'EF', descripcion: 'Examen final', peso: 2},
                    {variable: 'PP', descripcion: 'Promedio de prácticas', peso: 1},
                    {variable: 'PT', descripcion: 'Promedio de trabajos', peso: 1}
                ]
            },
            ready: function () {
                this.cursos = JSON.parse($('#cursos').val());
                for (var curso in this.cursos) {
                    if (this.tieneVariables(curso)) {
                        this.cursos[curso].variables = [
                            {variable: 'EP', descripcion: 'Examen parcial', peso: 2},
                            {variable: 'EF', descripcion: 'Examen final', peso: 2},
                            {variable: 'PP', descripcion: 'Promedio de prácticas', peso: 1},
                            {variable: 'PT', descripcion: 'Promedio de trabajos', peso: 1}
                        ]
                    }
                }
            },
            methods: {
                showCursos: function (semestre) {
                    this.$http.get('/silabo', {
                        semestre: semestre
                    }).then(function (response) {
                        console.log(response.data);
                        this.cursos = response.data;
                        for (var curso in this.cursos) {
                            if (this.tieneVariables(curso)) {
                                this.cursos[curso].variables = [
                                    {variable: 'EP', descripcion: 'Examen parcial', peso: 2},
                                    {variable: 'EF', descripcion: 'Examen final', peso: 2},
                                    {variable: 'PP', descripcion: 'Promedio de prácticas', peso: 1},
                                    {variable: 'PT', descripcion: 'Promedio de trabajos', peso: 1}
                                ]
                            }
                        }
                    });
                },
                showFormula: function (curso) {
                    this.curso = curso;
                    this.variables = curso.variables;
                },
                destroy: function (variable) {
                    this.variables.$remove(variable);
                    console.log(variable);
                },
                tieneVariables: function (curso) {
                    return !this.cursos[curso].variables || this.cursos[curso].variables.length == 0;
                }
            }
        });
    </script>
@endsection