@extends('layouts.nifty3.app')

@section('pagetitle', 'SQL Demo - Generador de horarios - ' . $escuela->abreviatura)

@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent p-0">
            <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none">Inicio</a></li>
            <li class="breadcrumb-item"><a href="{{ url('/escuela') }}" class="text-decoration-none">Escuela</a></li>
            <li class="breadcrumb-item">
                <a href="{{ url('/escuela/' . $escuela->id) }}" class="text-decoration-none">{{ $escuela->nombre }}</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('escuela.horario.index', $escuela) }}" class="text-decoration-none">Programación de horarios</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('escuela.generador.index', $escuela) }}" class="text-decoration-none">Generación digital</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">SQL Demo</li>
        </ol>
    </nav>
    <h1 class="page-title mb-1 mt-3 display-6 fw-bold">Método SQL (demo)</h1>
    <p class="lead">Mock demostrativo — {{ $escuela->nombre }}</p>
@endsection

@section('content')
    @if(user()->administrador())
        <div class="row" id="app">
            <div class="col-lg-8">
                <div class="card border mb-3">
                    <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <h5 class="card-title mb-0">Motor SQL (simulado)</h5>
                        <span class="badge" :class="faseBadgeClass">@{{ faseLabel }}</span>
                    </div>
                    <div class="card-body">
                        <div class="row align-items-center g-3">
                            <div class="col-md-8">
                                <p class="mb-2">
                                    Este proceso genera la propuesta de horarios apoyándose en la lógica de
                                    <strong>procedimientos almacenados de SQL Server</strong>: obtiene los cursos
                                    programados con sus restricciones, prioriza ambientes disponibles, calcula la
                                    separación de horas (teoría/práctica) y asigna bloques día a día respetando
                                    docente, capacidad y cruces. Al finalizar verá el detalle por curso y un
                                    consolidado de mensajes (éxitos y errores típicos de la carga lectiva).
                                </p>
                                <h5 class="mb-0">Por favor <strong>NO CIERRE</strong> esta página hasta que el proceso termine.</h5>
                            </div>
                            <div class="col-md-4 text-md-center">
                                <button type="button"
                                        class="btn btn-outline-success rounded-pill"
                                        :disabled="programandoLote || fase === 'preparando'"
                                        @click="iniciarProgramacion()">
                                    Iniciar demo
                                </button>
                            </div>
                            <input type="hidden" id="cursos" value='{!! json_encode($cursos) !!}'>
                            <input type="hidden" id="motor" value='{!! json_encode($motor) !!}'>
                        </div>

                        <div class="mt-3" v-if="fase !== 'listo' || ultimoMensaje">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <small class="text-muted">
                                    <span v-if="fase === 'preparando'">Preparando motor SQL…</span>
                                    <span v-else-if="fase === 'programando'">
                                        Programación: @{{ progreso }} / @{{ cursos.length }}
                                        <span v-if="cursoActual">— @{{ cursoActual }}</span>
                                    </span>
                                    <span v-else-if="fase === 'finalizado'">Proceso finalizado</span>
                                    <span v-else>En espera</span>
                                </small>
                                <small>@{{ porcentajeProgreso }}%</small>
                            </div>
                            <div class="progress" style="height: 8px">
                                <div class="progress-bar"
                                     :class="barraClase"
                                     role="progressbar"
                                     :style="{ width: porcentajeProgreso + '%' }"
                                     :aria-valuenow="porcentajeProgreso"
                                     aria-valuemin="0"
                                     aria-valuemax="100"></div>
                            </div>
                            <div class="alert mt-2 mb-0 py-2"
                                 :class="ultimoError ? 'alert-danger' : 'alert-success'"
                                 v-if="ultimoMensaje"
                                 role="alert">
                                @{{ ultimoMensaje }}
                            </div>
                        </div>

                        <hr>

                        <div class="d-flex flex-wrap align-items-end justify-content-between gap-2 mb-3">
                            <h5 class="mb-0">Cursos a programar</h5>
                            <div class="d-flex align-items-center gap-2">
                                <label for="indice_inicio" class="form-label mb-0 small text-muted">Índice inicio</label>
                                <input id="indice_inicio" type="number" min="0" class="form-control form-control-sm"
                                       style="width: 80px" v-model.number="indiceInicio"
                                       :disabled="programandoLote" placeholder="0">
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-sm table-bordered align-middle" style="font-size: 11px">
                                <thead class="table-light">
                                <tr>
                                    <th>Código</th>
                                    <th>Curso</th>
                                    <th>Ciclo</th>
                                    <th>Sec.</th>
                                    <th>Gru.</th>
                                    <th>Tipo</th>
                                    <th>Ambientes</th>
                                    <th>Estado</th>
                                    <th></th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="(curso, key) in cursos" :key="key"
                                    :class="{ 'table-success': curso.estado, 'table-danger': !!curso.error }">
                                    <td>@{{ curso.curso_id }}</td>
                                    <td>@{{ curso.curso }}</td>
                                    <td>@{{ curso.ciclo }}</td>
                                    <td>@{{ curso.seccion }}</td>
                                    <td>@{{ curso.grupo }}</td>
                                    <td>@{{ curso.tipo_hora }}</td>
                                    <td>
                                        <span class="badge bg-danger"
                                              v-if="curso.ambientes && curso.enforzar_ambiente">@{{ curso.ambientes }}</span>
                                        <span class="badge bg-success"
                                              v-else-if="curso.ambientes">@{{ curso.ambientes }}</span>
                                        <span class="badge bg-info" v-else>Sin restricción</span>
                                    </td>
                                    <td>
                                        <span v-if="curso.estado" class="badge bg-success">Programado</span>
                                        <span v-else-if="curso.error" class="badge bg-danger"
                                              :title="curso.error">Error</span>
                                        <span v-else-if="curso.procesando" class="badge bg-info">Programando…</span>
                                        <span v-else class="badge bg-secondary">Pendiente</span>
                                    </td>
                                    <td class="text-center">
                                        <button type="button"
                                                class="btn btn-sm btn-success rounded-pill"
                                                v-if="!curso.estado"
                                                @click="programarIndividual(key)"
                                                :disabled="programandoLote || curso.procesando">
                                            Programar
                                        </button>
                                    </td>
                                </tr>
                                <tr v-if="!cursos.length">
                                    <td colspan="9" class="text-center text-muted py-4">
                                        No hay cursos pendientes para este semestre.
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border mb-3">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            Motor SQL
                            <small class="text-muted d-block">@{{ motor.nombre }} · v@{{ motor.version }}</small>
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="badge bg-warning text-dark">Demo</span>
                            <small class="text-muted">Semestre {{ $semestre }}</small>
                        </div>
                        <dl class="row mb-0 small">
                            <dt class="col-5 text-muted">Motor</dt>
                            <dd class="col-7">@{{ motor.motor }}</dd>
                            <dt class="col-5 text-muted">Escuela</dt>
                            <dd class="col-7">@{{ motor.escuela_id }}</dd>
                        </dl>
                        <hr>
                        <h6 class="mb-2">Restricciones evaluadas</h6>
                        <div class="d-flex flex-wrap gap-1">
                            <span class="badge bg-light text-dark border"
                                  v-for="(r, i) in motor.restricciones" :key="i">@{{ r }}</span>
                        </div>
                    </div>
                </div>

                <div class="card border mb-3">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Procedimientos</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled small mb-0">
                            <li v-for="(sp, i) in motor.procedimientos" :key="i" class="mb-1 text-break">
                                <code>@{{ sp }}</code>
                            </li>
                        </ul>
                        <hr>
                        <p class="small text-muted mb-0">
                            En el método SQL real estos SP se invocan desde el controlador;
                            aquí la respuesta se simula con los mismos mensajes típicos.
                        </p>
                    </div>
                </div>

                <div class="card border mb-3">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Resumen de corrida</h5>
                    </div>
                    <div class="card-body">
                        <div class="row text-center g-2">
                            <div class="col-4">
                                <div class="fs-4 fw-bold text-success">@{{ resumenResultados.exitos }}</div>
                                <small class="text-muted">OK</small>
                            </div>
                            <div class="col-4">
                                <div class="fs-4 fw-bold text-danger">@{{ resumenResultados.errores }}</div>
                                <small class="text-muted">Errores</small>
                            </div>
                            <div class="col-4">
                                <div class="fs-4 fw-bold">@{{ resumen.pendientes }}</div>
                                <small class="text-muted">Pendientes</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border" v-if="resultados.length">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Consolidado por mensaje</h5>
                        <button type="button" class="btn btn-sm btn-outline-secondary"
                                @click="limpiarResultados()"
                                :disabled="programandoLote">Limpiar</button>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered align-middle mb-0" style="font-size: 11px">
                                <thead class="table-light">
                                <tr>
                                    <th>Mensaje</th>
                                    <th class="text-center">Cant.</th>
                                    <th class="text-center">OK</th>
                                    <th class="text-center">Error</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="(grupo, gIdx) in consolidadoPorMensaje" :key="gIdx"
                                    :class="grupo.errores && !grupo.exitos ? 'table-danger' : ''">
                                    <td style="white-space: normal;">@{{ grupo.mensaje }}</td>
                                    <td class="text-center fw-bold">@{{ grupo.count }}</td>
                                    <td class="text-center">
                                        <span v-if="grupo.exitos" class="badge bg-success rounded-pill">@{{ grupo.exitos }}</span>
                                        <span v-else class="text-muted">0</span>
                                    </td>
                                    <td class="text-center">
                                        <span v-if="grupo.errores"
                                              class="badge bg-danger rounded-circle d-inline-flex align-items-center justify-content-center"
                                              style="width: 1.6rem; height: 1.6rem;">@{{ grupo.errores }}</span>
                                        <span v-else class="text-muted">0</span>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                        <hr>
                        <h6 class="mb-2">Detalle por curso</h6>
                        <div class="table-responsive" style="max-height: 280px; overflow-y: auto;">
                            <table class="table table-sm table-bordered align-middle mb-0" style="font-size: 11px">
                                <thead class="table-light sticky-top">
                                <tr>
                                    <th>#</th>
                                    <th>Código</th>
                                    <th>Resultado</th>
                                    <th>Mensaje</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="(item, idx) in resultados" :key="idx"
                                    :class="item.ok ? '' : 'table-danger'">
                                    <td>@{{ idx + 1 }}</td>
                                    <td>
                                        @{{ item.curso_id }}
                                        <div class="text-muted">@{{ item.tipo_hora }} · Sec. @{{ item.seccion }}</div>
                                    </td>
                                    <td>
                                        <span v-if="item.ok" class="badge bg-success">OK</span>
                                        <span v-else class="badge bg-danger">Error</span>
                                    </td>
                                    <td style="white-space: normal;">@{{ item.mensaje }}</td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card border">
                    <div class="card-body">
                        <div class="alert alert-warning mb-0" role="alert">
                            <strong>La programación de horarios ha terminado</strong>, ya no puede hacer uso de esta opción.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection

