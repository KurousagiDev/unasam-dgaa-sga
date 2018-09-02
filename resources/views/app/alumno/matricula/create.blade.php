@extends('layout.principal')

{{--Titulo--}}
@section('title')
    <h1 class="page-header text-overflow">Registro de matrícula {{$semestre}}</h1>
    <p class="text-light">{{$alumno->NombreCompleto}}</p>
@endsection
@section('pagetitle','Matrícula ' . $semestre)

{{--Contenido--}}
@section('content')
    <div class="row" id="app">
        <div class="col-md-9">
            <div class="panel" id="panel_matricula" data-target="#panel_matricula">
                <!--Panel heading-->
                <div class="panel-heading">
                    <h3 class="panel-title">Proceso de matrícula {{$semestre}}</h3>
                </div>

                <!--Panel body-->
                <div class="panel-body">
                    <div class="tab-content">
                        <div class="tab-pane fade active in" id="demo-tabs-box-1">
                            <div class="row">
                                <div class="col-md-8">
                                    <h4>Estudiante @{{ promedios.condicion }}
                                        <small>Puede llevar hasta <b>@{{ promedios.creditos_posibles }}</b> créditos
                                        </small>
                                    </h4>
                                    <p class="text-muted">Puede llevar hasta @{{ ciclo_maximo }} ciclo</p>
                                </div>
                                @if(guard()=='admin')
                                    <div class="col-md-4">
                                        <a href="{{route('alumno.matricula.edit', [$alumno->getId(), $semestre])}}"
                                           class="btn btn-info">Modificar matrícula</a>
                                    </div>
                                @endif
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-md-4 col-sm-6 col-xs-8">
                                    <p>
                                        <span class="text-bold"> Total de créditos matriculados:</span> @{{creditosMatriculados}}
                                    </p>
                                </div>
                            </div>
                            @if(user()->administrador())
                                <div class="row">
                                    <div class="col-md-4">
                                        <input type="checkbox" v-model="sin_restricciones_horario" class="labelauty"
                                               data-labelauty="No revisar horarios">
                                    </div>
                                    <div class="col-md-4">
                                        <input type="checkbox" v-model="sin_restricciones_capacidad" class="labelauty"
                                               data-labelauty="No revisar capacidad">
                                    </div>
                                    <div class="col-md-4 col-sm-6 col-xs-8 pull-right">
                                        <input type="checkbox" v-model="mostrar_especiales" class="labelauty"
                                               data-labelauty="Mostrar todo">
                                    </div>
                                </div>
                            @endif
                            <div v-if="!validado" class="table-responsive">
                                <div class="col-md-12">
                                    <div id="cursos-general" class="tab-pane fade active in">
                                        @include('app.alumno.matricula.create.table_cursos_disponibles')
                                    </div>
                                </div>
                            </div>
                            <div class="alert alert-info" v-else>La matrícula ha sido validada, no puede hacer cambios.
                            </div>
                            <hr>
                            <div class="row">
                                <div class="alert alert-danger">
                                    <h4>Aviso: Cualquier matrícula con <b>CRUCE DE HORARIOS u OTRA INCONSISTENCIA</b>
                                        será
                                        eliminada automáticamente.
                                    </h4>
                                    <p>Verifique la consistencia de su matrícula para no tener problemas posteriores.</p>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="demo-tabs-box-2">
                            <h3 class="panel-title">Matrícula - {{$alumno->NombreCompleto}} - {{$semestre}}</h3>
                            <input type="hidden" id="ruta_obten_cursos"
                                   value="{{route('api.alumno.matricula.create', [$alumno, 'semestre' => $semestre])}}">
                            <input type="hidden" id="ruta_api_matricula_store"
                                   value="{{route('api.alumno.matricula.store', [$alumno, 'semestre' => $semestre])}}">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">Controles</h3>
                </div>
                <div class="panel-body">
                    @if (guard()=='admin')
                        <div class="row text-center">
                            <button class="btn btn-rounded btn-bordered-mint btn-hover-mint hidden-print"
                                    v-if="!validado"
                                    v-on:click="verificar()">
                                <i class="fa fa-check-square "></i>
                                Validar Matrícula
                            </button>
                            <button class="btn btn-rounded btn-bordered-danger btn-hover-danger hidden-print"
                                    v-else
                                    v-on:click="verificar()">
                                <i class="fa fa-remove"></i>
                                Quitar validación
                            </button>
                        </div>
                        <hr>
                        <div class="form-group">
                            <label for="boleta_matricula" class="control-label">Boleta de matrícula:</label>
                            <table class="table table-condensed table-bordered">
                                <thead>
                                <tr>
                                    <th>Número</th>
                                    <th>Monto</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-if="boleta_matricula">
                                    <td class="mar-no">
                                        <input type="text" class="form-control" id="boleta_matricula1"
                                               name="boleta_matricula"
                                               v-model="boleta_matricula.numero">
                                    </td>
                                    <td class="mar-no">
                                        <input type="number" class="form-control" id="boleta_matricula2"
                                               name="boleta_matricula" step="any"
                                               v-model="boleta_matricula.monto">
                                    </td>
                                </tr>
                                </tbody>
                            </table>

                        </div>
                        <div class="form-group">
                            <label for="boleta_matricula" class="control-label">Boletas de créditos:</label>

                            <button class="btn btn-xs btn-primary btn-icon fa fa-plus"
                                    @click.prevent="agregarBoleta()"></button>
                            <table class="table table-condensed table-bordered">
                                <thead>
                                <tr>
                                    <th>Número</th>
                                    <th>Monto</th>
                                    <th></th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="boleta in boletas_creditos">
                                    <td class="mar-no">
                                        <input type="text" class="form-control" id="boleta_matricula"
                                               name="boleta_matricula"
                                               v-model="boleta.numero">
                                    </td>
                                    <td class="mar-no">
                                        <input type="number" class="form-control" id="boleta_matricula"
                                               name="boleta_matricula" step="any"
                                               v-model="boleta.monto">
                                    </td>
                                    <td>
                                        <button class="btn btn-danger btn-xs btn-icon fa fa-remove" type="button"
                                                @click.prevent="boletas_creditos.$remove(boleta)">
                                        </button>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="row">
                            <div class="col-md-9">
                                <button class="btn btn-bordered-primary btn-hover-primary btn-labeled btn-rounded fa fa-save hidden-print"
                                        v-on:click="guardarBoleta()">
                                    Guardar
                                </button>
                            </div>
                            <div class="col-md-3">
                                <button class="btn btn-bordered-danger btn-hover-danger btn-rounded btn-icon fa fa-trash hidden-print"
                                        v-on:click="eliminarBoleta()"></button>
                            </div>
                        </div>
                        <hr>
                    @endif
                    @include('app.alumno._show.reportes', ['alumno'=>$alumno, 'semestre' => null])
                    <hr>
                    <ul class="list-group">
                        <li class="list-group-item list-item-sm">
                            <h5 class="list-group-item-heading ">Última matrícula</h5>

                            <p class="list-group-item-text">@{{promedios.periodo}}</p>
                        </li>
                        <li class="list-group-item list-item-sm">
                            <h5 class="list-group-item-heading">Promedio ponderado en el semestre anterior:</h5>

                            <p class="list-group-item-text">@{{promedios.promediosemestreanterior}}</p>
                        </li>
                        <li class="list-group-item list-item-sm">
                            <h5 class="list-group-item-heading">Promedio ponderado:</h5>

                            <p class="list-group-item-text">@{{promedios.promediogeneral}}</p>
                        </li>
                        <li class="list-group-item list-item-sm">
                            <h5 class="list-group-item-heading">Créditos aprobados:</h5>

                            <p class="list-group-item-text">@{{promedios.creditosaprobados}}
                                de @{{promedios.creditosmatriculados}}</p>
                        </li>
                    </ul>
                    @if(user()->administrador())
                        <hr>
                        <pre>@{{estado_alumno | json}}</pre>
                    @endif
                </div>
            </div>
        </div>

    </div>

