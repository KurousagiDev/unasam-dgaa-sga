@extends('layout.principal')

{{--Titulo--}}
@section('pagetitle','Pre matrícula')

@section('title')
    <h1 class="page-header text-overflow">Prematrícula
        <small>{{$semestre}}</small>
    </h1>
@endsection

{{--Contenido--}}
@section('content')
    <div class="row" id="app">

        <div class="col-md-8">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">{{$alumno->NombreCompleto}}</h3>
                </div>
                <div class="collapse-in panel-overlay-wrap">
                    <div class="panel-body">
                        <div class="row">

                            <input type="hidden" value="{{$cursos}}" id="cursos">
                            <h4>{{$promedios->creditosaprobados>=12?'Estudiante Regular':'Estudiante Irregular'}}
                                <small>Puede llevar hasta {{$creditos_posibles}} créditos</small>
                            </h4>
                            <br>
                            <h4>
                                Aviso: Cualquier matrícula con CRUCE DE HORARIOS será eliminada automaticamente.
                            </h4>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-4 col-sm-6 col-xs-8">
                                <p>
                                    <span class="text-bold"> Total de Créditos Prematriculados:</span> @{{creditosMatriculados}}
                                </p>
                            </div>
                        </div>
                        <div v-if="!validado" class="table-responsive">
                            <div class="col-md-12">
                                <div id="cursos-general" class="tab-pane fade active in">
                                    <h4 class="text-thin">Cursos</h4>
                                    <table id="matricula"
                                           class="table table-bordered table-condensed table-hover"
                                           style="width: 100%; font-size: 12px">
                                        <thead>
                                        <tr>
                                            <th>Estado</th>
                                            <th>Curso</th>
                                            <th>Ciclo</th>
                                            <th class="hidden-xs">Créditos</th>
                                            <th class="hidden-xs">Tipo</th>
                                            <th class="hidden-xs">Vez</th>
                                            <th>Control</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr v-for="curso in cursos | orderBy ciclo"
                                            v-if="curso.ciclo <= {{$ciclo_maximo}} + 1">
                                            <td>
                                                    <span v-if="curso.estoyMatriculado == 1"
                                                          class="label label-success">Matriculado</span>
                                            </td>
                                            <td>@{{ curso.nombre }}</td>
                                            <td>@{{ curso.ciclito }}</td>
                                            <td>@{{ curso.numerocreditos }}</td>
                                            <td>@{{ curso.tipocurso }}</td>
                                            <td>@{{ curso.veces }}</td>
                                            <td>
                                                <button v-if="curso.estoyMatriculado == 1"
                                                        @click.prevent="quitarMatricula(curso)"
                                                        class="btn btn-danger btn-xs">
                                                    Quitar
                                                </button>
                                                <button @click.prevent="agregaMatricula(curso)"
                                                        v-if="curso.estoyMatriculado == 0"
                                                        class="btn btn-success btn-xs">
                                                    Inscribirse
                                                </button>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <h4 class="text-danger" v-else>La matrícula ha sido validada</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            @include('app.alumno._show.reportes', ['alumno'=>$alumno, 'semestre' => null, 'prematricula' => true])
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">Reportes</h3>
                </div>
                <div class="panel-body">
                    <ul class="list-group">
                        <li class="list-group-item list-item-sm">
                            <h4 class="list-group-item-heading ">Última matrícula</h4>

                            <p class="list-group-item-text">{{$promedios->periodo}}</p>
                        </li>
                        <li class="list-group-item list-item-sm">
                            <h4 class="list-group-item-heading">Promedio ponderado en el semestre anterior:</h4>

                            <p class="list-group-item-text">{{$promedios->promediosemestreanterior}}</p>
                        </li>
                        <li class="list-group-item list-item-sm">
                            <h4 class="list-group-item-heading">Promedio ponderado:</h4>

                            <p class="list-group-item-text">{{$promedios->promediogeneral}}</p>
                        </li>
                        <li class="list-group-item list-item-sm">
                            <h4 class="list-group-item-heading">Créditos aprobados:</h4>

                            <p class="list-group-item-text">{{$promedios->creditosaprobados}}</p>
                        </li>
                        <li class="list-group-item list-item-sm">
                            <h4 class="list-group-item-heading">Créditos matriculados:</h4>

                            <p class="list-group-item-text">{{$promedios->creditosmatriculados}}</p>
                        </li>
                    </ul>
                    @if(user()->administrador())
                        <hr>
                        <pre>{{json_encode($promedios)}}</pre>
                    @endif
                </div>
            </div>
        </div>
    </div>

@endsection

{{--Custom Imports--}}
@section('css')
    <link href='{{elixir('css/plugins/datatables.css')}}' rel="stylesheet">
@endsection
@section('js')
    <script src='{{asset('js/plugins/lodash.js')}}'></script>
    <script>
        new Vue({
            el: "#app",
            data: {
                cursos: [],
                validado: false,
                boleta_matricula: {},
                boletas_creditos: [{}],
                creditos_maximos: '{{$creditos_posibles}}'
            },
            ready: function () {
                var cursos = $("#cursos");
                this.cursos = JSON.parse(cursos.val());
                cursos.remove();
            },
            methods: {
                agregaMatricula: function (curso) {
                    @if(in_array($alumno->escuela->escuela_id, ['10','11']))
                        if (curso.cursito == '1006EO-F19' || curso.cursito == '1106EE-F15') {

                    }
                    else {
                        if (this.creditosMatriculados + parseInt(curso.numerocreditos) > this.creditos_maximos) {
                            swal('Error', 'No puede matricularse a mas de ' + this.creditos_maximos + ' créditos', 'error');
                            return;
                        }
                    }
                    @else
                         if (this.creditosMatriculados + parseInt(curso.numerocreditos) > this.creditos_maximos) {
                        swal('Error', 'No puede matricularse a mas de ' + this.creditos_maximos + ' créditos', 'error');
                        return;
                    }
                    @endif

                    this.$http.post('.', {
                        curso: curso.curso,
                        escuela: curso.escuela,
                        seccion: curso.seccion,
                        curricula: curso.curricula,
                        veces: curso.veces
                    }).then(function (response) {
                        swal('Completado', 'Agregado', 'success');
                        curso.estoyMatriculado = 1;
                        curso.rendimiento = response.data.rendimiento;
                    }).catch(function (response) {
                        swal('Error', response.data.message, 'error');
                    });
                },
                quitarMatricula: function (curso) {
                    this.$http.delete('./' + curso.rendimiento).then(function () {
                        // swal('Completado', 'Eliminado', 'success');
                        curso.estoyMatriculado = 0;
                    }).catch(function () {
                        swal('Error', '', 'error');
                    });
                }
            },
            computed: {
                creditosMatriculados: function () {

                    return _.sumBy(this.cursos, function (curso) {
                        if (curso.estoyMatriculado == 1) {
                            return parseInt(curso.numerocreditos);
                        }
                        return 0;
                    });


                },
            }
        })
    </script>
@endsection