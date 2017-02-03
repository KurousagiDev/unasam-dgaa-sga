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
                <small>Semestre: {{$semestre}}</small>
            </h3>
        </div>
        <div class="panel-body">
            <form method="POST" action="{{route('actas.store')}}">
                {{csrf_field()}}
                <button class="btn btn-info btn-lg" type="submit">Aperturar aprobación de actas para docentes</button>
            </form>
            <hr>
            <div class="row">
                <input type="hidden" v-model="semestre" value="{{$semestre}}">
                <label for="semestre">Semestre: </label>
                <select name="semestre" id="semestre" v-model="semestre" class="form-control">
                    @foreach($semestres as $semestre)
                        <option value="{{$semestre->Semestre}}">{{$semestre->Semestre}}</option>
                    @endforeach
                </select>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <table class="table table-bordered table-condensed" id="table_actas" style="font-size: 11px">
                        <thead>
                        <tr class="bg-gray-dark">
                            <th>Curso Programado</th>
                            <th>Escuela</th>
                            <th>Curricula</th>
                            <th>Curso</th>
                            <th>Ciclo</th>
                            <th>Nombre</th>
                            <th>Acta transferida</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($cursos_programados->sortBy('nombre_escuela') as $curso)
                            <tr>
                                <td>{{$curso->CursoProgramado}}</td>
                                <td>{{$curso->nombre_escuela}}</td>
                                <td>{{$curso->curricula}}</td>
                                <td>{{$curso->curso}}</td>
                                <td>{{$curso->ciclo}}</td>
                                <td>{{$curso->nombre}}</td>
                                <td>
                                    @if($curso->acta)
                                        <span class="label label-success">Transferido</span>
                                    @else
                                        <span class="label label-danger">No transferido</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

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
            created: function () {
                this.fetchCursos();
            },
            methods: {
                fetchCursos: function () {
                    this.$http.get('/actas', {
                        semestre: this.semestre
                    }).then(function (response) {
                        this.cursos = response.data.cursos;
                    }).catch(function (response) {
                        swal('Error', response.data.msg, 'error');
                    })
                }
            }
        })
    </script>
@endsection