@extends('layouts.nifty3.app')

@section('pagetitle', 'Restricciones CSP - ' . $escuela->abreviatura)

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
            <li class="breadcrumb-item active" aria-current="page">CSP</li>
        </ol>
    </nav>
    <h1 class="page-title mb-1 mt-3 display-6 fw-bold">Programación por restricciones (CSP)</h1>
    <p class="lead">Solver de horarios — {{ $escuela->nombre }}</p>
@endsection

@section('content')
    @if(user()->administrador())
        <div class="row" id="app">
            <div class="col-lg-8">
                <div class="card border mb-3">
                    <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <h5 class="card-title mb-0">Motor CP-SAT</h5>
                        <span class="badge" :class="faseBadgeClass">@{{ faseLabel }}</span>
                    </div>
                    <div class="card-body">
                        <div class="row align-items-center g-3">
                            <div class="col-md-8">
                                <p class="mb-2">
                                    Este proceso formula la programación como un problema de
                                    <strong>restricciones (CSP / CP-SAT)</strong>: define variables de decisión
                                    (curso–ambiente–bloque), aplica reglas <strong>duras</strong> que no pueden
                                    violarse (sin cruces de docente o ambiente, cupo, bloques prohibidos) y
                                    optimiza reglas <strong>suaves</strong> (preferencias, compactación, huecos).
                                    Cada curso queda como factible, con compromiso (costo suave) o infactible.
                                </p>
                                <h5 class="mb-0">Por favor <strong>NO CIERRE</strong> esta página hasta que el proceso termine.</h5>
                            </div>
                            <div class="col-md-4 text-md-center">
                                <button type="button"
                                        class="btn btn-outline-success rounded-pill"
                                        :disabled="programandoLote || fase === 'cargando'"
                                        @click="iniciarResolucion()">
                                    Resolver modelo
                                </button>
                            </div>
                            <input type="hidden" id="cursos" value='{!! json_encode($cursos) !!}'>
                            <input type="hidden" id="solver" value='{!! json_encode($solver) !!}'>
                        </div>

                        <div class="mt-3" v-if="fase !== 'listo' || ultimoMensaje">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <small class="text-muted">
                                    <span v-if="fase === 'cargando'">Construyendo modelo…</span>
                                    <span v-else-if="fase === 'resolviendo'">
                                        Resolviendo: @{{ progreso }} / @{{ cursos.length }}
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
                        <h5 class="mb-3">Asignaciones</h5>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered align-middle" style="font-size: 11px">
                                <thead class="table-light">
                                <tr>
                                    <th>Código</th>
                                    <th>Curso</th>
                                    <th>Ciclo</th>
                                    <th>Sec.</th>
                                    <th>Tipo</th>
                                    <th>Ambiente</th>
                                    <th>Bloque</th>
                                    <th>Costo suave</th>
                                    <th>Estado</th>
                                    <th></th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="(curso, key) in cursos" :key="key"
                                    :class="{
                                        'table-success': curso.estado && curso.resultado === 'factible',
                                        'table-warning': curso.revisar,
                                        'table-danger': !!curso.error
                                    }">
                                    <td>@{{ curso.curso_id }}</td>
                                    <td>@{{ curso.curso }}</td>
                                    <td>@{{ curso.ciclo }}</td>
                                    <td>@{{ curso.seccion }}</td>
                                    <td>@{{ curso.tipo_hora }}</td>
                                    <td>
                                        <span v-if="curso.ambiente_asignado">@{{ curso.ambiente_asignado }}</span>
                                        <span v-else class="text-muted">—</span>
                                    </td>
                                    <td>
                                        <span v-if="curso.bloque_asignado">@{{ curso.bloque_asignado }}</span>
                                        <span v-else class="text-muted">—</span>
                                    </td>
                                    <td>
                                        <span v-if="curso.costo_suave != null">@{{ curso.costo_suave }}</span>
                                        <span v-else class="text-muted">—</span>
                                    </td>
                                    <td>
                                        <span v-if="curso.estado && !curso.revisar" class="badge bg-success">Factible</span>
                                        <span v-else-if="curso.revisar" class="badge bg-warning text-dark">Compromiso</span>
                                        <span v-else-if="curso.error" class="badge bg-danger" :title="curso.error">Infactible</span>
                                        <span v-else-if="curso.procesando" class="badge bg-info">Resolviendo…</span>
                                        <span v-else class="badge bg-secondary">Pendiente</span>
                                    </td>
                                    <td class="text-center">
                                        <button type="button"
                                                class="btn btn-sm btn-success rounded-pill"
                                                v-if="!curso.estado"
                                                @click="resolverIndividual(key)"
                                                :disabled="programandoLote || curso.procesando">
                                            Resolver
                                        </button>
                                    </td>
                                </tr>
                                <tr v-if="!cursos.length">
                                    <td colspan="10" class="text-center text-muted py-4">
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
                            Solver
                            <small class="text-muted d-block">@{{ solver.nombre }} · v@{{ solver.version }}</small>
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="badge bg-success">Activo</span>
                            <small class="text-muted">Semestre {{ $semestre }}</small>
                        </div>
                        <dl class="row mb-0 small">
                            <dt class="col-5 text-muted">Motor</dt>
                            <dd class="col-7">@{{ solver.motor }}</dd>
                            <dt class="col-5 text-muted">Límite</dt>
                            <dd class="col-7">@{{ solver.tiempo_limite_ms }} ms</dd>
                            <dt class="col-5 text-muted">Variables</dt>
                            <dd class="col-7">@{{ formatoNumero(solver.variables_estimadas) }}</dd>
                        </dl>
                    </div>
                </div>

                <div class="card border mb-3">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Restricciones duras</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex flex-wrap gap-1">
                            <span class="badge bg-danger"
                                  v-for="(r, i) in solver.restricciones_duras" :key="'d'+i">@{{ r }}</span>
                        </div>
                        <hr>
                        <h6 class="mb-2">Restricciones suaves</h6>
                        <div class="d-flex flex-wrap gap-1">
                            <span class="badge bg-warning text-dark"
                                  v-for="(r, i) in solver.restricciones_suaves" :key="'s'+i">@{{ r }}</span>
                        </div>
                    </div>
                </div>

                <div class="card border">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Resumen de corrida</h5>
                    </div>
                    <div class="card-body">
                        <div class="row text-center g-2">
                            <div class="col-4">
                                <div class="fs-4 fw-bold">@{{ resumen.factibles }}</div>
                                <small class="text-muted">Factibles</small>
                            </div>
                            <div class="col-4">
                                <div class="fs-4 fw-bold">@{{ resumen.compromisos }}</div>
                                <small class="text-muted">Compromisos</small>
                            </div>
                            <div class="col-4">
                                <div class="fs-4 fw-bold">@{{ resumen.pendientes }}</div>
                                <small class="text-muted">Pendientes</small>
                            </div>
                        </div>
                        <hr>
                        <p class="small mb-0">
                            Las asignaciones con costo suave elevado conviene revisarlas antes de validar.
                        </p>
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
            if (!document.getElementById('app')) return;

            const token = document.head.querySelector('meta[name="csrf-token"]');
            if (token) axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content;
            axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

            const urlWarmup = '{{ route('escuela.generador.csp.warmup', $escuela) }}';
            const urlResolver = '{{ route('escuela.generador.csp.resolver', $escuela) }}';

            Vue.createApp({
                data() {
                    return {
                        cursos: [],
                        solver: {},
                        fase: 'listo',
                        programandoLote: false,
                        progreso: 0,
                        progresoCarga: 0,
                        cursoActual: '',
                        ultimoMensaje: '',
                        ultimoError: false,
                        errores: 0
                    };
                },
                computed: {
                    porcentajeProgreso() {
                        if (this.fase === 'cargando') return this.progresoCarga;
                        if (!this.cursos.length) return 0;
                        return Math.round((this.progreso / this.cursos.length) * 100);
                    },
                    faseLabel() {
                        if (this.fase === 'cargando') return 'Construyendo modelo';
                        if (this.fase === 'resolviendo') return 'Resolviendo';
                        if (this.fase === 'finalizado') return 'Finalizado';
                        return 'Solver listo';
                    },
                    faseBadgeClass() {
                        if (this.fase === 'cargando') return 'bg-info';
                        if (this.fase === 'resolviendo') return 'bg-primary';
                        if (this.fase === 'finalizado') return 'bg-success';
                        return 'bg-secondary';
                    },
                    barraClase() {
                        if (this.ultimoError) return 'bg-danger';
                        if (this.fase === 'cargando') return 'bg-info progress-bar-striped progress-bar-animated';
                        if (this.fase === 'resolviendo') return 'bg-primary progress-bar-striped progress-bar-animated';
                        return 'bg-success';
                    },
                    resumen() {
                        return {
                            factibles: this.cursos.filter(function (c) { return c.resultado === 'factible'; }).length,
                            compromisos: this.cursos.filter(function (c) { return c.resultado === 'compromiso'; }).length,
                            pendientes: this.cursos.filter(function (c) { return !c.estado; }).length
                        };
                    }
                },
                mounted() {
                    const cursosEl = document.getElementById('cursos');
                    if (cursosEl && cursosEl.value) {
                        try {
                            this.cursos = JSON.parse(cursosEl.value).map(function (c) {
                                c.estado = false;
                                c.ambiente_asignado = null;
                                c.bloque_asignado = null;
                                c.costo_suave = null;
                                c.resultado = null;
                                c.revisar = false;
                                c.procesando = false;
                                c.error = null;
                                return c;
                            });
                        } catch (e) { this.cursos = []; }
                        cursosEl.remove();
                    }
                    const solverEl = document.getElementById('solver');
                    if (solverEl && solverEl.value) {
                        try { this.solver = JSON.parse(solverEl.value); } catch (e) { this.solver = {}; }
                        solverEl.remove();
                    }
                },
                methods: {
                    formatoNumero(n) {
                        return Number(n || 0).toLocaleString('es-PE');
                    },
                    parseRespuesta(response) {
                        return (response && response.data) ? response.data : {};
                    },
                    parseError(error) {
                        if (error && error.response && error.response.data) return error.response.data;
                        return { ok: false, mensaje: 'Error de comunicación con el servidor' };
                    },
                    aplicarResultado(index, data) {
                        const actual = this.cursos[index];
                        if (!actual) return;
                        actual.ambiente_asignado = data.ambiente_asignado || null;
                        actual.bloque_asignado = data.bloque_asignado || null;
                        actual.costo_suave = data.costo_suave != null ? data.costo_suave : null;
                        actual.resultado = data.resultado || null;
                        actual.revisar = !!data.revisar;
                        actual.estado = true;
                        actual.procesando = false;
                        actual.error = null;
                        this.progreso = this.cursos.filter(function (c) { return !!c.estado; }).length;
                        this.cursoActual = (actual.curso_id || '') + ' ' + (actual.curso || '');
                    },
                    marcarError(index, mensaje) {
                        const actual = this.cursos[index];
                        if (!actual) return;
                        actual.procesando = false;
                        actual.estado = false;
                        actual.error = mensaje || 'Error';
                        actual.revisar = false;
                        this.errores++;
                    },
                    async cargarModelo() {
                        this.fase = 'cargando';
                        this.progresoCarga = 0;
                        this.ultimoMensaje = 'Construyendo variables…';
                        this.ultimoError = false;
                        let paso = 0;
                        let completado = false;
                        while (!completado) {
                            const response = await axios.post(urlWarmup, { paso: paso });
                            const data = this.parseRespuesta(response);
                            if (!data.ok) throw new Error(data.mensaje || 'Fallo al construir el modelo');
                            this.progresoCarga = data.progreso || 0;
                            this.ultimoMensaje = data.mensaje || '';
                            completado = !!data.completado;
                            paso++;
                        }
                    },
                    async solicitarResolver(curso) {
                        const response = await axios.post(urlResolver, { curso: curso });
                        return this.parseRespuesta(response);
                    },
                    async iniciarResolucion() {
                        if (this.programandoLote || !this.cursos.length) {
                            if (!this.cursos.length) {
                                this.ultimoMensaje = 'No hay cursos para resolver.';
                                this.ultimoError = true;
                            }
                            return;
                        }
                        this.programandoLote = true;
                        this.ultimoError = false;
                        this.errores = 0;
                        try {
                            await this.cargarModelo();
                            this.fase = 'resolviendo';
                            this.ultimoMensaje = 'Asignando cursos con el solver…';
                            for (let i = 0; i < this.cursos.length; i++) {
                                if (this.cursos[i].estado) continue;
                                this.cursos[i].procesando = true;
                                this.cursoActual = (this.cursos[i].curso_id || '') + ' ' + (this.cursos[i].curso || '');
                                try {
                                    const data = await this.solicitarResolver(this.cursos[i]);
                                    if (data.ok) this.aplicarResultado(i, data);
                                    else {
                                        this.marcarError(i, data.mensaje);
                                        this.ultimoMensaje = data.mensaje;
                                    }
                                } catch (error) {
                                    const data = this.parseError(error);
                                    this.marcarError(i, data.mensaje);
                                    this.ultimoMensaje = data.mensaje;
                                }
                            }
                            this.fase = 'finalizado';
                            this.cursoActual = '';
                            this.ultimoMensaje = 'Resolución finalizada: ' + this.resumen.factibles + ' factibles'
                                + (this.resumen.compromisos ? ', ' + this.resumen.compromisos + ' con compromiso' : '')
                                + (this.errores ? ', ' + this.errores + ' infactibles' : '') + '.';
                            this.ultimoError = this.errores > 0;
                        } catch (e) {
                            this.fase = 'listo';
                            this.ultimoError = true;
                            this.ultimoMensaje = e.message || 'Error al construir el modelo';
                        }
                        this.programandoLote = false;
                    },
                    async resolverIndividual(index) {
                        if (this.programandoLote || this.cursos[index].estado) return;
                        this.cursos[index].procesando = true;
                        this.cursoActual = (this.cursos[index].curso_id || '') + ' ' + (this.cursos[index].curso || '');
                        this.ultimoMensaje = '';
                        this.ultimoError = false;
                        try {
                            const data = await this.solicitarResolver(this.cursos[index]);
                            if (data.ok) {
                                this.aplicarResultado(index, data);
                                this.ultimoMensaje = data.revisar ? data.mensaje : 'Asignación factible encontrada.';
                            } else {
                                this.marcarError(index, data.mensaje);
                                this.ultimoMensaje = data.mensaje;
                                this.ultimoError = true;
                            }
                        } catch (error) {
                            const data = this.parseError(error);
                            this.marcarError(index, data.mensaje);
                            this.ultimoMensaje = data.mensaje;
                            this.ultimoError = true;
                        }
                        this.cursoActual = '';
                    }
                }
            }).mount('#app');
        })();
    </script>
    @endif
@endsection
