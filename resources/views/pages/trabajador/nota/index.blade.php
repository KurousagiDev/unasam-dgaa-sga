@extends('layout.principal')
@section('pagetitle', 'Ingreso de notas')

{{--Cabecera--}}
@section('title')
    <h1 class="page-header text-overflow">Ingreso de notas - {{$trabajador->NombreCompleto}}</h1>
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
                                <option value="{{config('settings.semestre')}}" selected>{{config('settings.semestre')}}</option>
                                @foreach($semestres as $key => $semestre)
                                    @if(config('settings.semestre') != $semestre)
                                     <option value="{{$semestre}}">{{$semestre}}</option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">

                        <div class="list-group">
                            <a v-for="curso in cursos" class="list-group-item" href="#" v-on:click='showFormula(curso)'>
                                <span v-if="!curso.notas.length > 0 && curso.tiene_acta != 2"
                                      class="badge badge-danger">Faltan notas</span>
                                <span v-if="!curso.variables.length > 0 && curso.tiene_acta != 2"
                                      class="badge badge-warning">Falta fórmula</span>
                                <span v-if="curso.notas.length > 0 && curso.tiene_acta != 2"
                                      class="badge badge-success">Notas ingresadas</span>
                                <span v-if="curso.tiene_acta == 2" class="badge badge-mint">Validado</span>
                                @{{ curso.nombre_curso }} - Sección @{{ curso.seccion }}
                                <br>
                                @{{ curso.nombre_escuela }}
                            </a>
                        </div>
                    </div>
                    <hr>
                    <h4 class="text-danger">

                    </h4>

                    <div class="col-md-8" v-if="curso">
                        <div class="row">
                            <h4 class="panel-title">@{{curso.nombre_escuela}}
                                <br>
                                <small>@{{ curso.nombre_curso }}</small>
                            </h4>
                            <div class="col-md-12">
                                <a :href="'/nota/' + curso.curso_programado_id" target="_blank"
                                   class="btn btn-mint btn-labeled fa fa-external-link">
                                    Ver mi Preacta
                                </a>
                                <a :href="'/nota/' + curso.curso_programado_id + '/edit'" target="_blank"
                                   class="btn btn-info btn-labeled fa fa-external-link"
                                   v-if="curso.tiene_acta !=2">
                                    Ingresar notas
                                </a>
                                <a :href="'/sustitorio/' + curso.curso_programado_id + '/edit'" target="_blank"
                                   class="btn btn-primary btn-labeled fa fa-external-link"
                                   v-if="curso.tiene_acta != 2">
                                    Sustiturios y aplazados
                                </a>
                                <br>
                                <br>
                                <br>
                                <a :href="'/actas/' + curso.curso_programado_id + '/edit'" target="_blank"
                                   class="btn btn-success btn-labeled fa fa-check"
                                   v-if="curso.tiene_acta !=2">
                                    VALIDACIÓN DE ACTAS
                                </a>
                                @if(user()->administrador())
                                    <a :href="'/actas/' + curso.curso_programado_id + '/edit'" target="_blank"
                                       class="btn btn-success btn-labeled fa fa-check"
                                       v-if="curso.tiene_acta ==2">
                                        REVALIDACIÓN DE ACTAS - ADMINISTRADORES
                                    </a>
                                    <button @click="quitarValidacion(curso.acta.id)" target="_blank"
                                    class="btn btn-danger btn-labeled fa fa-remove"
                                    v-if="curso.tiene_acta == 2 && curso.acta">
                                    Quitar validación de actas
                                    </button>
                                @endif
                                <hr>
                                <div class="form-group">
                                    <p class="text-bold">
                                        ¿Al imprimir su Preacta aparecen los alumnos de ambas secciones?</p>
                                    <a :href="'/nota/' + curso.curso_programado_id + '/repair'"
                                       class="btn btn-warning btn-labeled fa fa-wrench">
                                        Reparar mi Preacta
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <input type="hidden" id="cursos" value="{{$cursos}}">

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
                semestre: '{{config('settings')->semestre}}',
                curso: ''
            },
            ready: function () {
                this.cursos = JSON.parse($('#cursos').val());
            },
            methods: {
                showCursos: function (semestre) {
                    this.$http.get('', {
                        semestre: semestre
                    }).then(function (response) {
                        // console.log(response.data);
                        this.cursos = response.data;
                    });
                },
                showFormula: function (curso) {
                    if (!curso.variables.length > 0) {
                        this.notify('warning', 'Cuidado', 'Falta ingresar la fórmula de este curso');
                        return;
                    }
                    this.curso = curso;
                },
                quitarValidacion: function (curso) {
                    this.$http.delete('/actas/' + curso).then(function (response) {
                        this.showCursos(this.semestre);
                    });
                }
            }
        });
    </script>
@endsection