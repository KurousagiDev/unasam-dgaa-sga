@extends('layouts.nifty3.app')

@section('pagetitle', 'Solicitud de apertura de cursos - ' . $escuela->nombre)

@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent p-0">
            <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none">Inicio</a></li>
            <li class="breadcrumb-item"><a href="{{ url('/escuela') }}" class="text-decoration-none">{{ $escuela->nombre }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">Solicitud de apertura de cursos — {{ $semestre }}</li>
        </ol>
    </nav>
    <h1 class="page-title mb-1 mt-3 display-6 fw-bold">Solicitud de apertura de cursos</h1>
    <p class="lead">{{ $escuela->nombre }} — Semestre {{ $semestre }}{{ isset($curricula) && $curricula ? ' — ' . $curricula : '' }}</p>
@endsection

@section('content')
    <style>
        td { vertical-align: middle !important; }
        .curso-cell-compact { max-width: 14rem; line-height: 1.25; }
    </style>
    <div class="row" id="app">
        <div class="col-12">
            <div class="card border">
                <div class="card-header">
                    <h5 class="card-title mb-0">Solicitar apertura de cursos — {{ $escuela->nombre }}</h5>
                </div>
                <div class="card-body">
                    <input type="hidden" id="ruta_api_requerimiento" value="{{ route('api.escuela.requerimientos.index', $escuela->id) }}">
                    <input type="hidden" id="ruta_web_requerimiento" value="{{ route('escuela.requerimientos.index', $escuela->id) }}">
                    <input type="hidden" id="semestre_actual" value="{{ $semestre }}">
                    <div class="row g-2 align-items-end">
                        <div class="col-md-4">
                            <label for="escuela_id" class="form-label fw-bold">Escuela</label>
                            <select class="form-select" name="escuela_id" id="escuela_id" v-model="escuela_id">
                                @foreach ($escuelas as $e)
                                    <option value="{{ $e->escuela_id }}">{{ $e->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="semestre" class="form-label fw-bold">Semestre</label>
                            <select class="form-select" name="semestre" id="semestre" v-model="semestre_id">
                                @foreach ($semestres as $s)
                                    <option value="{{ $s->Semestre }}">{{ $s->Semestre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="curricula" class="form-label fw-bold">Currícula</label>
                            <select class="form-select" name="curricula" id="curricula" v-model="curricula_id">
                                @foreach ($curriculas as $c)
                                    <option value="{{ $c->Curricula }}">{{ $c->Curricula }}{{ $c->Vigente ? ' - Vigente' : '' }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <a :href="'/escuela/' + escuela_id + '/requerimientos?semestre=' + semestre_id + '&curricula=' + curricula_id"
                               class="btn btn-secondary">Seleccionar</a>
                        </div>
                        <div class="col-md-2 text-end">
                            <a class="btn btn-primary btn-sm" href="{{ route('escuela.requerimientos.index', [$escuela->id, 'pdf' => true, 'semestre' => $semestre]) }}">
                                <i class="pli-printer"></i> Imprimir
                            </a>
                        </div>
                        @if (user()->administrador())
                            <div class="col-md-2">
                                <label for="dictable" class="form-label">Mostrar no requeribles</label>
                                <select class="form-select" name="dictable" id="dictable" v-model="dictable">
                                    <option :value="true">No</option>
                                    <option :value="false">Sí</option>
                                </select>
                            </div>
                        @endif
                    </div>
                    <hr>
                    <div class="row mb-2">
                        <div class="col-12">
                            <h5 class="fw-normal">Cursos</h5>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 table-responsive">
                            <table id="tabla_cruces" class="table table-sm table-bordered table-striped" style="font-size: 11px; width: 100%">
                                <thead>
                                    <tr>
                                        <th class="text-center">N</th>
                                        <th class="text-nowrap">Código / Cur. / Curso</th>
                                        <th class="text-center text-nowrap">Ciclo</th>
                                        <th class="text-center text-nowrap">Créd.</th>
                                        <th class="text-center text-nowrap">T</th>
                                        <th class="text-center text-nowrap">HT</th>
                                        <th class="text-center text-nowrap">HP</th>
                                        <th>Departamento</th>
                                        <th class="text-center">Prematric.</th>
                                        <th class="text-center">Solicitar</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(curso, key) in cursosFiltrados" :key="key">
                                        <td class="align-middle text-center">@{{ key + 1 }}</td>
                                        <td class="align-middle">
                                            <div class="d-flex flex-column gap-0 lh-sm curso-cell-compact">
                                                <a :href="ruta_web + '/{{ $semestre }}?curso=' + curso.codigo + '&curricula=' + curso.curricula" class="fw-bold text-dark text-decoration-none">@{{ curso.curso }}</a>
                                                <span class="text-muted small">@{{ curso.curricula }}</span>
                                                <span class="text-muted" style="font-size: 0.7rem">@{{ curso.codigo }}</span>
                                            </div>
                                        </td>
                                        <td class="align-middle text-center">@{{ curso.ciclo }}</td>
                                        <td class="align-middle text-center">@{{ curso.creditos }}</td>
                                        <td class="align-middle text-center">@{{ curso.tipo_curso }}</td>
                                        <td class="align-middle text-center">@{{ curso.horas_teoria }}</td>
                                        <td class="align-middle text-center">@{{ curso.horas_practica }}@{{ curso.horas_reales == curso.horas_practica ? '' : ('(' + curso.horas_reales + ')') }}</td>
                                        <td class="align-middle">@{{ curso.departamento }}</td>
                                        <td class="align-middle text-center">@{{ curso.alumnos }}</td>
                                        <td class="align-middle text-center">
                                            <template v-if="!curso.critico || (curso.critico && criticosDictables)">
                                                <button v-if="curso.solicitado" class="btn btn-sm btn-success" @click="eliminarSolicitud(curso)">
                                                    <i class="pli-check"></i> Solicitado
                                                </button>
                                                <button v-else class="btn btn-sm btn-outline-danger" @click="solicitarCurso(curso)">
                                                    <i class="pli-edit"></i> No solicitado
                                                </button>
                                            </template>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script src="{{ asset('js/plugins/lodash.js') }}"></script>
    <script>
        (function() {
            const token = document.head.querySelector('meta[name="csrf-token"]');
            if (token) axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content;
            axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

            Vue.createApp({
                data() {
                    return {
                        cursos: [],
                        ruta_api: '',
                        ruta_web: '',
                        semestre_actual: '',
                        escuela_id: '{{ $escuela->escuela_id }}',
                        semestre_id: '{{ $semestre }}',
                        curricula_id: '{{ $curricula }}',
                        dictable: true,
                        porcentaje_minimo_dictable: -1
                    };
                },
                mounted() {
                    this.ruta_api = document.getElementById('ruta_api_requerimiento').value;
                    this.ruta_web = document.getElementById('ruta_web_requerimiento').value;
                    this.semestre_actual = document.getElementById('semestre_actual').value;
                    this.obtenerCursos();
                },
                methods: {
                    obtenerCursos() {
                        const vm = this;
                        axios.get(this.ruta_api, {
                            params: { semestre: this.semestre_actual, curricula: this.curricula_id }
                        }).then(function(response) {
                            vm.cursos = response.data.cursos;
                        }).catch(function(response) {
                            if (typeof swal !== 'undefined') swal('Error', response.data && response.data.mensaje ? response.data.mensaje : 'Error', 'error');
                        });
                    },
                    solicitarCurso(curso) {
                        const vm = this;
                        axios.post(this.ruta_api, {
                            id: curso.curso_id,
                            semestre: this.semestre_actual
                        }).then(function(response) {
                            curso.solicitado = response.data.solicitado;
                            curso.requerimiento_id = response.data.requerimiento.id;
                        }).catch(function(response) {
                            if (typeof swal !== 'undefined') swal('Error', response.data && response.data.mensaje ? response.data.mensaje : 'Proceso de requerimientos terminado', 'error');
                        });
                    },
                    eliminarSolicitud(curso) {
                        const vm = this;
                        axios.delete(this.ruta_api + '/' + curso.requerimiento_id).then(function(response) {
                            curso.solicitado = response.data.solicitado;
                        }).catch(function(response) {
                            if (typeof swal !== 'undefined') swal('Error', response.data && response.data.mensaje ? response.data.mensaje : 'Error', 'error');
                        });
                    }
                },
                computed: {
                    cursosFiltrados() {
                        return this.cursos.filter(function(c) { return c.dictable === this.dictable; }.bind(this));
                    },
                    criticosProgramados() {
                        const noCriticos = this.cursos.filter(function(c) { return !c.critico && c.dictable === true; });
                        const noCriticosSolicitados = this.cursos.filter(function(c) { return !c.critico && c.solicitado && c.dictable === true; });
                        if (noCriticos.length === 0) return 0;
                        return 100 * (noCriticosSolicitados.length / noCriticos.length);
                    },
                    criticosDictables() {
                        return true;
                        // return this.criticosProgramados > this.porcentaje_minimo_dictable;
                    }
                }
            }).mount('#app');
        })();
    </script>
@endsection
