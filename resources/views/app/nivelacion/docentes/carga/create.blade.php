@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Propuesta de precarga docente
        <small>Para el semestre 2017-1</small>
    </h1>
@endsection
@section('content')
    <div class="row" id="app">
        <div class="col-md-9">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">Listado de cursos que pueden ser propuestos como precarga</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12  table-responsive">
                            <input type="hidden" value="{{$cursos}}" id="cursos">
                            <input type="hidden" value="{{$cursos_alternativos}}" id="cursos_alternativos">
                            <table class="table table-hover table-condensed" id="table_teoria"
                                   style="width: 100%; font-size: 11px">
                                <thead>
                                <tr class="bg-gray-dark">
                                    <th>Escuela</th>
                                    <th>Código</th>
                                    <th>Curr.</th>
                                    <th>Curso</th>
                                    <th>Ciclo</th>
                                    <th>H.T.</th>
                                    <th>H.P.</th>
                                    <th>Sem.</th>
                                    <th>T</th>
                                    <th>P</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="curso in cursos"
                                    :class="{'info' : curso.teoria_activo || curso.practica_activo}">
                                    <td style="white-space: nowrap;">@{{curso.nombre_escuela}}</td>
                                    <td style="white-space: nowrap;">@{{curso.curso}}</td>
                                    <td>@{{curso.curricula}}</td>
                                    <td style="white-space: nowrap;"><b>@{{curso.nombre_curso}}</b></td>
                                    <td>@{{curso.ciclo}}</td>
                                    <td class="text-right">@{{curso.horas_teoria}}</td>
                                    <td class="text-right">@{{curso.horas_practica}}</td>
                                    <td>
                                        <span class="label label-success"
                                              v-if="curso.semestre">@{{curso.semestre}}</span>
                                    </td>
                                    <td>
                                        <button class="btn btn-xs"
                                                @click.prevent="toggleTipoHora(curso, 'teoria_activo','horas_teoria')"
                                                v-if="!horasCompletadas || curso.teoria_activo"
                                                :class="{'btn-default': !curso.teoria_activo,'btn-mint': curso.teoria_activo}">
                                            T
                                        </button>
                                    </td>
                                    <td>
                                        <button class="btn btn-xs"
                                                @click.prevent="toggleTipoHora(curso, 'practica_activo','horas_practica')"
                                                v-if="!horasCompletadas || curso.practica_activo"
                                                :class="{'btn-default': !curso.practica_activo,'btn-danger': curso.practica_activo}">
                                            P
                                        </button>
                                    </td>
                                </tr>
                                </tbody>
                                <tfoot>
                                <tr>
                                    <td colspan="5" class="text-right text-bold">Total:</td>
                                    <td class="text-right text-bold">@{{ sumarHorasTeoria }}</td>
                                    <td class="text-right text-bold">@{{ sumarHorasPractica }}</td>
                                    <td class="text-right text-bold" colspan="3">Horas
                                        totales: @{{ sumarHorasPractica + sumarHorasTeoria }}</td>
                                </tr>
                                <tr>
                                    <td colspan="8" class="text-center text-bold"><h4>Otros cursos</h4></td>
                                </tr>
                                <tr>
                                    <td colspan="4" class="text-right text-bold">
                                        <select v-model="curso_alternativo" id="cursos_alternativos"
                                                class="form-control" v-selectjson="curso_alternativo" style="width: 100%">
                                            <option :value="curso | json" v-for="curso in cursos_alternativos">
                                                @{{ curso.nombre_escuela }} |  @{{ curso.curso }} |
                                                @{{ curso.curricula }} | @{{ curso.nombre_curso }}</option>
                                        </select>
                                    </td>
                                    <td class="text-right text-bold">@{{ curso_alternativo.ciclo }}</td>
                                    <td class="text-right text-bold">@{{ curso_alternativo.horas_teoria }}</td>
                                    <td class="text-right text-bold">@{{ curso_alternativo.horas_practica }}</td>
                                    <td class="text-right text-bold" colspan="3">
                                        <button class="btn btn-icon fa fa-plus btn-default btn-hover-primary"
                                                @click.prevent="agregarCursoAlternativo(curso_alternativo)">
                                        </button>
                                    </td>
                                </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="row">
                <div class="panel panel-bordered-primary">
                    <div class="panel-heading">
                        <h3 class="panel-title">Validación</h3>
                    </div>
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-12">
                                <p><b>Horas totales: @{{ sumarHorasPractica + sumarHorasTeoria }}</b></p>
                                <button @click.prevent="guardarPreCarga()"
                                        :disabled="sumarHorasPractica + sumarHorasTeoria == 0"
                                        class="btn btn-default btn-hover-primary btn-labeled fa fa-save">Proponer
                                    precarga
                                </button>
                                <p>Seleccione el botón <b>Proponer precarga</b> cuando esté conforme con su carga
                                    seleccionada.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="panel panel-bordered-primary">
                    <div class="panel-heading">
                        <h3 class="panel-title">Instrucciones de llenado</h3>
                    </div>
                    <div class="panel-body">
                        <div class="row" style="font-size: 12px">
                            <p>
                                Para realizar su propuesta de carga académica, ubique el curso que desea proponer como
                                su carga y seleccione si desea dictar las horas de teoría, práctica o ambas
                                haciendo click sobre los botones T (Teoría) o P (Práctica).
                            </p>

                            <p><b>
                                    Cuando los botones T o P estén marcados de color,
                                    significa que usted propone dictar las horas seleccionadas de ese curso.
                                </b></p>

                            <p>Seleccione la opción "Proponer precarga" cuando este satisfecho con sus elecciones.</p>
                            <hr>
                            {{Carbon::setLocale('es')}}
                            <h4>
                                El ingreso de propuestas de precarga cerrará el día 13 de febrero, 13:00:00
                                <b>
                                    ({{Carbon::parse('2017-02-13 13:00:00')->diffForHumans()}})
                                </b>
                            </h4>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
