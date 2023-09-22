@extends('layout.principal')

{{--Titulo--}}
@section('title')
    <h1 class="page-header text-overflow">Retiro de materia - {{$semestre->Semestre}}</h1>
    <p class="text-light">{{$alumno->NombreCompleto}}</p>
@endsection
@section('pagetitle','Retiro de materia - ' . $semestre->Semestre)

{{--Contenido--}}
@section('content')
    @if(guard()=='admin')
        <div class="row">
            <div class="col-md-10 col-md-offset-1">
                <div class="panel panel-bordered-primary" id="app">
                    <div class="panel-heading">
                        <h3 class="panel-title">
                            Retiro de materia
                            <small>{{$semestre->Semestre}}</small>
                            <input type="hidden" id="cursos" value="{{$cursos}}">
                        </h3>
                    </div>
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-12">
                                <table class="table table-bordered table-condensed" id="tabla_cursos"
                                       style="font-size: 12px">
                                    <thead>
                                    <tr>
                                        <th>Código</th>
                                        <th>Cur.</th>
                                        <th>Curso</th>
                                        <th>Ciclo</th>
                                        <th>Vez</th>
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
                                        <td>@{{ curso.codigo }}</td>
                                        <td>@{{ curso.curricula }}</td>
                                        <td>@{{ curso.nombre }}</td>
                                        <td>@{{ curso.ciclo.romano }}</td>
                                        <td>@{{ curso.veces }}</td>
                                        <td>@{{ curso.seccion }}</td>
                                        <td>@{{ curso.grupo }}</td>
                                        <td>@{{ curso.fecha_creacion }}</td>
                                        @if(user()->administrador())
                                            <td>@{{ curso.usuario_creacion }}</td>
                                        @endif

                                        <td>
                                            <button class="btn btn-bordered-danger btn-hover-danger btn-xs"
                                                    v-on:click="eliminarMatricula(curso)">
                                                <i class="pli-remove-window"></i> Retirar materia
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
    @if(user()->administrador())
        <hr>
        <div class="row">
            <div class="col-md-12">
                <div class="panel panel-bordered-default">
                    <div class="panel-heading">
                        <h3 class="panel-title">Retiros realizados</h3>
                    </div>
                    <div class="panel-body">
                        <table class="table table-condensed">
                            <thead>
                            <tr>
                                <th>Curso</th>
                                <th>Semestre</th>
                                <th>Motivo</th>
                                <th>Usuario</th>
                                <!--th>Fecha</th-->
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($retiros as $retiro)
                                <tr>
                                    <td>{{$retiro->rendimiento?$retiro->rendimiento->curso->Nombre:'Id de Rendimiento NO existe en la table Rendimiento'}}</td>
                                    <td>{{$retiro->semestre}}</td>
                                    <td>{{$retiro->motivo}}</td>
                                    <td>{{$retiro->retirador_id}}</td>
                                </tr>
                            @endforeach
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
            },
            methods: {
                eliminarMatricula: function (curso) {
                    var self = this;
                    swal({
                            title: "Retiro de materias",
                            text: "¿Está seguro de que desea retirar al estudiante esta materia? Esta operación NO puede ser revertida y solo puede ejecutarse una vez.",
                            type: "warning",
                            showCancelButton: true,
                            closeOnConfirm: false,
                            cancelButtonText: 'Cancelar',
                            confirmButtonText: 'Sí, retirar',
                            showLoaderOnConfirm: true
                        }, function () {
                            self.$http.delete('/api/alumno/{{$alumno->getId()}}/matricula/' + curso.rendimiento_id).then(function (response) {
                                this.cursos.$remove(curso);
                                swal('Completado', response.data.msg, 'success');
                            }).catch(function (response) {
                                swal('Error', response.data.msg, 'error');
                            });
                        }
                    );

                }
            }
        });
    </script>
@endsection