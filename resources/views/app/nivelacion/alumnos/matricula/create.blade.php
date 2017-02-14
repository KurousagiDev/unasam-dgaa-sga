@extends('layout.principal')

{{--Titulo--}}
@section('pagetitle','Matricula')

@section('title')
    <h1 class="page-header text-overflow">Matrícula</h1>
@endsection

{{--Contenido--}}
@section('content')
    <div class="row" id="app">
        <div class="col-md-8">
            <div class="panel panel-{{$alumno->Activo?'bordered-primary':'danger panel-overlay-wrap'}} ">
                @unless ($alumno->Activo)
                    <div class="panel-overlay">
                        <div class="panel-overlay-content pad-all unselectable">
                            <span class="panel-overlay-icon text-dark">
                                <i class="fa fa-remove fa-2x"></i>
                            </span>
                            <h4 class="panel-overlay-title">{{$alumno->razon_desactivado}}</h4>

                            <p>Matricula Desactivada
                            </p>
                        </div>
                    </div>
                @endunless

                <div class="panel-heading">
                    <h3 class="panel-title">{{$alumno->Activo?'Matricula - '.$alumno->NombreCompleto:'Matricula Deshabilitada'}}
                        <small>{{$alumno->Activo?'':'El alumno se encuentra inactivo'}}</small>
                    </h3>
                </div>
                <div class="collapse-in panel-overlay-wrap">
                    <div class="panel-body">
                        <div class="row">
                            @if($alumno->Activo)
                                <input type="hidden" value="{{$cursos}}" id="cursos">
                            @endif
                            @if (user()->administrador())
                                @if ($alumno->Activo)
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            {{--<label class="control-label">Semestre:</label>
                                            <select v-model="semestre" class="form-control">
                                                <option v-for="semestre in semestres"
                                                        selected>@{{ semestre.Semestre }}</option>
                                            </select>--}}
                                        </div>
                                    </div>
                                    <div class="col-md-6">

                                    </div>
                                @endif
                            @endif
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-4 col-sm-6 col-xs-8">
                                <p>
                                    <span class="text-bold"> Total de Creditos Matriculados:</span> @{{creditosMatriculados}}
                                </p>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <div class="col-md-12">
                                <div id="cursos-general" class="tab-pane fade active in">
                                    <h4 class="text-thin">Cursos</h4>
                                    <table id="matricula"
                                           class="table table-bordered table-condensed table-hover"
                                           style="width: 100%">
                                        <thead>
                                        <tr>
                                            <th>Estado</th>
                                            <th>Curso</th>
                                            <th>Ciclo</th>
                                            <th class="hidden-xs">Créditos</th>
                                            <th class="hidden-xs">Tipo</th>
                                            <th class="hidden-xs">Vez</th>
                                            <th>Control</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr v-for="curso in cursos | orderBy ciclo"
                                            v-if="curso.ciclo <= {{$ciclo_maximo}}">
                                            <td>
                                                <span v-if="curso.estoyMatriculado == 1" class="label label-success">Matriculado</span>
                                            </td>
                                            <td>@{{ curso.nombre }}</td>
                                            <td>@{{ curso.ciclito }}</td>
                                            <td>@{{ curso.numerocreditos }}</td>
                                            <td>@{{ curso.tipocurso }}</td>
                                            <td>@{{ curso.veces }}</td>
                                            <td>
                                                <button v-if="curso.estoyMatriculado == 1"
                                                        @click.prevent="quitarMatricula(curso)"
                                                        class="btn btn-danger btn-xs">
                                                    Quitar
                                                </button>
                                                <button v-else @click.prevent="agregaMatricula(curso)"
                                                        v-if="!cursosMatriculados"
                                                        class="btn btn-success btn-xs">
                                                    Inscribirse
                                                </button>
                                            </td>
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
        <div class="col-md-4">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">Controles</h3>
                </div>
                <div class="panel-body">
                    @if (guard()=='admin')
                        <button class="btn btn-dark btn-labeled fa fa-adn hidden-print"
                                v-on:click="verificar(alumno)">
                            Verificar Matrícula
                        </button>
                    @endif
                    <a target="_blank" class="btn btn-mint btn-labeled fa fa-rebel hidden-print mar-all"
                       href="{{route('alumno.rci.show',$alumno)}}">RCI</a>
                    <a target="_blank" class="btn btn-mint btn-labeled fa fa-angellist hidden-print"
                       href="{{route('nivelacion.alumno.matricula.show',[$alumno, '2017-0'])}}">Ficha de
                        Matricula</a>
                    <hr>
                    <div class="row">
                        <label class="control-label">Tipo:
                            <p v-if="tipoMatricula == 'T'" class="text-danger">Recuerde que quitar
                                la
                                validación puede causar inconsistencias en el horario del alumno
                            </p>
                        </label><br>
                        <label class="form-radio form-icon btn btn-labeled btn-purple form-text active">
                            <input type="radio" v-model="tipoMatricula" name="tipoMatricula"
                                   value="P"
                                   checked="">
                            Normal
                        </label>
                        <label class="form-radio form-icon btn btn-labeled btn-purple form-text">
                            <input type="radio" v-model="tipoMatricula" name="tipoMatricula"
                                   value="T">
                            Quitar validación
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

{{--Custom Imports--}}
@section('css')
    <link href='{{elixir('css/plugins/datatables.css')}}' rel="stylesheet">
@endsection
@section('js')
    <script src='{{asset('js/plugins/lodash.js')}}'></script>
    <script>
        new Vue({
            el: "#app",
            data: {
                cursos: []
            },
            ready: function () {
                var cursos = $("#cursos");
                this.cursos = JSON.parse(cursos.val());
                cursos.remove();
            },
            methods: {
                agregaMatricula: function (curso) {
                    this.$http.post('.', {
                        curso: curso.curso,
                        escuela: curso.escuela,
                        curricula: curso.curricula,
                        veces: curso.veces
                    }).then(function () {
                        swal('Completado', 'Agregado', 'success');
                        curso.estoyMatriculado = 1;
                    }).catch(function () {
                        swal('Error', '', 'error');
                    });
                },
                quitarMatricula: function (curso) {
                    this.$http.delete('./' + curso.rendimiento).then(function () {
                        swal('Completado', 'Eliminado', 'success');
                        curso.estoyMatriculado = 0;
                    }).catch(function () {
                        swal('Error', '', 'error');
                    });
                }
            },
            computed: {
                cursosMatriculados: function () {
                    return _.countBy(this.cursos, function (curso) {
                                return curso.estoyMatriculado == 1;
                            }).true == 2;
                }
            }
        })
    </script>
@endsection