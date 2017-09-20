@extends('layout.principal')

{{--Titulo--}}
@section('pagetitle','Matricula ' . $semestre)

{{--Contenido--}}
@section('content')
    @if(guard()=='admin')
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
                        <table class="table table-bordered table-condensed">
                            <thead>
                            <tr>
                                <th>Código</th>
                                <th>Cur.</th>
                                <th>Curso</th>
                                <th>Sección</th>
                                <th>Grupo</th>
                                <th>Fecha</th>
                                <th>Usuario</th>
                                <th></th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr v-for="curso in cursos">
                                <td>@{{ curso.curso }}</td>
                                <td>@{{ curso.curricula }}</td>
                                <td>@{{ curso.nombre }}</td>
                                <td>@{{ curso.seccion }}</td>
                                <td>@{{ curso.grupos }}</td>
                                <td>@{{ curso.fecha_matricula }}</td>
                                <td>@{{ curso.usuario }}</td>
                                <td>
                                    <button class="btn btn-hover-danger btn-xs">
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
            }
        });
    </script>
@endsection