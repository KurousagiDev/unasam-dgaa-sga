@extends('layout.principal')
@section('pagetitle', 'Lista de sílabos - ' . $alumno->NombreCompleto)

{{--Cabecera--}}
@section('title')
    <h1 class="page-header text-overflow">
        {{$alumno->NombreCompleto}}
    </h1>
@endsection
@section('breadcrumb')
    <li><a href="{{url('/')}}">Inicio</a></li>
@endsection

{{--Content--}}
@section('content')

    <div class="row">
        <div class="panel panel-bordered-primary" id="app">
            <div class="panel-heading">
                <h2 class="panel-title">Lista de sílabos por semestre</h2>
                <input type="hidden" id="semestres" value="{{$semestres}}">
            </div>
            <div class="panel-body">
                <div class="row">
                    <div class="col-md-6">
                        <h3>
                            Semestres:
                        </h3>
                        <table class="table table-bordered table-hover table-condensed" style="width: 100%">
                            <thead class="bg-gray-dark">
                            <tr>
                                <th>Semestre</th>
                                <th>Cursos</th>
                                <th>Control</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr v-for="(key, semestre) in semestres">
                                <td>@{{ key }}</td>
                                <td>@{{ semestre.length }}</td>
                                <td>
                                    <button v-if="key != '2016-1'" class="btn btn-labeled btn-xs btn-default btn-hover-mint fa fa-check"
                                            v-on:click="selectSemestre(semestre)">
                                        Seleccionar
                                    </button>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h3>
                            Cursos:
                        </h3>
                        <table class="table table-bordered table-hover table-condensed">
                            <thead class="bg-gray-dark">
                            <tr>
                                <th>Código</th>
                                <th>Curso</th>
                                <th>Control</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr v-for="(key, curso) in cursos">
                                <td>@{{ curso.datos_curso.Curso }}</td>
                                <td>@{{ curso.datos_curso.Nombre }}</td>
                                <td>
                                    <a v-if="!!curso.CursoProgramado.silabo_competencia && curso.CursoProgramado.silabo_competencia.validado"
                                       class="btn btn-labeled btn-xs btn-default btn-hover-mint fa fa-file-pdf-o"
                                       :href="'/trabajador/'+curso.CursoProgramado.Trabajador+'/silabo_competencias/'+curso.CursoProgramado.CursoProgramado">
                                        Ver sílabo
                                    </a>

                                    <a v-if="!!curso.silabo && !curso.CursoProgramado.silabo_competencia"
                                       class="btn btn-labeled btn-xs btn-default btn-hover-mint fa fa-file-pdf-o"
                                       :href="'/res/silabos/' + curso.silabo.slug + '.pdf'">

                                        Ver sílabo
                                    </a>

                                    <p class="pad-no mar-no" v-if="!curso.silabo && !curso.CursoProgramado.silabo_competencia"> - No encontrado -</p>
                                </td>
                            </tr>
                            </tbody>
                        </table>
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
            el: "#app",
            data: {
                semestres: [],
                cursos: []
            },
            ready: function () {
                var semestres = $("#semestres");
                this.semestres = JSON.parse(semestres.val());
                semestres.remove();
            },
            methods: {
                selectSemestre: function (semestre) {
                    this.cursos = semestre;
                }
            }
        });
    </script>
@endsection