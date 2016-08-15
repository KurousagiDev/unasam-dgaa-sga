@extends('layout.principal')
@section('pagetitle', 'Proyeccion de Matricula')

{{--Content--}}
@section('content')
    <div class="panel panel-bordered-primary panel-primary" id="app">
        <div class="panel-heading">
            <h3 class="panel-title">
                Registro de proyeccion de matricula
                <input type="hidden" id="cursos" value="{{$cursos}}">
            </h3>
        </div>
        <div class="panel-body">
            <div class="row">
                <div class="row">
                    <h4>Cursos</h4>
                </div>
                <table class="table table-bordered table-condensed">
                    <thead>
                    <tr>
                        <th>Código</th>
                        <th>Nombre</th>
                        <th>Ciclo</th>
                        <th>Tipo</th>
                        <th>PreMatriculados</th>
                        <th>Estimación</th>
                        <th>Registrar</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr v-for="curso in cursos">
                        <td>@{{ curso.Curso }}</td>
                        <td>@{{ curso.Nombre }}</td>
                        <td>@{{ curso.Ciclo }}</td>
                        <td>@{{ curso.TipoCurso }}</td>
                        <td>@{{ curso.prematriculados }}</td>
                        <td>@{{ curso.matriculados }}</td>
                        <td>
                            <div class="form-group">
                                <input type="text" class="form-control pad-no mar-no" v-model="curso.proyeccion" placeholder="">
                            </div>
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection
{{--Custom Imports--}}
@section('css')
    <link rel="stylesheet" href="{{asset('css/plugins/bootstrap-datepicker.css')}}">
@endsection
@section('js')
    <script src="{{asset('js/plugins/bootbox.js')}}"></script>
    <script>
        new Vue({
            el: "#app",
            data: {
                cursos: [],
                ciclos: [],
                ciclo: 1
            },
            ready: function () {
                var cursos = $("#cursos");

                this.cursos = JSON.parse(cursos.val());

                cursos.remove();
            }

        });
    </script>
@endsection