@section('css')
    <link rel="stylesheet" href="{{asset('css/plugins/select2.css')}}">
    <style>
        .select2-results .select2-disabled, .select2-results__option[aria-disabled=true] {
            display: none;
        }
    </style>
@endsection
@section('js')
    <script src="{{asset('js/plugins/lodash.js')}}"></script>
    <script src="{{asset('js/plugins/select2.js')}}"></script>

    <script>
        new Vue({
            el: "#app",
            data: {
                cursos: [],
                cursos_alternativos: [],
                curso_alternativo: {}
            },
            ready: function () {
                var cursos = $("#cursos");
                var cursos_alternativos = $("#cursos_alternativos");
                this.cursos = JSON.parse(cursos.val());
                this.cursos_alternativos = JSON.parse(cursos_alternativos.val());
                cursos.remove();
                cursos_alternativos.remove();
            },
            methods: {
                toggleTipoHora: function (curso, criterio, horas) {
                    if ((parseInt(curso[horas]) + this.sumarHorasTeoria + this.sumarHorasPractica > 20) && !curso[criterio]) {
                        this.notify('danger', 'Error', 'Horas completadas, no puede seleccionar más cursos');
                        return;
                    }

                    curso[criterio] = !curso[criterio];
                },
                guardarPreCarga: function () {
                    var self = this;
                    swal({
                                title: "Propuesta de precarga",
                                text: "¿Está seguro de que desea proponer la carga seleccionada para el semestre 2017-1?",
                                type: "warning",
                                showCancelButton: true,
                                closeOnConfirm: false,
                                cancelButtonText: 'Cancelar',
                                confirmButtonText: 'Proponer precarga',
                                showLoaderOnConfirm: true
                            }, function () {
                                self.$http.post('.', {
                                    cursos: self.cursos
                                }).then(function () {
                                    swal({
                                        title: "Completado",
                                        text: "Su propuesta de precarga 2017-1 ha sido guardada. Gracias.",
                                        type: "success"
                                    }, function () {
                                        window.location = "./2017-1";
                                    });
                                }).catch(function (response) {
                                    swal('Error', 'Revise los datos seleccionados e intente nuevamente', 'error');
                                });
                            }
                    );
                },
                agregarCursoAlternativo: function (curso) {
                    this.cursos.push(curso);
                    this.cursos_alternativos.$remove(curso);
                }
            },
            computed: {
                sumarHorasTeoria: function () {
                    return _.sumBy(this.cursos, function (curso) {
                        if (curso.teoria_activo) {
                            return parseInt(curso.horas_teoria);
                        }
                        return 0;
                    });
                },
                sumarHorasPractica: function () {
                    return _.sumBy(this.cursos, function (curso) {
                        if (curso.practica_activo) {
                            return parseInt(curso.horas_practica);
                        }
                        return 0;
                    });
                },
                horasCompletadas: function () {
                    return this.sumarHorasPractica + this.sumarHorasTeoria >= 20;
                }
            }
        });
    </script>
@endsection

