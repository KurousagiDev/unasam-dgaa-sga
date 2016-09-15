@extends('print.layout')

@section('title', 'Comparación de resultados de matrícula - ' . $escuela->nombre)

@section('content')
    <div class="container" id="app">
        <input type="hidden" id="cursos" value="{{$cursos}}">
        <div v-for="cursos_chunk in cursos">
            <div class="row">
                <div class="col-xs-12">
                    <img src="{{ public_path() .'/images/logo_frase_md.png'}}"
                         style="float: left;"
                         width="350px" height="90px" alt="Unasam">
                    <h4 class="text-center pull-right">Vicerrectorado académico <br>
                        <small> Oficina General de Estudios</small>
                    </h4>

                </div>
            </div>
            <hr>
            <div class="row">
                <div class="col-xs-12">
                    <h1>Comparación de resultados de matrícula <br>
                        <small>Prematrícula y promedio de matriculados en ciclos anteriores</small>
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
                        <th>N°</th>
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
                    <tr v-for="curso in cursos_chunk | orderBy 'valor'" style="page-break-inside: avoid">
                        <td width="5%">@{{ $index + 1}}</td>
                        <td width="10%">@{{ curso.Curso }}</td>
                        <td width="35%">@{{ curso.Nombre }}</td>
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
                    <tr>
                        <td colspan="4"></td>
                        <td><strong>Total: </strong></td>
                        <td>@{{ countPrematriculados() }}</td>
                        <td>@{{ countMatriculados() }}</td>
                        <td>@{{ cursos.length }}</td>
                    </tr>
                    </tbody>
                </table>
            </div>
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
                countPrematriculados: function () {
                    cont = 0;
                    for (var i in this.cursos) {
                        var curso = this.cursos[i];
                        if (Math.abs(curso.prematriculados - curso.proyeccion) < Math.abs(curso.matriculados - curso.proyeccion)) {
                            cont++;
                        }
                    }

                    return cont;
                },
                countMatriculados: function () {
                    cont = 0;
                    for (var i in this.cursos) {
                        var curso = this.cursos[i];
                        if (Math.abs(curso.matriculados - curso.proyeccion) < Math.abs(curso.prematriculados - curso.proyeccion)) {
                            cont++;
                        }
                    }

                    return cont;
                },
            }

        });
    </script>
@endsection
