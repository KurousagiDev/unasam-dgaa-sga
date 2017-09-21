@extends('layout.principal')

{{--Titulo--}}
@section('pagetitle','Matricula ' . $semestre)

{{--Contenido--}}
@section('content')
    @if(guard()=='admin')
        <div class="row">
            <div class="col-md-10 col-md-offset-1">
                <div class="panel panel-bordered-primary" id="app">
                    <div class="panel-heading">
                        <h3 class="panel-title">
                            Cursos matriculados
                            <small>{{$semestre}}</small>
                            <input type="hidden" id="cursos" value="{{$cursos}}">
                        </h3>
                    </div>
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-12">
                                <table class="table table-bordered table-condensed" id="tabla_cursos">
                                    <thead>
                                    <tr>
                                        <th>Código</th>
                                        <th>Cur.</th>
                                        <th>Curso</th>
                                        <th>Ciclo</th>
                                        <th>Sección</th>
                                        <th>Grupo</th>
                                        <th>Fecha</th>
                                        @if(user()->administrador())
                                            <th>Usuario</th>
                                        @endif
                                        <th></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr v-for="curso in cursos">
                                        <td>@{{ curso.curso }}</td>
                                        <td>@{{ curso.curricula }}</td>
                                        <td>@{{ curso.nombre }}</td>
                                        <td>@{{ curso.ciclo }}</td>
                                        <td>@{{ curso.seccion }}</td>
                                        <td>@{{ curso.grupo }}</td>
                                        <td>@{{ curso.fecha_matricula }}</td>
                                        @if(user()->administrador())
                                            <td>@{{ curso.usuario }}</td>
                                        @endif

                                        <td>
                                            <button class="btn btn-hover-danger btn-xs btn-block"
                                                    v-on:click="eliminarMatricula(curso)">
                                                <i class="fa fa-remove"></i>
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
    @endif
@endsection

{{--Custom Imports--}}
@section('css')
    <link href='{{elixir('css/plugins/datatables.css')}}' rel="stylesheet">
@endsection
@section('js')
    <script src='{{elixir('js/plugins/datatables.js')}}'></script>
    <script>
        new Vue({
            el: "#app",
            data: {
                cursos: []
            },
            ready: function () {
                this.cursos = JSON.parse($("#cursos").val());
            },
            methods: {
                eliminarMatricula: function (curso) {
                    this.$http.delete('/alumno/{{$alumno->getId()}}/matricula/' + curso.rendimiento).then(function () {
                        this.cursos.$remove(curso);
                    }).catch(function () {
                        swal('Error', '', 'error');
                    });
                }
            }
        });
    </script>
@endsection