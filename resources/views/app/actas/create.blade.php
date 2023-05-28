@extends('layout.principal')
@section('pagetitle', 'Actas')

{{--Cabecera--}}
@section('title')
    <h1 class="page-header text-overflow">Transferencia de actas para validación y llenado de sustitutorios y aplazados
    </h1>
@endsection

{{--Content--}}
@section('content')
    <div class="panel panel-bordered-primary" id="app">
        <div class="panel-heading">
            <h3 class="panel-title">
                Índice de actas disponibles
                <small>Semestre: @{{semestre}}</small>
            </h3>
        </div>
        <div class="panel-body">
            <div class="row">
                <form action="">
                    <div class="col-md-4 col-xs-8">
                        <input type="hidden" v-model="semestre" value="{{$semestre}}">
                        <label for="semestre">Semestre: </label>
                        <select name="semestre" id="semestre" v-model="semestre" class="form-control">
                            @foreach($semestres as $semestre)
                                <option value="{{$semestre->Semestre}}">{{$semestre->Semestre}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 col-xs-2">
                        <label>&nbsp;</label><br>
                        <button class="btn btn-hover-primary btn-labeled btn-default fa fa-hand-o-up" type="submit">
                            Seleccionar
                        </button>
                    </div>
                </form>
                <div class="col-md-2 col-md-offset-1 col-xs-8">
                    <div class="form-group">
                        <label>&nbsp;</label><br>

                        <form method="POST" action="{{route('actas.store')}}">
                            {{csrf_field()}}
                            <button class="btn btn-info" type="submit">Aperturar aprobación de actas para docentes
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <hr>
            <h3>Lista de cursos programados en el semestre: </h3>
            @if(user()->administrador())
            <div class="row">
                <div class="col-md-12 table-responsive">
                    <table class="table table-bordered table-condensed" id="table_actas" style="font-size: 11px">
                        <thead>
                        <tr>
                            <th>Codigo</th>
                            <th>Escuela</th>
                            <th>Curricula</th>
                            <th>Curso</th>
                            <th>Ciclo</th>
                            <th>Mat</th>
                            <th>Tipo</th>
                            <th>Nombre</th>
                            <th>Dep.</th>
                            <th>Docente</th>
                            <th>Acta transferida</th>
                            <th>Validado</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr v-for="curso in cursos">
                            <td>
                                <a :href="'/nota/'+curso.CursoProgramado+'/edit'"
                                   target="_blank">@{{curso.CursoProgramado}}</a>
                            </td>
                            <td>@{{curso.nombre_escuela}}</td>
                            <td>@{{curso.curricula}}</td>
                            <td>@{{curso.curso}}</td>
                            <td>@{{curso.ciclo}}</td>
                            <td>@{{curso.Matriculado}}</td>
                            <td>@{{curso.tipo}}</td>
                            <td>
                                <a :href="'/trabajador/'+curso.TrabajadorTeoria+'/nota'"
                                   target="_blank">@{{curso.nombre}}</a>
                            </td>
                            <td>
                                @{{ curso.departamento_academico }}
                            </td>
                            <td>
                                <a :href="'/trabajador/'+curso.TrabajadorTeoria+'/nota'"
                                   target="_blank">@{{curso.docente}}</a>
                            </td>

                            <td>
                                <span class="label label-success" v-if="curso.acta">Transferido</span>
                                <span class="label label-danger" v-else>No transferido</span>
                            </td>
                            <td>
                                <div v-if="curso.acta">
                                    <span class="label label-success" v-if="curso.acta.aprobado">Validado</span>
                                    <span class="label label-danger" v-else>No validado</span>
                                </div>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            @else
            
            <div class="row">
                <div class="col-md-12 table-responsive">
                    <table class="table table-bordered table-condensed" id="table_actas" style="font-size: 11px">
                        <thead>
                        <tr>
                            <th>Escuela</th>
                            <th>Curricula</th>
                            <th>Curso</th>
                            <th>Ciclo</th>
                            <th>Mat</th>
                            <th>Tipo</th>
                            <th>Nombre</th>
                            <th>Dep.</th>
                            <th>Docente</th>
                            <th>Acta transferida</th>
                            <th>Validado</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr v-for="curso in cursos">
                            <td>@{{curso.nombre_escuela}}</td>
                            <td>@{{curso.curricula}}</td>
                            <td>@{{curso.curso}}</td>
                            <td>@{{curso.ciclo}}</td>
                            <td>@{{curso.Matriculado}}</td>
                            <td>@{{curso.tipo}}</td>
                            <td v-if="curso.acta">
                                <a class="btn-link" :href="'/res/actas/'+curso.acta.codigo+'.pdf'" target="_blank">@{{curso.nombre}}</a>
                            </td>  
                            <td v-if="!curso.acta">
                                @{{curso.nombre}}
                            </td>
                            <td>
                                @{{ curso.departamento_academico }}
                            </td>
                            <td>
                                @{{curso.docente}}
                            </td>
                            <td>
                                <span class="label label-success" v-if="curso.acta">Transferido</span>
                                <span class="label label-danger" v-else>No transferido</span>
                            </td>
                            <td>
                                <div v-if="curso.acta">
                                    <span class="label label-success" v-if="curso.acta.aprobado">Validado</span>
                                    <span class="label label-danger" v-else>No validado</span>
                                </div>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            @endif

        </div>
    </div>
@endsection
@section('css')
    <style>
        th {
            text-align: center !important;
            vertical-align: middle !important;
        }
    </style>
@endsection
@section('js')
    <script>
        $(document).ready(function () {
            //   $("#table_actas").DataTable();
        });
        new Vue({
            el: "#app",
            data: {
                cursos: [],
                semestre: ''
            },
            ready: function () {
                this.fetchCursos();
            },
            methods: {
                fetchCursos: function () {
                    this.$http.get('/actas', {
                        semestre: this.semestre
                    }).then(function (response) {
                        this.cursos = response.data.cursos;
                        Vue.nextTick(function () {
                            $("#table_actas").DataTable();
                        });
                    }).catch(function (response) {
                        swal('Error', response.data.msg, 'error');
                    })
                }
            }
        })
    </script>
@endsection