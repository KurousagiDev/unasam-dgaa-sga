@extends('layout.principal')
@section('pagetitle', 'Trabajador por semestre')
@section('title')
    <h1 class="page-header text-overflow">Solicitud y clasificación de cursos</h1>
@endsection
@section('breadcrumb')
    <li>{{ $departamento->nombre }}</li>
@endsection
@section('content')
    <div class="row" id="app">
        <div class="panel">
            <div class="panel-heading">
                <h3 class="panel-title">Lista de cursos</h3>
            </div>
            <div class="panel-body">
                <div class="row">

                    <input type="hidden" id="ruta_api"
                        value="{{ route('api.departamento.trabajador_semestre.index', $departamento->id) }}">
                    <input type="hidden" id="semestre_actual" value="{{ $semestre }}">

                    <div class="col-md-4">
                        <h5 class="text-thin">Departamento</h5>
                        <select class="form-control" name="departamento_id" id="departamento_id" v-model="departamento_id">
                            @foreach ($departamentos as $e)
                                <option value="{{ $e->id }}">{{ $e->nombre }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <h5>&nbsp;</h5>
                        <a :href="'/departamentos/' + departamento_id + '/trabajador_semestre'"
                            class="btn btn-default">Seleccionar
                        </a>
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
                    <div class="col-md-2"></div>
                    <div class="col-md-8 table-responsive">
                        <table class="table table-condensed table-bordered table-striped table-hover" id="tabla_silabos"
                            style="font-size: 11px">
                            <thead>
                                <tr>
                                    <th>N</th>
                                    <th>Docente</th>
                                    <th>Solicitar</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(n, docente) in docentes">
                                    <td>@{{ n + 1 }}</td>
                                    <td>@{{ docente.nombre_completo }}</td>

                                    <td class="text-center">
                                        <button :disabled="docente.loading" v-if="docente.esta_seleccionado" class="btn btn-xs btn-success"
                                                @click="eliminarSolicitud(docente)">
                                            <i class=" fa fa-check"></i> Quitar
                                        </button>
                                        <button :disabled="docente.loading" v-else class="btn btn-xs btn-bordered-danger bord-no"
                                                @click="solicitarCurso(docente)">
                                            <i class=" fa fa-edit"></i> Seleccionar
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
                departamento_id: '{{ $departamento->id }}',
                docentes: [],
                ruta_api: '',
                semestre_actual: '',
                habilitar_solicitudes: false,
                loading: false,
                validado: false
            },
            ready: function() {
                this.obtenerDatos();
                this.ruta_api = $("#ruta_api").val();
                this.semestre_actual = $("#semestre_actual").val();
            },
            methods: {
                obtenerDatos() {
                    this.$http.get('/api/departamentos/' + this.departamento_id + '/trabajador_semestre').then(
                        function(response) {
                            this.docentes = response.data.docentes;
                            this.$nextTick(function() {
                                $('[data-toggle="tooltip"]').tooltip();
                            });
                        });
                },
                actualizaEstadoCurso(curso) {
                    let virtual = curso.virtual;
                    let prediccion_matriculados = curso.prediccion_matriculados;
                    curso.loading = true;
                    this.$http.post('/api/escuela/' + this.departamento_id + '/virtuales', {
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
                        swal('Error', response.data ? response.data.mensaje :
                            'Proceso de requerimientos terminado', 'error');
                    });
                },
                quitar(curso) {
                    this.$http.delete('/api/escuela/' + this.departamento_id + '/virtuales/' + curso.id).then(
                        function(response) {
                            curso.virtual = false;
                        });
                },
                iniciarTabla() {
                    ("#tabla_silabos").DataTable();
                },
                solicitarCurso: function(docente) {
                    docente.loading = true;
                    this.$http.post(this.ruta_api, {
                        trabajador_id: docente.id,
                        semestre_id: this.semestre_actual
                    }).then(function(response) {
                        docente.esta_seleccionado = true;
                        docente.loading = false;
                        docente.semestre_trabajador_id = response.data.id;
                    }).catch(function(response) {
                        swal('Error', response.data ? response.data.mensaje :
                            'Proceso de oferta terminado', 'error');
                            docente.loading = false;
                    });
                },
                eliminarSolicitud: function(docente) {
                    docente.loading = true;

                    this.$http.delete(this.ruta_api + '/' + docente.semestre_trabajador_id).then(function(response) {
                        docente.esta_seleccionado = false
                        docente.loading = false;
                    }).catch(function(response) {
                        swal('Error', response.data.mensaje, 'error');
                        docente.loading = false;
                    });
                },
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
