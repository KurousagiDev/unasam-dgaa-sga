@extends('layouts.nifty3.app')
@section('breadcrumb')
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent p-0">
                <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none">Inicio</a></li>
                <li class="breadcrumb-item"><a href="{{ url('/escuela') }}" class="text-decoration-none">{{ $escuela->nombre }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">Solicitud y clasificación de cursos — {{ $curricula }}</li>
            </ol>
        </nav>
        <h1 class="page-title mb-1 mt-3 display-6 fw-bold">Solicitud y clasificación de cursos</h1>
        <p class="lead">{{ $escuela->nombre }} — Currícula {{ $curricula }}</p>
@endsection
@section('content')
    <style>
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        td { vertical-align: middle !important; }
        .curso-cell-compact { max-width: 14rem; line-height: 1.25; }
    </style>
    <div class="row" id="app">
        <div class="col-12">
            <div class="card border">
                <div class="card-header">
                    <h5 class="card-title mb-0">Lista de cursos</h5>
                </div>
                <div class="card-body">
                    <div class="row g-2 align-items-end">

                        <input type="hidden" id="ruta_api_requerimiento" value="{{ route('api.escuela.curso_semestre.index', $escuela->id) }}">
                        <input type="hidden" id="semestre_actual" value="{{ $semestre }}">
                        <input type="hidden" id="administrador" value="{{ user()->administrador() ? '1' : '0' }}">

                        <div class="col-md-4">
                            <label for="escuela_id" class="form-label fw-normal">Escuela</label>
                            <select class="form-select" name="escuela_id" id="escuela_id" v-model="escuela_id">
                                @foreach ($escuelas as $e)
                                    <option value="{{ $e->id }}">{{ $e->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="curricula" class="form-label fw-normal">Currícula</label>
                            <select class="form-select" name="curricula" id="curricula" v-model="curricula_id">
                                @foreach ($curriculas as $c)
                                    <option value="{{ $c->Curricula }}">{{ $c->Curricula }}{{ $c->Vigente ? ' - Vigente' : '' }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <a :href="'/escuela/' + escuela_id + '/virtuales?curricula=' + curricula_id"
                               class="btn btn-secondary">Seleccionar</a>
                        </div>
                        <div class="col-md-2" >
                            <div class="form-check" v-if="administrador">
                                <input id="habilitar_solicitudes" class="form-check-input" type="checkbox" v-model="habilitar_solicitudes">
                                <label class="form-check-label" for="habilitar_solicitudes">Habilitar solicitudes</label>
                            </div>
                        </div>
                        <div class="col-md-2">
                                <button class="btn btn-primary w-100 fs-5" @click="validarSolicitudes" :disabled="validado" v-if="!validado">
                                    <i class="pli-check"></i> <br>
                                    Validar solicitudes</button>
                                <div class="alert alert-success text-center mb-0" v-else>
                                    <i class="pli-check"></i> <br> Validado correctamente
                                </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row mb-2">
                        <div class="col-md-8">
                            <h5 class="fw-normal">Sílabos</h5>
                        </div>
                        <div class="col-md-4 text-end">
                            <button class="btn btn-secondary btn-sm" @click="iniciarTabla">Opciones de exportación</button>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 table-responsive">
                            <table class="table table-sm table-bordered table-striped" id="tabla_silabos" style="font-size: 11px">
                            <thead>
                                <tr>
                                    <th rowspan="2">N</th>
                                    <th rowspan="2" class="text-nowrap">Código / Cur. / Curso</th>
                                    <th rowspan="2" class="text-center">Ciclo</th>
                                    <th rowspan="2" class="text-center">Créd.</th>
                                    <th rowspan="2" class="text-center">Tipo</th>
                                    <th rowspan="2">Departamento</th>
                                    <th colspan="6" class="text-center">Matriculados</th>
                                    <th rowspan="2" class="text-center">Ingresantes</th>
                                    <th rowspan="2">Solicitar</th>
                                </tr>
                                <tr>
                                    <th class="text-center" colspan="2">2025-1</th>
                                    <th class="text-center" colspan="2">2025-2</th>
                                    <th class="text-center" colspan="2">2026-1</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="curso in cursos">
                                    <td class="align-middle text-center">@{{ curso.n }}</td>
                                    <td class="align-middle">
                                        <div class="d-flex flex-column gap-0 lh-sm curso-cell-compact">
                                            <span class="fw-bold text-dark">@{{ curso.nombre }}</span>
                                            <span class="text-muted small">@{{ curso.curricula }}
                                            <span class="text-muted" style="font-size: 0.7rem">@{{ curso.codigo }}</span></span>
                                        </div>
                                    </td>
                                    <td class="text-center">@{{ curso.ciclo.romano }}</td>
                                    <td class="text-center">@{{ curso.numero_creditos }}</td>
                                    <td class="text-center">@{{ curso.tipo }}</td>
                                    <td>@{{ curso.departamento.nombre }}</td>
                                    <td class="text-center"><b>@{{ curso.alumnos_1 }}</b></td>
                                    <td class="text-center"><span v-if="curso.alumnos_1" data-bs-toggle="tooltip" class="badge bg-secondary"
                                              :data-bs-title="curso.alumnos_aprobados_1 + ' aprobados de ' + curso.alumnos_1 + ' matriculados'">@{{ curso.porcentaje_1 }}%</span>
                                    </td>
                                    <td class="text-center"><b>@{{ curso.alumnos_2 }}</b></td>
                                    <td class="text-center"><span v-if="curso.alumnos_2" data-bs-toggle="tooltip" class="badge bg-secondary"
                                              :data-bs-title="curso.alumnos_aprobados_2 + ' aprobados de ' + curso.alumnos_2 + ' matriculados'">@{{ curso.porcentaje_2 }}%</span>
                                    </td>
                                    <td class="text-center"><b>@{{ curso.alumnos_3 }}</b></td>
                                    <td class="text-center"><span v-if="curso.alumnos_3" data-bs-toggle="tooltip" class="badge bg-secondary"
                                              :data-bs-title="curso.alumnos_aprobados_3 + ' aprobados de ' + curso.alumnos_3 + ' matriculados'">@{{ curso.porcentaje_3 }}%</span>
                                    </td>
                                    <td class="text-center"><b>@{{ curso.ingresantes }}</b></td>
                                    <td class="text-center">
                                        <template v-if="curso.solicitable || (administrador && habilitar_solicitudes)">
                                            <button :disabled="!habilitar_solicitudes && (curso.loading || validado)" v-if="curso.solicitado" class="btn btn-sm btn-success"
                                                    @click="eliminarSolicitud(curso)">
                                                <i class="pli-check"></i> Ofertado
                                            </button>
                                            <button :disabled="!habilitar_solicitudes && (curso.loading || validado)" v-else class="btn btn-sm btn-outline-danger"
                                                    @click="solicitarCurso(curso)">
                                                <i class="pli-edit"></i> No ofertado
                                            </button>
                                        </template>
                                        <span v-else class="text-muted">—</span>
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
        (function() {
            const token = document.head.querySelector('meta[name="csrf-token"]');
            if (token) axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content;
            axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

            Vue.createApp({
                data() {
                    return {
                        escuela_id: '{{ $escuela->id }}',
                        curricula_id: '{{ $curricula }}',
                        cursos: [],
                        ruta_api: '',
                        semestre_actual: '',
                        habilitar_solicitudes: false,
                        administrador: false,
                        loading: false,
                        validado: false
                    };
                },
                mounted() {
                    this.ruta_api = document.getElementById('ruta_api_requerimiento').value;
                    this.semestre_actual = document.getElementById('semestre_actual').value;
                    this.administrador = document.getElementById('administrador').value === '1';
                    this.obtenerDatos();
                },
                methods: {
                    obtenerDatos() {
                        const vm = this;
                        axios.get('/api/escuela/' + this.escuela_id + '/virtuales/' + this.curricula_id).then(function(response) {
                            vm.cursos = response.data.cursos;
                            vm.validado = response.data.validado;
                            vm.$nextTick(function() {
                                if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
                                    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function(node) {
                                        new bootstrap.Tooltip(node);
                                    });
                                }
                            });
                        });
                    },
                    actualizaEstadoCurso(curso) {
                        const virtual = curso.virtual;
                        const prediccion_matriculados = curso.prediccion_matriculados;
                        const vm = this;
                        curso.loading = true;
                        axios.post('/api/escuela/' + this.escuela_id + '/virtuales', {
                            curso_id: curso.id,
                            virtual: curso.virtual,
                            prediccion_matriculados: curso.prediccion_matriculados
                        }).then(function(response) {
                            curso.virtual = response.data.curso.virtual;
                            curso.prediccion_matriculados = response.data.curso.prediccion_matriculados;
                            curso.loading = false;
                        }).catch(function(response) {
                            curso.virtual = virtual;
                            curso.prediccion_matriculados = prediccion_matriculados;
                            curso.loading = false;
                            swal('Error', response.data && response.data.message ? response.data.message : 'Proceso de requerimientos terminado', 'error');
                        });
                    },
                    quitar(curso) {
                        axios.delete('/api/escuela/' + this.escuela_id + '/virtuales/' + curso.id).then(function() {
                            curso.virtual = false;
                        });
                    },
                    iniciarTabla() {
                        if (typeof $ !== 'undefined' && $.fn.DataTable) {
                            $('#tabla_silabos').DataTable();
                        }
                    },
                    solicitarCurso(curso) {
                        const vm = this;
                        curso.loading = true;
                        axios.post(this.ruta_api, { id: curso.id, semestre: this.semestre_actual })
                            .then(function(response) {
                                curso.solicitado = true;
                                curso.loading = false;
                                curso.curso_semestre_id = response.data.oferta.id;
                            })
                            .catch(function({response}) {
                                curso.loading = false;
                                Swal.fire('Error', response.data && response.data.message2 ? response.data.message2 : 'Proceso de oferta terminado', 'error');
                            });
                    },
                    eliminarSolicitud(curso) {
                        const vm = this;
                        curso.loading = true;
                        axios.delete(this.ruta_api + '/' + curso.curso_semestre_id)
                            .then(function() {
                                curso.solicitado = false;
                                curso.loading = false;
                            })
                            .catch(function({response}) {
                                Swal.fire('Error', response.data && response.data.message2 ? response.data.message2 : 'Error', 'error');
                                curso.loading = false;
                            });
                    },
                    validarSolicitudes() {
                        const vm = this;
                        this.loading = true;
                        axios.post(this.ruta_api + '/validar', { semestre: this.semestre_actual })
                            .then(function(response) {
                                vm.loading = false;
                                vm.validado = response.data.validado;
                                if (typeof swal !== 'undefined') swal('Completado', 'Solicitudes de curso validadas correctamente', 'success');
                            })
                            .catch(function(response) {
                                if (typeof swal !== 'undefined') swal('Error', response.data && response.data.mensaje ? response.data.mensaje : 'Error', 'error');
                                vm.loading = false;
                            });
                    }
                }
            }).mount('#app');
        })();
    </script>
@endsection
