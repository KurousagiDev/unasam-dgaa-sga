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
        <div class="col-md-12">
            <div class="panel" id="panel_matricula" data-target="#panel_matricula">
                <!--Panel heading-->
                <div class="panel-heading">
                    <h3 class="panel-title">Proceso de matrícula {{$semestre}}</h3>
                </div>

                <!--Panel body-->
                <div class="panel-body">
                    @if(guard()=='admin' || (guard()=='alumno'))
                        <div class="row">
                            <div class="file-toolbar bord-ver">
                                @if(user()->administrador())
                                    <div class="btn-file-toolbar">
                                        <a class="btn btn-icon add-tooltip"
                                           href="{{route('alumno.matricula.index', [$alumno->getId()])}}"
                                           data-original-title="Índice" data-toggle="tooltip">
                                            <i class="icon-2x pli-home"></i>
                                        </a>
                                        <a class="btn btn-icon add-tooltip" href="#" @click="inicializaCursos"
                                           data-original-title="Recargar" data-toggle="tooltip">
                                            <i class="icon-2x pli-reload-3"></i>
                                        </a>
                                    </div>
                                @endif
                                <div class="btn-file-toolbar">
                                    @if(user()->administrador())
                                        <a class="btn btn-icon add-tooltip"
                                           @click="sin_restricciones_horario = !sin_restricciones_horario"
                                           :class="{'btn-info': sin_restricciones_horario}"
                                           href="#" data-original-title="No revisar cruces de horario"
                                           data-toggle="tooltip"><i class="icon-2x pli-calendar-clock"></i> No revisar
                                            cruces</a>
                                      {{--}}  <a class="btn btn-icon add-tooltip"
                                           @click="sin_restricciones_capacidad = !sin_restricciones_capacidad"
                                           :class="{'btn-info': sin_restricciones_capacidad}"
                                           href="#" data-original-title="No revisar capacidad"
                                           data-toggle="tooltip"><i class="icon-2x pli-full-view"></i> No revisar cupos</a>--}}
                                        <a class="btn btn-icon add-tooltip"
                                           @click="matricula_excepcional = !matricula_excepcional"
                                           :class="{'btn-info': matricula_excepcional}"
                                           href="#" data-original-title="Matricula excepcional"
                                           data-toggle="tooltip"><i class="icon-2x pli-add"></i> Excepcional</a>
                                    @endif
                                    <a class="btn btn-icon add-tooltip"
                                       @click="sin_restricciones_capacidad = !sin_restricciones_capacidad"
                                       :class="{'btn-info': sin_restricciones_capacidad}"
                                       href="#" data-original-title="No revisar capacidad"
                                       data-toggle="tooltip"><i class="icon-2x pli-full-view"></i> No revisar cupos</a>
                                    <a class="btn btn-icon add-tooltip"
                                       @click="mostrar_especiales = !mostrar_especiales"
                                       :class="{'btn-info': mostrar_especiales}"
                                       href="#" data-original-title="Ver todos los cursos"
                                       data-toggle="tooltip "><i class="icon-2x pli-numbering-list"></i> Ver
                                        todo</a>


                                </div>
                                @if(user()->administrador())
                                    <div class="btn-file-toolbar pull-right">
                                        <a class="btn btn-icon add-tooltip"
                                           href="{{route('alumno.estado.edit', [$alumno->getId(), $estado_alumno->id])}}"
                                           data-original-title="Modificar estado del alumno"
                                           data-toggle="tooltip"><i class="icon-2x pli-profile"></i></a>
                                        <a class="btn btn-icon add-tooltip"
                                           href="{{route('alumno.matricula.edit', [$alumno->getId(), $semestre])}}"
                                           data-original-title="Editar cursos"
                                           data-toggle="tooltip"><i class="icon-2x pli-file-edit"></i></a>
                                        <a class="btn btn-icon add-tooltip"
                                           @click="convalidar"
                                           :class="{'btn-info': convalidando}"
                                           href="#" data-original-title="Actualizar currícula"
                                           data-toggle="tooltip"><i class="icon-2x pli-arrow-squiggly"></i></a>
                                    </div>
                                @endif

                            </div>
                        </div>
                    @endif
                    <div class="row mar-top">
                        <div class="col-md-12">
                            <input type="hidden" id="ruta_actualizar_curriculas"
                                   value="{{route('api.alumno.actualizar_curricula', [$alumno, 'semestre' => $semestre])}}">
                            <input type="hidden" id="ruta_obten_cursos"
                                   value="{{route('api.alumno.matricula.create', [$alumno, 'semestre' => $semestre])}}">
                            <input type="hidden" id="ruta_api_matricula_store"
                                   value="{{route('api.alumno.matricula.store', [$alumno, 'semestre' => $semestre])}}">
                            <div class="row">
                                <div class="col-md-4">
                                    <h4>Estudiante @{{ promedios.condicion }} <br>
                                        <small>Puede llevar hasta <b>@{{ promedios.creditos_posibles }}</b> créditos
                                        </small>
                                    </h4>
                                    <p class="text-semibold">Puede llevar hasta el @{{ ciclo_maximo_romano }} ciclo</p>
                                </div>
                                @if(false)
                                <div class="col-md-6">
                                    <textarea name="justificacion" id="justificacion" v-model="justificacion_especiales"
                                              class="form-control" cols="30" rows="5"></textarea>
                                </div>
                                <div class="col-md-2 text-center">
                                    <button class="btn btn-primary" @click="guardarJustificacion" style="vertical-align: middle">Guardar <br> justificación para
                                        <br>matrícula sin <br> requerimientos</button>
                                </div>
                                @endif
                                @if(guard() == 'admin')
                                <div class="col-md-6 text-center">
                                    <a class="btn btn-pink btn-lg btn-labeled"
                                       href="{{route('alumno.matricula.edit', [$alumno->getId(), $semestre])}}">
                                        <i class="psi-pen-5 btn-label"></i> Ir al retiro de materia
                                    </a>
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

                            <div class="table-responsive">
                                <div class="col-md-12">
                                    <div id="cursos-general" class="tab-pane fade active in">
                                        @include('app.alumno.matricula.create.table_cursos_disponibles')
                                    </div>
                                </div>
                            </div>
                            <div class="alert alert-info" v-if="validado">La matrícula ha sido validada, no puede hacer
                                cambios.
                            </div>
                            <hr>
                            <div class="row">
                                <div class="alert alert-danger">
                                    <h4>Aviso: Cualquier matrícula con <b>CRUCE DE HORARIOS u OTRA INCONSISTENCIA</b>
                                        será
                                        eliminada automáticamente.
                                    </h4>
                                    <p>Verifique la consistencia de su matrícula para no tener problemas
                                        posteriores.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
