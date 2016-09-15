@extends('print.layout')

@section('title', 'Comparación de resultados de matrícula - ' . $escuela->nombre)

@section('content')
    <div class="container" id="app">
        <div class="row">
            <div class="col-xs-12">
                <img src="{{ public_path() .'/images/logo_frase_md.png'}}"
                     style="float: left;"
                     width="350px" height="90px" alt="Unasam">
                <h4 class="text-center pull-right">Vicerrectorado académico <br>
                    <small> Oficina General de Estudios</small>
                </h4>
                <input type="hidden" id="cursos" value="{{$cursos}}">
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-xs-12">
                <h1>Alternativas docentes <br>
                    <small>Para alumnos que llevan un curso por tercera vez</small>
                </h1>
            </div>

        </div>
        <div class="row">
            <div class="col-xs-8">
                <h3>{{$escuela->nombre}}
                    <small>{{$escuela->facultad->nombre}}</small>
                </h3>
            </div>
            <div class="col-xs-4 pull-right" style="float: right;">
                <div class="text-right">
                    {{Carbon::now()}}
                    <br>
                    {{user()->getId()}}
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-4">
                <p>
                    <strong>Semestre: </strong>{{$semestre}}
                </p>
            </div>
            <div class="col-xs-4">

            </div>
        </div>

        <div class="row" style="page-break-inside: avoid">
            <h3></h3>
            <table class="table table-bordered table-condensed" id="table_proyeccion">
                <thead>
                <tr>
                    <th>Código</th>
                    <th>Nombre</th>
                    <th>Ciclo</th>
                    <th>Tipo</th>
                    <th>PreMatriculados</th>
                    <th>Estimación</th>
                    <th>Matriculados</th>
                </tr>
                </thead>
                <tbody>
                <tr v-for="curso in cursos">
                    <td width="10%">@{{ curso.Curso }}</td>
                    <td width="40%">@{{ curso.Nombre }}</td>
                    <td width="5%">@{{ curso.Ciclo }}</td>
                    <td width="5%">@{{ curso.TipoCurso }}</td>
                    <td width="10%"
                        :class="{'success': Math.abs(curso.prematriculados-curso.proyeccion) < Math.abs(curso.matriculados-curso.proyeccion) }">@{{ curso.prematriculados }}</td>
                    <td width="10%"
                        :class="{'success': Math.abs(curso.matriculados-curso.proyeccion) < Math.abs(curso.prematriculados-curso.proyeccion) }">@{{ curso.matriculados }}</td>
                    <td width="20%">
                        @{{ curso.proyeccion }}
                    </td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection
@section('js')

    <script>
        <?php include(public_path() . '/js/main.js');?>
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
            },
            methods: {

            }

        });
    </script>
@endsection
