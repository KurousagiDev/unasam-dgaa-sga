@extends('layout.principal')
@section('pagetitle', 'Solicitud y clasificación de cursos - ' . $escuela->nombre . ' - Currícula ' . $curricula)
@section('title')
    <h1 class="page-header text-overflow">Solicitud y clasificación de cursos</h1>
@endsection
@section('breadcrumb')
    <li>{{ $escuela->nombre }}</li>
    <li class="active">{{ $curricula }}</li>
@endsection
@section('content')
    <div class="row" id="app">
        <div class="panel">
            <div class="panel-heading">
                <h3 class="panel-title">Lista de cursos</h3>
            </div>
            <div class="panel-body">
                <div class="row">
                    <div class="col-xs-9">
                        <div class="alert alert-info">

                            <h4>Registro y selección de cursos para el retorno gradual.</h4>
                            RVM N°015 -2022-MINEDU "Orientaciones para la implementación del retorno gradual a la presencialidad y/o semipresencialidad del servicio
                            educativo superior universitario en el
                            marco de la emergencia sanitaria por la Covid-19
                        </div>
                    </div>
                    <div class="col-xs-3">
                        <button class="btn btn-mint btn-block" @click="validarSolicitudes" :disabled="validado" v-if="!validado">
                            <i class="fa fa-check"></i> <br>
                            Validar solicitudes</button>
                        <div class="alert alert-success text-center" v-else>
                            <div class=""> <i class="fa fa-check"></i> <br> Validado correctamente</div>
                        </div>
                    </div>
                </div>
                <div class="row">

                    <input type="hidden" id="ruta_api_requerimiento" value="{{ route('api.escuela.curso_semestre.index', $escuela->id) }}">
                    <input type="hidden" id="semestre_actual" value="{{ $semestre }}">

                    <div class="col-md-4">
                        <h5 class="text-thin">Escuela</h5>
                        <select class="form-control" name="escuela_id" id="escuela_id" v-model="escuela_id">
                            @foreach ($escuelas as $e)
                                <option value="{{ $e->id }}">{{ $e->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <h5 class="text-thin">Currícula</h5>
                        <select class="form-control" name="curricula" id="curricula"
                                v-model="curricula_id">
                            @foreach ($curriculas as $c)
                                <option value="{{ $c->Curricula }}">{{ $c->Curricula }}{{ $c->Vigente ? ' - Vigente' : '' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <h5>&nbsp;</h5>
                        <a :href="'/escuela/' + escuela_id + '/virtuales?curricula=' + curricula_id"
                           class="btn btn-default">Seleccionar
                        </a>
                    </div>
                    <div class="col-md-2">
                        <h5>&nbsp;</h5>
                        <div class="checkbox">
                            <input id="habilitar_solicitudes" class="magic-checkbox" type="checkbox"
                                   v-model="habilitar_solicitudes">
                            <label for="habilitar_solicitudes">Habilitar solicitudes</label>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-md-8">
                        <h4 class="text-thin">Sílabos</h4>
                    </div>
                    <div class="col-md-4 text-right">
                        <button class="btn btn-default" @click="iniciarTabla">Opciones de exportación</button>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 table-responsive">
                        <table class="table table-condensed table-bordered table-striped" id="tabla_silabos" style="font-size: 11px">
                            <thead>
                                <tr>
                                    <th rowspan="2">N</th>
                                    <th rowspan="2">Código</th>
                                    <th rowspan="2">Cur.</th>
                                    <th rowspan="2">Curso</th>
                                    <th rowspan="2">Ciclo</th>
                                    <th rowspan="2">Créd.</th>
                                    <th rowspan="2">Tipo</th>
                                    <th rowspan="2">Departamento</th>
                                    <th colspan="8" class="text-center">Matriculados</th>
                                    <th rowspan="2" class="text-center">Ingresantes</th>
                                    <th rowspan="2">Modalidad</th>
                                    <!--th>Formato</th-->
                                    <th rowspan="2" class="text-center">Prediccion de <br> matriculados</th>
                                    <th rowspan="2">Solicitar</th>
                                </tr>
                                <tr>
                                    <th class="text-center" colspan="2">2021-2</th>
                                    <th class="text-center" colspan="2">2022-1</th>
                                    <th class="text-center" colspan="2">2022-2</th>
                                    <th class="text-center" colspan="2">2023-1</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="curso in cursos">
                                    <td>@{{ curso.n }}</td>
                                    <td>@{{ curso.codigo }}</td>
                                    <td>@{{ curso.curricula }}</td>
                                    <td>@{{ curso.nombre }}</td>
                                    <td>@{{ curso.ciclo.romano }}</td>
                                    <td>@{{ curso.numero_creditos }}</td>
                                    <td>@{{ curso.tipo }}</td>
                                    <td>@{{ curso.departamento.nombre }}</td>
                                    <td class="text-center"><b>@{{ curso.alumnos_2021_2 }}</b></td>
                                    <td class="text-center"><span v-if="curso.alumnos_2021_2" data-toggle="tooltip" class="add-tooltip badge badge-default"
                                              :data-original-title="curso.alumnos_aprobados_2021_2 + ' aprobados de ' + curso.alumnos_2021_2 + ' matriculados'">@{{ curso.porcentaje_2021_2 }}%</span>
                                    </td>
                                    <td class="text-center"><b>@{{ curso.alumnos_2022_1 }}</b></td>
                                    <td class="text-center"><span v-if="curso.alumnos_2022_1" data-toggle="tooltip" class="add-tooltip badge badge-default"
                                              :data-original-title="curso.alumnos_aprobados_2022_1 + ' aprobados de ' + curso.alumnos_2022_1 + ' matriculados'">@{{ curso.porcentaje_2022_1 }}%</span>
                                    </td>
                                    <td class="text-center"><b>@{{ curso.alumnos_2022_2 }}</b></td>
                                    <td class="text-center"><span v-if="curso.alumnos_2022_2" data-toggle="tooltip" class="add-tooltip badge badge-default"
                                              :data-original-title="curso.alumnos_aprobados_2022_2 + ' aprobados de ' + curso.alumnos_2022_2 + ' matriculados'">@{{ curso.porcentaje_2022_2 }}%</span>
                                    </td>
                                    <td class="text-center"><b>@{{ curso.alumnos_2023_1 }}</b></td>
                                    <td class="text-center"><span v-if="curso.alumnos_2023_1" data-toggle="tooltip" class="add-tooltip badge badge-default"
                                              :data-original-title="curso.alumnos_aprobados_2023_1 + ' aprobados de ' + curso.alumnos_2023_1 + ' matriculados'">@{{ curso.porcentaje_2023_1 }}%</span>
                                    </td>
                                    <td class="text-center"><b>@{{ curso.ingresantes }}</b></td>
                                    <td class="text-center pad-no">
                                        <select :disabled="curso.loading || validado" class="form-control input-sm" id="virtual" name="virtual"
                                                v-model="curso.virtual" @change="actualizaEstadoCurso(curso)">
                                            <option :value="0">Presencial</option>
                                            <option :value="1">No presencial</option>
                                            <option :value="2">Semipresencial</option>
                                        </select>
                                    </td>
                                    <td class="text-center" style="padding: 0 10px">
                                        <input v-if="!validado" :disabled="curso.loading" type="number" class="form-control input-sm"
                                               v-model.lazy="curso.prediccion_matriculados"
                                               @change="actualizaEstadoCurso(curso)">
                                        <span v-else>@{{ curso.prediccion_matriculados }}</span>
                                    </td>
                                    <td>
                                        <button :disabled="!habilitar_solicitudes && (curso.loading || validado)" v-if="curso.solicitado" class="btn btn-xs btn-success"
                                                @click="eliminarSolicitud(curso)">
                                            <i class=" fa fa-check"></i> Ofertado
                                        </button>
                                        <button :disabled="!habilitar_solicitudes && (curso.loading || validado)" v-else class="btn btn-xs btn-bordered-danger bord-no"
                                                @click="solicitarCurso(curso)">
                                            <i class=" fa fa-edit"></i> No ofertado
                                        </button>
                                    </td>
                                    <!--td v-if="curso.formato.length == ''">Seleccione formato</td-->
                                </tr>
                            </tbody>
                        </table>
                    </div>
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
                escuela_id: '{{ $escuela->id }}',
                curricula_id: '{{ $curricula }}',
                cursos: [],
                ruta_api: '',
                semestre_actual: '',
                habilitar_solicitudes: false,
                loading: false,
                validado: false
            },
            ready: function() {
                this.obtenerDatos();
                this.ruta_api = $("#ruta_api_requerimiento").val();
                this.semestre_actual = $("#semestre_actual").val();
            },
            methods: {
                obtenerDatos() {
                    this.$http.get('/api/escuela/' + this.escuela_id + '/virtuales/' + this.curricula_id).then(function(response) {
                        this.cursos = response.data.cursos;
                        this.validado = response.data.validado;
                        this.$nextTick(function() {
                            $('[data-toggle="tooltip"]').tooltip();
                        });
                    });
                },
                actualizaEstadoCurso(curso) {
                    let virtual = curso.virtual;
                    let prediccion_matriculados = curso.prediccion_matriculados;
                    curso.loading = true;
                    this.$http.post('/api/escuela/' + this.escuela_id + '/virtuales', {
                        curso_id: curso.id,
                        virtual: curso.virtual,
                        prediccion_matriculados: curso.prediccion_matriculados
                    }).then(function(response) {
                        curso.virtual = responde.data.curso.virtual;
                        curso.prediccion_matriculados = responde.data.curso.prediccion_matriculados;
                        curso.loading = false;
                    }).error(function(response) {
                        curso.virtual = virtual;
                        curso.prediccion_matriculados = prediccion_matriculados;
                        curso.loading = false;
                        swal('Error', response.data ? response.data.mensaje : 'Proceso de requerimientos terminado', 'error');
                    });
                },
                quitar(curso) {
                    this.$http.delete('/api/escuela/' + this.escuela_id + '/virtuales/' + curso.id).then(function(response) {
                        curso.virtual = false;
                    });
                },
                iniciarTabla() {
                    ("#tabla_silabos").DataTable();
                },
                solicitarCurso: function(curso) {
                    curso.loading = true;
                    this.$http.post(this.ruta_api, {
                        id: curso.id,
                        semestre: this.semestre_actual
                    }).then(function(response) {
                        curso.solicitado = true;
                        curso.loading = false;
                        curso.curso_semestre_id = response.data.oferta.id;
                    }).catch(function(response) {
                        swal('Error', response.data ? response.data.mensaje : 'Proceso de oferta terminado', 'error');
                        curso.loading = false;
                    });
                },
                eliminarSolicitud: function(curso) {
                    curso.loading = true;

                    this.$http.delete(this.ruta_api + '/' + curso.curso_semestre_id).then(function(response) {
                        curso.solicitado = false
                        curso.loading = false;
                    }).catch(function(response) {
                        swal('Error', response.data.mensaje, 'error');
                        curso.loading = false;
                    });
                },
                validarSolicitudes: function() {
                    this.loading = true;
                    this.$http.post(this.ruta_api + '/validar', {
                        semestre: this.semestre_actual
                    }).then(function(response) {
                        this.loading = false;
                        this.validado = response.data.validado;
                        swal('Completado', 'Solicitudes de curso validadas correctamente', 'success');
                    }).catch(function(response) {
                        swal('Error', response.data.mensaje, 'error');
                        this.loading = false;
                    });
                }
            }
        });
    </script>
@endsection

@section('css')
    <style>
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            /* display: none; <- Crashes Chrome on hover */
            -webkit-appearance: none;
            margin: 0;
            /* <-- Apparently some margin are still there even though it's hidden */
        }

        td {
            vertical-align: middle !important;
        }
    </style>
@endsection