@section('js')
    @if(user()->administrador())
    <script>
        (function () {
            if (!document.getElementById('app')) {
                return;
            }

            const token = document.head.querySelector('meta[name="csrf-token"]');
            if (token) {
                axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content;
            }
            axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

            const urlWarmup = '{{ route('escuela.generador.sql.mock.warmup', $escuela) }}';
            const urlProgramar = '{{ route('escuela.generador.sql.mock.programar', $escuela) }}';

            Vue.createApp({
                data() {
                    return {
                        cursos: [],
                        motor: {},
                        fase: 'listo',
                        programandoLote: false,
                        progreso: 0,
                        progresoPrep: 0,
                        cursoActual: '',
                        ultimoMensaje: '',
                        ultimoError: false,
                        indiceInicio: 0,
                        resultados: []
                    };
                },
                computed: {
                    porcentajeProgreso() {
                        if (this.fase === 'preparando') {
                            return this.progresoPrep;
                        }
                        if (!this.cursos.length) {
                            return 0;
                        }
                        return Math.round((this.progreso / this.cursos.length) * 100);
                    },
                    faseLabel() {
                        if (this.fase === 'preparando') return 'Preparando motor';
                        if (this.fase === 'programando') return 'Programando';
                        if (this.fase === 'finalizado') return 'Finalizado';
                        return 'Motor listo';
                    },
                    faseBadgeClass() {
                        if (this.fase === 'preparando') return 'bg-info';
                        if (this.fase === 'programando') return 'bg-primary';
                        if (this.fase === 'finalizado') return 'bg-success';
                        return 'bg-secondary';
                    },
                    barraClase() {
                        if (this.ultimoError) return 'bg-danger';
                        if (this.fase === 'preparando') return 'bg-info progress-bar-striped progress-bar-animated';
                        if (this.fase === 'programando') return 'bg-primary progress-bar-striped progress-bar-animated';
                        return 'bg-success';
                    },
                    resumen() {
                        return {
                            pendientes: this.cursos.filter(function (c) { return !c.estado && !c.error; }).length
                        };
                    },
                    resumenResultados() {
                        let exitos = 0;
                        let errores = 0;
                        this.resultados.forEach(function (item) {
                            if (item.ok) exitos++;
                            else errores++;
                        });
                        return { exitos: exitos, errores: errores };
                    },
                    consolidadoPorMensaje() {
                        const mapa = {};
                        this.resultados.forEach(function (item) {
                            const mensaje = (item.mensaje || '').trim() || '(sin mensaje)';
                            if (!mapa[mensaje]) {
                                mapa[mensaje] = { mensaje: mensaje, count: 0, exitos: 0, errores: 0 };
                            }
                            mapa[mensaje].count++;
                            if (item.ok) mapa[mensaje].exitos++;
                            else mapa[mensaje].errores++;
                        });
                        return Object.keys(mapa)
                            .map(function (key) { return mapa[key]; })
                            .sort(function (a, b) {
                                if (b.count !== a.count) return b.count - a.count;
                                return a.mensaje.localeCompare(b.mensaje);
                            });
                    }
                },
                mounted() {
                    const cursosEl = document.getElementById('cursos');
                    if (cursosEl && cursosEl.value) {
                        try {
                            this.cursos = JSON.parse(cursosEl.value).map(function (c) {
                                c.estado = false;
                                c.error = null;
                                c.procesando = false;
                                return c;
                            });
                        } catch (e) {
                            this.cursos = [];
                        }
                        cursosEl.remove();
                    }
                    const motorEl = document.getElementById('motor');
                    if (motorEl && motorEl.value) {
                        try {
                            this.motor = JSON.parse(motorEl.value);
                        } catch (e) {
                            this.motor = {};
                        }
                        motorEl.remove();
                    }
                },
                methods: {
                    limpiarResultados() {
                        this.resultados = [];
                    },
                    parseRespuesta(response) {
                        return (response && response.data) ? response.data : {};
                    },
                    parseError(error) {
                        if (error && error.response && error.response.data) {
                            return error.response.data;
                        }
                        return { ok: false, mensaje: 'Error de comunicación con el servidor' };
                    },
                    registrarResultado(actual, resultado) {
                        this.resultados.push({
                            ok: !!resultado.ok,
                            mensaje: resultado.mensaje || '',
                            curso_id: actual.curso_id || resultado.curso_id || '',
                            curso: actual.curso || '',
                            ciclo: actual.ciclo || '',
                            seccion: actual.seccion || '',
                            grupo: actual.grupo || '',
                            tipo_hora: actual.tipo_hora || resultado.tipo_hora || ''
                        });
                    },
                    aplicarResultado(index, resultado) {
                        const actual = this.cursos[index];
                        if (!actual) return;
                        this.registrarResultado(actual, resultado);
                        actual.procesando = false;
                        if (resultado.ok) {
                            actual.estado = true;
                            actual.error = null;
                            this.ultimoError = false;
                            this.ultimoMensaje = resultado.mensaje || 'ok';
                        } else {
                            actual.estado = false;
                            actual.error = resultado.mensaje;
                            this.ultimoError = true;
                            this.ultimoMensaje = resultado.mensaje;
                        }
                        this.progreso = this.cursos.filter(function (c) { return !!c.estado; }).length;
                        this.cursoActual = (actual.curso_id || '') + ' ' + (actual.curso || '');
                    },
                    async solicitarProgramacion(curso) {
                        const response = await axios.post(urlProgramar, { curso: curso });
                        return this.parseRespuesta(response);
                    },
                    async prepararMotor() {
                        this.fase = 'preparando';
                        this.progresoPrep = 0;
                        this.ultimoMensaje = 'Abriendo conexión SQL Server…';
                        this.ultimoError = false;

                        let paso = 0;
                        let completado = false;
                        while (!completado) {
                            try {
                                const response = await axios.post(urlWarmup, { paso: paso });
                                const data = this.parseRespuesta(response);
                                if (!data.ok) {
                                    throw new Error(data.mensaje || 'Fallo al preparar el motor');
                                }
                                this.progresoPrep = data.progreso || 0;
                                this.ultimoMensaje = data.mensaje || '';
                                completado = !!data.completado;
                                paso++;
                            } catch (error) {
                                const data = this.parseError(error);
                                this.ultimoError = true;
                                this.ultimoMensaje = data.mensaje || error.message || 'Error al preparar el motor';
                                throw error;
                            }
                        }
                    },
                    async iniciarProgramacion() {
                        if (this.programandoLote || !this.cursos.length) {
                            if (!this.cursos.length) {
                                this.ultimoMensaje = 'No hay cursos para programar.';
                                this.ultimoError = true;
                            }
                            return;
                        }
                        this.programandoLote = true;
                        this.resultados = [];
                        this.ultimoError = false;
                        try {
                            await this.prepararMotor();
                            this.fase = 'programando';
                            this.ultimoMensaje = 'Ejecutando programación por curso…';
                            const inicio = Number(this.indiceInicio) || 0;
                            for (let i = inicio; i < this.cursos.length; i++) {
                                if (this.cursos[i].estado) continue;
                                this.cursos[i].procesando = true;
                                this.cursoActual = (this.cursos[i].curso_id || '') + ' ' + (this.cursos[i].curso || '');
                                try {
                                    const resultado = await this.solicitarProgramacion(this.cursos[i]);
                                    this.aplicarResultado(i, resultado);
                                } catch (error) {
                                    this.aplicarResultado(i, this.parseError(error));
                                }
                            }
                            this.fase = 'finalizado';
                            this.cursoActual = '';
                            this.ultimoMensaje = 'Demo finalizada: ' + this.resumenResultados.exitos
                                + ' OK, ' + this.resumenResultados.errores + ' con error.';
                            this.ultimoError = this.resumenResultados.errores > 0;
                        } catch (e) {
                            this.fase = 'listo';
                            this.ultimoError = true;
                        }
                        this.programandoLote = false;
                    },
                    async programarIndividual(index) {
                        if (this.programandoLote || this.cursos[index].estado) return;
                        this.cursos[index].procesando = true;
                        this.cursoActual = (this.cursos[index].curso_id || '') + ' ' + (this.cursos[index].curso || '');
                        this.ultimoMensaje = '';
                        this.ultimoError = false;
                        try {
                            const resultado = await this.solicitarProgramacion(this.cursos[index]);
                            this.aplicarResultado(index, resultado);
                        } catch (error) {
                            this.aplicarResultado(index, this.parseError(error));
                        }
                        this.cursoActual = '';
                    }
                }
            }).mount('#app');
        })();
    </script>
    @endif
@endsection
