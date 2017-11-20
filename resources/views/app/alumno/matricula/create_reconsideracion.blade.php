@extends('layout.principal')

{{--Titulo--}}
@section('pagetitle','Matrícula ' . $semestre)

{{--Contenido--}}
@section('content')
    <div class="row" id="app">
        <div class="col-md-8">
            <div class="row">
                <div class="panel panel-{{$alumno->Activo?'bordered-primary':'danger panel-overlay-wrap'}} ">
                    @unless ($alumno->Activo)
                        <div class="panel-overlay">
                            <div class="panel-overlay-content pad-all unselectable">
                            <span class="panel-overlay-icon text-dark">
                                <i class="fa fa-remove fa-2x"></i>
                            </span>
                                <h4 class="panel-overlay-title">{{$alumno->razon_desactivado}}</h4>

                                <p>Matrícula Desactivada
                                </p>
                            </div>
                        </div>
                    @endunless

                    <div class="panel-heading">
                        <h3 class="panel-title">{{$alumno->Activo?'Matrícula - '.$alumno->NombreCompleto:'Matricula Deshabilitada'}}
                            <small>{{$alumno->Activo?'':'El alumno se encuentra inactivo'}}</small>
                        </h3>
                    </div>
                    <div class="collapse-in panel-overlay-wrap">
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-md-8">
                                    <h4>{{$promedios->creditosaprobados>=12?'Estudiante Regular':'Estudiante Irregular'}}
                                        <small>Puede llevar hasta {{$creditos_posibles}} créditos</small>
                                    </h4>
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
                                @if($alumno->Activo)
                                    <input type="hidden" value="{{$cursos}}" id="cursos">
                                    <input type="hidden" value="{{$alumno->pago}}" id="validado">
                                    <input type="hidden" value="{{$boleta_matricula}}" id="boleta_matricula">
                                    <input type="hidden" value="{{$boletas_creditos}}" id="boletas_creditos">
                                @endif
                                <h4>
                                    Aviso: Cualquier matrícula con CRUCE DE HORARIOS será eliminada automaticamente.
                                </h4>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-md-4 col-sm-6 col-xs-8">
                                    <p>
                                        <span class="text-bold"> Total de créditos matriculados:</span> @{{creditosMatriculados}}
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
                                                <th class="hidden-xs">Grupos</th>
                                                <th>Control</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <tr v-for="curso in cursos | orderBy ciclo"
                                                v-if="curso.ciclo <= {{$ciclo_maximo}} + 3">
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
                                                    <select title="Seccion - Grupo" v-model="curso.seccion"
                                                            class="form-control pad-no"
                                                            v-if="curso.grupos.length > 0">
                                                        <option v-for="grupo in curso.grupos"
                                                                :value="grupo.seccion + '-' + grupo.grupo">@{{ grupo.seccion + '-' + grupo.grupo }}
                                                            (@{{ grupo.matriculados }})
                                                        </option>
                                                    </select>
                                                    <span v-else class="label label-danger">NO PROGRAMADO</span>
                                                </td>
                                                <td>
                                                    @if(guard()=='admin')
                                                        <button v-if="curso.estoyMatriculado == 1"
                                                                @click.prevent="quitarMatricula(curso)"
                                                                @if(!user()->administrador())
                                                                disabled
                                                                @endif
                                                                class="btn btn-danger btn-xs">
                                                            Quitar
                                                        </button>
                                                        <button @click.prevent="agregaMatricula(curso)"
                                                                v-if="curso.estoyMatriculado == 0 && curso.grupos.length > 0 && curso.veces >= 3"
                                                                class="btn btn-success btn-xs">
                                                            Inscribirse
                                                        </button>
                                                    @endif
                                                </td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div class="alert alert-info" v-else>La matrícula ha sido validada, no puede hacer cambios.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="panel panel-bordere  d-primary">
                    <div class="panel-heading">
                        <h3 class="panel-title">Matrículas eliminadas</h3>
                    </div>
                    <div class="panel-body">
                        <table class="table table-codensed" style="font-size: 11px">
                            <thead>
                            <tr>
                                <th>Código</th>
                                <th>Currícula</th>
                                <th>Curso</th>
                                <th>Tipo</th>
                                <th>Ciclo</th>
                                <th>Créditos</th>
                                <th>Razón de la eliminación</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($rendimientos_eliminados as $rendimiento)
                                <tr>
                                    <td>{{$rendimiento->Curso}}</td>
                                    <td>{{$rendimiento->Curricula}}</td>
                                    <td>{{utf8_encode($rendimiento->Nombre)}}</td>
                                    <td>{{$rendimiento->TipoCurso}}</td>
                                    <td>{{$rendimiento->Ciclo}}</td>
                                    <td>{{$rendimiento->NumeroCreditos}}</td>
                                    <td>{{utf8_encode($rendimiento->razon_eliminacion)}}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">Controles</h3>
                </div>
                <div class="panel-body">
                    @if (guard()=='admin')
                        <button class="btn btn-danger btn-labeled fa fa-remove hidden-print" v-if="validado"
                                v-on:click="verificar()">
                            Quitar verificación
                        </button>
                        <hr v-if="validado">

                        <h4>Carta de compromiso</h4>
                        <h5>Fecha de firma de carta</h5>
                        <div class="form-group">
                            <input type="date" v-model="fecha_compromiso" style="line-height: 1"
                                   class="form-control">
                        </div>
                        <div class="row">

                            <div class="col-md-6">
                                <button class="btn btn-primary btn-labeled fa fa-save hidden-print" v-if="!validado"
                                        v-on:click="guardarCarta()">
                                    Guardar carta
                                </button>
                            </div>
                            <div class="col-md-6">
                                <button class="btn btn-hover-danger btn-labeled fa fa-trash hidden-print"
                                        v-on:click="eliminarCarta()">
                                    Eliminar carta
                                </button>
                            </div>
                        </div>
                        <hr>{{--}}
                        <h4>Postergación de matrícula</h4>
                        <h5>Retiro de curso</h5>
                        <input type="radio" class="labelauty" data-labelauty="Retiro de curso|Postergación de matrícula"
                        v-model="tipo_retiro">
                        <h5>Postergacion de solicitud de matrícula</h5>
                        <input type="date" v-model="fecha_compromiso_retiro" style="line-height: 1"
                               class="form-control">
                        <hr>--}}
                        <h4>Boletas</h4>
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
                                <tr>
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
                        <button class="btn btn-primary btn-labeled fa fa-save hidden-print"
                                v-on:click="guardarBoleta()">
                            Guardar
                        </button>
                        <button class="btn btn-primary btn-labeled fa fa-trash hidden-print"
                                v-on:click="eliminarBoleta()">
                            Eliminar boletas
                        </button>
                        <hr>

                    @endif
                    <a target="_blank" class="btn btn-mint btn-labeled fa fa-rebel hidden-print mar-all"
                       href="{{route('alumno.rci.show',$alumno)}}">RCI</a>
                    <a target="_blank" class="btn btn-mint btn-labeled fa fa-angellist hidden-print"
                       href="{{route('alumno.matricula.show',[$alumno, '2017-2'])}}">Ficha de
                        matrícula</a>
                    <a target="_blank" class="btn btn-mint btn-labeled fa fa-table hidden-print"
                       href="{{route('alumno.horario.show',[$alumno, '2017-2'])}}">Horario</a>
                    <hr>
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
                    </ul>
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
                boletas_creditos: [],
                fecha_compromiso: '{{$fecha_compromiso?$fecha_compromiso->fecha_compromiso->format('Y-m-d'):''}}',
                creditos_maximos: '{{$creditos_posibles}}'
            },
            ready: function () {
                var cursos = $("#cursos");
                this.cursos = JSON.parse(cursos.val());

                this.validado = $("#validado").val() == 1;

                try {
                    this.boleta_matricula = JSON.parse($("#boleta_matricula").val());
                    this.boletas_creditos = JSON.parse($("#boletas_creditos").val());
                }
                catch (e) {
                    console.log(e);
                }

                cursos.remove();
            },
            methods: {
                agregarBoleta: function () {
                    this.boletas_creditos.push({
                        numero: '',
                        monto: '',
                        tipo: 'C'
                    });
                },
                agregaMatricula: function (curso) {
                    @if(!user()->administrador())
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
                }, guardarCarta: function () {
                    var self = this;
                    swal({
                                title: "Guardar carta de compromiso",
                                text: "¿Está seguro de que desea guardar?",
                                type: "warning",
                                showCancelButton: true,
                                closeOnConfirm: false,
                                cancelButtonText: 'Cancelar',
                                confirmButtonText: 'Guardar',
                                showLoaderOnConfirm: true
                            }, function () {
                                self.$http.post('/carta', {
                                    alumno_id: '{{$alumno->getId()}}',
                                    fecha_compromiso: self.fecha_compromiso,
                                    validado: 1
                                }).then(function () {
                                    swal({
                                        title: "Completado",
                                        text: "Carta guardada",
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
                    this.$http.delete('./' + curso.rendimiento).then(function () {
                        // swal('Completado', 'Eliminado', 'success');
                        curso.estoyMatriculado = 0;
                    }).catch(function () {
                        swal('Error', '', 'error');
                    });
                }
            },
            computed: {
                cursosMatriculados: function () {
                    return _.countBy(this.cursos, function (curso) {
                                return curso.estoyMatriculado == 1;
                            }).true == 2;
                },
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