@endsection

{{--Custom Imports--}}
@section('css')
    <style>
        td {
            vertical-align: middle !important;
        }
    </style>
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
                boletas_creditos: [],
                creditos_maximos: 11,
                mostrar_especiales: false,
                sin_restricciones_horario: false,
                sin_restricciones_capacidad: false,
                ciclo_maximo: 1,
                estado_alumno: {
                    empadronado: false
                },
                promedios: {
                    promediogeneral: 0,
                    creditosaprobados: 0,
                    creditosmatriculados: 0,
                    pago: 0,
                    promediosemestreanterior: 0,
                    periodo: 0,
                    condicion: 'Irregular',
                    creditos_posibles: 0
                }
            },
            ready: function () {
                $("#panel_matricula").niftyOverlay();
                this.inicializaCursos();
            },
            methods: {
                inicializaCursos: function () {
                    $("#panel_matricula").niftyOverlay('show');

                    var ruta = $("#ruta_obten_cursos");
                    this.$http.get(ruta.val()).then(function (response) {
                        this.cursos = response.data.cursos;
                        this.promedios = response.data.promedios;
                        this.boleta_matricula = response.data.boleta_matricula;
                        this.boletas_creditos = response.data.boletas_creditos;
                        this.validado = response.data.validado;
                        this.ciclo_maximo = response.data.ciclo_maximo;
                        this.estado_alumno = response.data.estado_alumno;
                        $("#panel_matricula").niftyOverlay('hide');
                    }).catch(function (response) {
                        swal('No permitido', response.data.mensaje, 'error');
                    });
                },
                agregarBoleta: function () {
                    this.boletas_creditos.push({
                        numero: '',
                        monto: '',
                        tipo: 'C'
                    });
                },
                agregaMatricula: function (curso) {
                    @if(!user()->administrador())
                    if (this.creditosMatriculados + parseInt(curso.numerocreditos) > this.promedios.creditos_posibles) {
                        swal('Error', 'No puede matricularse a mas de ' + this.promedios.creditos_posibles + ' créditos', 'error');
                        return;
                    }
                            @endif

                    var ruta = $("#ruta_api_matricula_store");
                    $("#panel_matricula").niftyOverlay('show');
                    this.$http.post(ruta.val(), {
                        curso: curso.curso.codigo,
                        escuela: curso.curso.escuela_id,
                        seccion: curso.rendimiento.seccion,
                        curricula: curso.curso.curricula,
                        veces: curso.veces,
                        mostrar: curso.llevable,
                        sin_restricciones_horario: this.sin_restricciones_horario,
                        sin_restricciones_capacidad: this.sin_restricciones_capacidad
                    }).then(function (response) {
                        swal('Completado', 'Agregado', 'success');
                        curso.matriculado = true;
                        $("#panel_matricula").niftyOverlay('hide');
                        curso.rendimiento = response.data.rendimiento;
                    }).catch(function (response) {
                        swal('Error', response.data.message, 'error');
                        $("#panel_matricula").niftyOverlay('hide');
                    });
                },
                verificar: function () {
                    this.$http.patch('/alumno/{{$alumno->getId()}}', {
                        pago: this.validado ? 0 : 1
                    }).then(function (response) {
                        swal('Completado', 'Verificado', 'success');
                        this.validado = !this.validado;
                    }).catch(function () {
                        swal('Error', '', 'error');
                    });
                },
                guardarBoleta: function () {
                    var self = this;
                    swal({
                            title: "Guardar boletas",
                            text: "¿Está seguro de que desea guardar estas boletas?",
                            type: "warning",
                            showCancelButton: true,
                            closeOnConfirm: false,
                            cancelButtonText: 'Cancelar',
                            confirmButtonText: 'Guardar',
                            showLoaderOnConfirm: true
                        }, function () {
                            self.$http.post('/nivelacion/boletas', {
                                alumno: '{{$alumno->getId()}}',
                                boleta_matricula: self.boleta_matricula,
                                boletas_creditos: self.boletas_creditos
                            }).then(function () {
                                swal({
                                    title: "Completado",
                                    text: "Boletas guardadas",
                                    type: "success"
                                }, function () {
                                });
                            }).catch(function (response) {
                                swal('Error', 'Revise los datos seleccionados e intente nuevamente', 'error');
                            });
                        }
                    );
                },
                eliminarBoleta: function () {
                    var self = this;
                    swal({
                            title: "Eliminar boletas",
                            text: "¿Está seguro de que desea eliminar estas boletas?",
                            type: "warning",
                            showCancelButton: true,
                            closeOnConfirm: false,
                            cancelButtonText: 'Cancelar',
                            confirmButtonText: 'Eliminar',
                            showLoaderOnConfirm: true
                        }, function () {
                            self.$http.post('/nivelacion/boletas', {
                                alumno: '{{$alumno->getId()}}',
                                delete: true
                            }).then(function () {
                                swal({
                                    title: "Completado",
                                    text: "Boletas eliminadas",
                                    type: "success"
                                }, function () {
                                });
                                self.boleta_matricula = {};
                                self.boletas_creditos = [];
                            }).catch(function (response) {
                                swal('Error', 'Revise los datos seleccionados e intente nuevamente', 'error');
                            });
                        }
                    );
                },
                quitarMatricula: function (curso) {
                    this.$http.delete('./' + curso.rendimiento.id).then(function () {
                        // swal('Completado', 'Eliminado', 'success');
                        curso.matriculado = 0;
                    }).catch(function () {
                        swal('Error', '', 'error');
                    });
                }
            },
            computed: {
                cursosMatriculados: function () {
                    return _.countBy(this.cursos, function (curso) {
                            return curso.matriculado == 1;
                        }).true == 2;
                },
                creditosMatriculados: function () {
                    return _.sumBy(this.cursos, function (curso) {
                        if (curso.matriculado == 1) {
                            return parseInt(curso.curso.numero_creditos);
                        }
                        return 0;
                    });
                },
            }
        })
    </script>
@endsection