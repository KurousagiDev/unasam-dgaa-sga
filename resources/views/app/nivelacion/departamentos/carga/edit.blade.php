@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Registro de precarga docente
    </h1>
@endsection
@section('content')

    <div class="col-md-12">
        <div class="panel panel-bordered-primary" id="app">
            <div class="panel-body">
                <div class="row">
                    <div class="col-md-12">
                        <h4>Listado de cursos qe pueden ser propuestos como precarga</h4>
                        <input type="hidden" value="{{$cursos}}" id="cursos">
                        <table class="table table-hover table-condensed" id="table_teoria"
                               style="width: 100%; font-size: 11px">
                            <thead>
                            <tr>
                                <th>Escuela</th>
                                <th>Código</th>
                                <th>Curricula</th>
                                <th>Curso</th>
                                <th>Ciclo</th>
                                <th>H. Teoria</th>
                                <th>H. Práctica</th>
                                <th>Semestre</th>
                                <th></th>
                                <th></th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr v-for="curso in cursos">
                                <td>@{{curso.nombre_escuela}}</td>
                                <td>@{{curso.curso}}</td>
                                <td>@{{curso.curricula}}</td>
                                <td>@{{curso.nombre_curso}}</td>
                                <td>@{{curso.ciclo}}</td>
                                <td>@{{curso.horas_teoria}}</td>
                                <td>@{{curso.horas_practica}}</td>
                                <td>
                                    <span class="label label-success" v-if="curso.semestre">@{{curso.semestre}}</span>
                                </td>
                                <td>
                                    <button class="btn btn-xs" @click.prevent="toggleTipoHora(curso, 'teoria_activo')"
                                            :class="{'btn-default': !curso.teoria_activo,'btn-mint': curso.teoria_activo}">
                                        T
                                    </button>
                                </td>
                                <td>
                                    <button class="btn btn-xs" @click.prevent="toggleTipoHora(curso, 'practica_activo')"
                                            :class="{'btn-default': !curso.practica_activo,'btn-danger': curso.practica_activo}">
                                        P
                                    </button>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="table-responsive">

                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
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
                toggleTipoHora: function (curso, criterio) {
                    curso[criterio] = !curso[criterio];
                }
            }
        });
    </script>
@endsection