@section('containerclass','aside-bright aside-in')
@section('aside')
    <ul class="nav nav-tabs nav-justified">
        <li class="active">
            <a href="#tab_configuraciones" data-toggle="tab" aria-expanded="true">
                <i class="pli-gear icon-lg icon-fw"></i> Datos
            </a>
        </li>
        <li class="">
            <a href="#tab_reportes" data-toggle="tab" aria-expanded="true">
                <i class="pli-project icon-lg icon-fw"></i> Reportes
            </a>
        </li>
        <li class="">
            <a href="#tab_validacion" data-toggle="tab" aria-expanded="false">
                <i class="pli-check-2 icon-lg icon-fw"></i> Validación
            </a>
        </li>
    </ul>
    <div class="tab-content">
        <div class="tab-pane fade  active in" id="tab_configuraciones">
            <ul class="list-group bg-trans">
                <li class="list-group-item list-item-sm">
                    <h4 class="list-group-item-heading ">Estudiante @{{ promedios.condicion }}</h4>

                    <p class="list-group-item-text">Puede llevar hasta <b>@{{ promedios.creditos_posibles }}</b>
                        créditos</p>
                </li>
                <li class="list-group-item list-item-sm">
                    <h5 class="list-group-item-heading">Ciclo máximo que puede cursar:</h5>

                    <p class="list-group-item-text">@{{ ciclo_maximo_romano }}</p>
                </li>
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
            <hr>
            <ul class="list-group bg-trans">
                <!--li class="list-group-item list-item-sm">
                    <h5 class="list-group-item-heading ">Monto de matrícula</h5>

                    <p class="list-group-item-text">S/ {{sprintf('%.2f',config('settings.monto_matricula'))}}</p>
                </li>
                <li class="list-group-item list-item-sm">
                    <h5 class="list-group-item-heading ">Monto por crédito</h5>

                    <p class="list-group-item-text">S/ {{sprintf('%.2f',config('settings.monto_creditos'))}}</p>
                </li-->
                <li class="list-group-item list-item-sm">
                    <h5 class="list-group-item-heading">Se permiten adelantar cursos:</h5>

                    @if(config('settings.permitir_adelantar_cursos'))
                        <div class="label label-success">Sí</div>
                    @else
                        <div class="label label-danger">No</div>
                    @endif
                </li>
                <!--li class="list-group-item list-item-sm">
                    <h5 class="list-group-item-heading">Cursos máximos que puede llevar:</h5>

                    <p class="list-group-item-text">{{config('settings.numero_maximo_cursos')}}</p>
                </li-->
            </ul>
        </div>
        <div class="tab-pane fade in" id="tab_reportes">
            @include('app.alumno._show.reportes', ['alumno'=>$alumno, 'semestre' => null])
        </div>
        <div class="tab-pane fade" id="tab_validacion">
            @if (guard()=='admin')
                <div class="row text-center mar-top">
                    <div class="col-md-12">
                       {{-- <button class="btn btn-info btn-lg hidden-print"
                                v-if="!validado"
                                v-on:click="verificar()">
                            <i class="pli-security-check"></i> Validar Matrícula
                        </button>
                        <button class="btn btn-bordered-danger btn-hover-danger btn-lg hidden-print"
                                v-else
                                v-on:click="verificar()">
                            <i class="pli-unlock"></i> Quitar validación
                        </button>--}}
                    </div>
                </div>
                <hr>
                <div class="row" style="padding-left: 5px; padding-right: 5px">
                    <div class="col-md-12">
                     {{--  <div class="form-group">
                            <label for="boleta_matricula" class="control-label">Boleta de matrícula:</label>
                            <table class="table table-condensed table-bordered">
                                <thead>
                                <tr>
                                    <th>Núm./Desc.</th>
                                    <th>Monto</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-if="boleta_matricula">
                                    <td class="mar-no">
                                        <input type="text" class="form-control" id="boleta_matricula1"
                                               name="boleta_matricula" v-model="boleta_matricula.numero">
                                    </td>
                                    <td class="mar-no">
                                        <input type="number" class="form-control" id="boleta_matricula2"
                                               name="boleta_matricula" step="any"
                                               v-model="boleta_matricula.monto">
                                    </td>
                                </tr>
                                </tbody>
                            </table>

                        </div>--}}
                    </div>

                </div>
                <div class="row" style="padding-left: 5px; padding-right: 5px">
                    <div class="col-md-12">
                        {{--
                        <div class="form-group">
                            <label for="boleta_matricula" class="control-label">Boletas de créditos:</label>

                            <button class="btn btn-xs btn-primary btn-icon fa fa-plus"
                                    @click.prevent="agregarBoleta()"></button>
                            <table class="table table-condensed table-bordered">
                                <thead>
                                <tr>
                                    <th>Núm./Desc.</th>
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

                        --}}
                        <div class="alert alert-info">
                            <h4>La validación de matrícula se activará en breve</h4>
                        </div>
                    </div>
                </div>
                <div class="row" style="padding-left: 5px; padding-right: 5px">
                 {{--   <div class="col-md-9">
                        <button class="btn btn-bordered-primary btn-hover-primary btn-labeled fa fa-save hidden-print"
                                v-on:click="guardarBoleta()">
                            Guardar
                        </button>
                    </div>
                    <div class="col-md-3 text-right">
                        <button class="btn btn-bordered-danger btn-hover-danger btn-icon fa fa-trash hidden-print"
                                v-on:click="eliminarBoleta()"></button>
                    </div>--}}
                </div>
                <hr>
            @endif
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
            el: "#container",
            data: {
                cursos: [],
                convalidando: false,
                validado: false,
                justificacion_especiales: '',
                boleta_matricula: {},
                boletas_creditos: [],
                creditos_maximos: 11,
                curricula: {
                    vigente: false,
                    curricula: '00'
                },
                mostrar_especiales: false,
                sin_restricciones_horario: false,
                sin_restricciones_capacidad: false,
                matricula_excepcional: false,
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
                        this.justificacion_especiales = response.data.justificacion;
                        this.ciclo_maximo = response.data.ciclo_maximo;
                        this.estado_alumno = response.data.estado_alumno;
                        this.curricula = response.data.curricula;
                        $("#panel_matricula").niftyOverlay('hide');
                        Vue.nextTick(function () {
                            $('[data-toggle="tooltip"]').tooltip();
                        });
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
                        curso.modificable = response.data.rendimiento.modificable;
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
                guardarJustificacion: function () {
                    var self = this;
                    swal({
                            title: "Guardar justificación",
                            text: "¿Está seguro de que desea guardar esta justificación? La matrícula especial se habilitará.",
                            type: "warning",
                            showCancelButton: true,
                            closeOnConfirm: false,
                            cancelButtonText: 'Cancelar',
                            confirmButtonText: 'Guardar',
                            showLoaderOnConfirm: true
                        }, function () {
                            self.$http.post('/api/alumno/{{$alumno->getId()}}/justificacion_especial', {
                                justificacion: self.justificacion_especiales
                            }).then(function (response) {
                                swal('Completado', response.data.message, 'success');
                                this.inicializaCursos();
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
                    }).catch(function (response) {
                        swal('Error', response.data ? response.data.message : '', 'error');
                    });
                },
                romanize: function (num) {
                    if (isNaN(num))
                        return NaN;
                    let digits = String(+num).split(""),
                        key = ["", "C", "CC", "CCC", "CD", "D", "DC", "DCC", "DCCC", "CM",
                            "", "X", "XX", "XXX", "XL", "L", "LX", "LXX", "LXXX", "XC",
                            "", "I", "II", "III", "IV", "V", "VI", "VII", "VIII", "IX"],
                        roman = "",
                        i = 3;
                    while (i--)
                        roman = (key[+digits.pop() + (i * 10)] || "") + roman;
                    return Array(+digits.join("") + 1).join("M") + roman;
                },
                convalidar: function(){
                    this.convalidando = !this.convalidando;

                    this.$http.post($("#ruta_actualizar_curriculas").val()).then(function (response) {
                        this.inicializaCursos();
                        Vue.nextTick(function () {
                            $('[data-toggle="tooltip"]').tooltip();
                        });
                    }).catch(function (response) {
                        swal('No permitido', response.data.mensaje, 'error');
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
                ciclo_maximo_romano: function () {
                    return this.romanize(this.ciclo_maximo);
                }
            }
        })
    </script>
@endsection