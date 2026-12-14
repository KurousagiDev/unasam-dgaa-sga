@extends('layouts.nifty3.app')

@section('pagetitle', 'Programación por ML - ' . $escuela->abreviatura)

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
            <li class="breadcrumb-item active" aria-current="page">Programación por ML</li>
        </ol>
    </nav>
    <h1 class="page-title mb-1 mt-3 display-6 fw-bold">Programación por ML</h1>
    <p class="lead">Inferencia de horarios — {{ $escuela->nombre }}</p>
@endsection

@section('content')
    @if(user()->administrador())
        <div class="row" id="app">
            <div class="col-lg-8">
                <div class="card border mb-3">
                    <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <h5 class="card-title mb-0">Motor de inferencia</h5>
                        <span class="badge"
                              :class="faseBadgeClass">@{{ faseLabel }}</span>
                    </div>
                    <div class="card-body">
                        <div class="row align-items-center g-3">
                            <div class="col-md-8">
                                <p class="mb-2">
                                    Este proceso usa un <strong>modelo de aprendizaje automático</strong> entrenado
                                    con el historial de programaciones de la universidad. Para cada curso pendiente
                                    estima el ambiente más probable, el bloque horario y la distribución semanal,
                                    asignando un <strong>nivel de confianza</strong>. Las predicciones bajo el umbral
                                    configurado quedan marcadas para revisión manual; el resto se propone como
                                    asignación lista para validar.
                                </p>
                                <h5 class="mb-0">Por favor <strong>NO CIERRE</strong> esta página hasta que el proceso termine.</h5>
                            </div>
                            <div class="col-md-4 text-md-center">
                                <button type="button"
                                        class="btn btn-outline-success rounded-pill"
                                        :disabled="programandoLote || fase === 'cargando_modelo'"
                                        @click="iniciarInferencia()">
                                    Iniciar inferencia
                                </button>
                            </div>
                            <input type="hidden" id="cursos" value='{!! json_encode($cursos) !!}'>
                            <input type="hidden" id="modelo" value='{!! json_encode($modelo) !!}'>
                        </div>

                        <div class="mt-3" v-if="fase !== 'listo' || ultimoMensaje">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <small class="text-muted">
                                    <span v-if="fase === 'cargando_modelo'">Cargando pesos del modelo…</span>
                                    <span v-else-if="fase === 'inferencia'">
                                        Inferencia: @{{ progreso }} / @{{ cursos.length }}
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
                            <h5 class="mb-0">Cursos a inferir</h5>
                            <div class="d-flex align-items-center gap-2">
                                <label for="umbral" class="form-label mb-0 small text-muted">Umbral de confianza</label>
                                <select id="umbral" class="form-select form-select-sm" style="width: auto"
                                        v-model.number="umbralConfianza" :disabled="programandoLote">
                                    <option :value="0.70">70%</option>
                                    <option :value="0.80">80%</option>
                                    <option :value="0.85">85%</option>
                                    <option :value="0.90">90%</option>
                                </select>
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
                                    <th>Tipo</th>
                                    <th>Ambiente predicho</th>
                                    <th>Bloque</th>
                                    <th>Confianza</th>
                                    <th>Estado</th>
                                    <th></th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="(curso, key) in cursos" :key="key"
                                    :class="{ 'table-success': curso.estado, 'table-warning': curso.revisar }">
                                    <td>@{{ curso.curso_id }}</td>
                                    <td>@{{ curso.curso }}</td>
                                    <td>@{{ curso.ciclo }}</td>
                                    <td>@{{ curso.seccion }}</td>
                                    <td>@{{ curso.tipo_hora }}</td>
                                    <td>
                                        <span v-if="curso.ambiente_predicho">@{{ curso.ambiente_predicho }}</span>
                                        <span v-else class="text-muted">—</span>
                                    </td>
                                    <td>
                                        <span v-if="curso.bloque_predicho">@{{ curso.bloque_predicho }}</span>
                                        <span v-else class="text-muted">—</span>
                                    </td>
                                    <td>
                                        <span v-if="curso.confianza != null"
                                              class="badge"
                                              :class="badgeConfianza(curso.confianza)">
                                            @{{ (curso.confianza * 100).toFixed(1) }}%
                                        </span>
                                        <span v-else class="text-muted">—</span>
                                    </td>
                                    <td>
                                        <span v-if="curso.estado && !curso.revisar" class="badge bg-success">Asignado</span>
                                        <span v-else-if="curso.revisar" class="badge bg-warning text-dark">Revisar</span>
                                        <span v-else-if="curso.error" class="badge bg-danger" :title="curso.error">Error</span>
                                        <span v-else-if="curso.procesando" class="badge bg-info">Inferiendo…</span>
                                        <span v-else class="badge bg-secondary">Pendiente</span>
                                    </td>
                                    <td class="text-center">
                                        <button type="button"
                                                class="btn btn-sm btn-success rounded-pill"
                                                v-if="!curso.estado"
                                                @click="inferirIndividual(key)"
                                                :disabled="programandoLote || curso.procesando">
                                            Inferir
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
                            Modelo entrenado
                            <small class="text-muted d-block">@{{ modelo.nombre }} · v@{{ modelo.version }}</small>
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="badge bg-success">Activo</span>
                            <small class="text-muted">Semestre {{ $semestre }}</small>
                        </div>

                        <dl class="row mb-0 small">
                            <dt class="col-5 text-muted">Arquitectura</dt>
                            <dd class="col-7">@{{ modelo.arquitectura }}</dd>
                            <dt class="col-5 text-muted">Entrenado</dt>
                            <dd class="col-7">@{{ modelo.entrenado_en }}</dd>
                            <dt class="col-5 text-muted">Semestres</dt>
                            <dd class="col-7">@{{ modelo.semestres_entrenamiento }} periodos</dd>
                            <dt class="col-5 text-muted">Muestras</dt>
                            <dd class="col-7">@{{ formatoNumero(modelo.muestras) }}</dd>
                        </dl>

                        <hr>

                        <h6 class="mb-2">Métricas de validación</h6>
                        <div class="mb-2">
                            <div class="d-flex justify-content-between small mb-1">
                                <span>Accuracy</span>
                                <span>@{{ modelo.accuracy }}%</span>
                            </div>
                            <div class="progress" style="height: 6px">
                                <div class="progress-bar bg-primary" :style="{ width: modelo.accuracy + '%' }"></div>
                            </div>
                        </div>
                        <div class="mb-2">
                            <div class="d-flex justify-content-between small mb-1">
                                <span>F1-score</span>
                                <span>@{{ modelo.f1 }}%</span>
                            </div>
                            <div class="progress" style="height: 6px">
                                <div class="progress-bar bg-info" :style="{ width: modelo.f1 + '%' }"></div>
                            </div>
                        </div>
                        <div class="mb-2">
                            <div class="d-flex justify-content-between small mb-1">
                                <span>Precision</span>
                                <span>@{{ modelo.precision }}%</span>
                            </div>
                            <div class="progress" style="height: 6px">
                                <div class="progress-bar bg-success" :style="{ width: modelo.precision + '%' }"></div>
                            </div>
                        </div>
                        <div class="mb-0">
                            <div class="d-flex justify-content-between small mb-1">
                                <span>Recall</span>
                                <span>@{{ modelo.recall }}%</span>
                            </div>
                            <div class="progress" style="height: 6px">
                                <div class="progress-bar bg-warning"
                                     :style="{ width: modelo.recall + '%' }"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border mb-3">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Features del modelo</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex flex-wrap gap-1">
                            <span class="badge bg-light text-dark border"
                                  v-for="(feature, i) in modelo.features" :key="i">@{{ feature }}</span>
                        </div>
                        <hr>
                        <p class="small text-muted mb-0">
                            Las predicciones por debajo del umbral de confianza quedan marcadas para revisión manual
                            antes de aceptar la propuesta.
                        </p>
                    </div>
                </div>

                <div class="card border">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Resumen de corrida</h5>
                    </div>
                    <div class="card-body">
                        <div class="row text-center g-2">
                            <div class="col-4">
                                <div class="fs-4 fw-bold">@{{ resumen.asignados }}</div>
                                <small class="text-muted">Asignados</small>
                            </div>
                            <div class="col-4">
                                <div class="fs-4 fw-bold">@{{ resumen.revisar }}</div>
                                <small class="text-muted">A revisar</small>
                            </div>
                            <div class="col-4">
                                <div class="fs-4 fw-bold">@{{ resumen.pendientes }}</div>
                                <small class="text-muted">Pendientes</small>
                            </div>
                        </div>
                        <hr>
                        <p class="small mb-0">
                            Este horario autogenerado solo será válido para publicación si concluye el proceso de
                            validación de horarios. La propuesta es opcional y puede modificarse.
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
            if (!document.getElementById('app')) {
                return;
            }

            const token = document.head.querySelector('meta[name="csrf-token"]');
            if (token) {
                axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content;
            }
            axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

            const escuelaId = {{ $escuela->id }};
            const urlWarmup = '{{ route('escuela.generador.ml.warmup', $escuela) }}';
            const urlInferir = '{{ route('escuela.generador.ml.inferir', $escuela) }}';

            Vue.createApp({
                data() {
                    return {
                        cursos: [],
                        modelo: {},
                        fase: 'listo',
                        programandoLote: false,
                        progreso: 0,
                        progresoCarga: 0,
                        cursoActual: '',
                        ultimoMensaje: '',
                        ultimoError: false,
                        umbralConfianza: 0.85,
                        erroresInferencia: 0
                    };
                },
                computed: {
                    porcentajeProgreso() {
                        if (this.fase === 'cargando_modelo') {
                            return this.progresoCarga;
                        }
                        if (!this.cursos.length) {
                            return 0;
                        }
                        return Math.round((this.progreso / this.cursos.length) * 100);
                    },
                    faseLabel() {
                        if (this.fase === 'cargando_modelo') return 'Cargando modelo';
                        if (this.fase === 'inferencia') return 'Inferencia en curso';
                        if (this.fase === 'finalizado') return 'Finalizado';
                        return 'Modelo listo';
                    },
                    faseBadgeClass() {
                        if (this.fase === 'cargando_modelo') return 'bg-info';
                        if (this.fase === 'inferencia') return 'bg-primary';
                        if (this.fase === 'finalizado') return 'bg-success';
                        return 'bg-secondary';
                    },
                    barraClase() {
                        if (this.ultimoError) return 'bg-danger';
                        if (this.fase === 'cargando_modelo') return 'bg-info progress-bar-striped progress-bar-animated';
                        if (this.fase === 'inferencia') return 'bg-primary progress-bar-striped progress-bar-animated';
                        return 'bg-success';
                    },
                    resumen() {
                        const asignados = this.cursos.filter(function (c) { return c.estado && !c.revisar; }).length;
                        const revisar = this.cursos.filter(function (c) { return !!c.revisar; }).length;
                        const pendientes = this.cursos.filter(function (c) { return !c.estado; }).length;
                        return { asignados: asignados, revisar: revisar, pendientes: pendientes };
                    }
                },
                mounted() {
                    const cursosEl = document.getElementById('cursos');
                    if (cursosEl && cursosEl.value) {
                        try {
                            this.cursos = JSON.parse(cursosEl.value).map(function (c) {
                                c.estado = false;
                                c.confianza = null;
                                c.ambiente_predicho = null;
                                c.bloque_predicho = null;
                                c.revisar = false;
                                c.procesando = false;
                                c.error = null;
                                return c;
                            });
                        } catch (e) {
                            this.cursos = [];
                        }
                        cursosEl.remove();
                    }

                    const modeloEl = document.getElementById('modelo');
                    if (modeloEl && modeloEl.value) {
                        try {
                            this.modelo = JSON.parse(modeloEl.value);
                        } catch (e) {
                            this.modelo = {};
                        }
                        modeloEl.remove();
                    }
                },
                methods: {
                    formatoNumero(n) {
                        return Number(n || 0).toLocaleString('es-PE');
                    },
                    badgeConfianza(confianza) {
                        if (confianza >= this.umbralConfianza) return 'bg-success';
                        if (confianza >= 0.7) return 'bg-warning text-dark';
                        return 'bg-danger';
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
                    aplicarPrediccion(index, pred) {
                        const actual = this.cursos[index];
                        if (!actual) return;
                        actual.confianza = pred.confianza;
                        actual.ambiente_predicho = pred.ambiente_predicho;
                        actual.bloque_predicho = pred.bloque_predicho;
                        actual.revisar = !!pred.revisar;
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
                        this.erroresInferencia++;
                        this.cursoActual = (actual.curso_id || '') + ' ' + (actual.curso || '');
                    },
                    async solicitarInferencia(curso) {
                        const response = await axios.post(urlInferir, {
                            curso: curso,
                            umbral: this.umbralConfianza
                        });
                        return this.parseRespuesta(response);
                    },
                    async cargarModelo() {
                        this.fase = 'cargando_modelo';
                        this.progresoCarga = 0;
                        this.ultimoMensaje = 'Inicializando runtime de inferencia…';
                        this.ultimoError = false;

                        let paso = 0;
                        let completado = false;
                        while (!completado) {
                            try {
                                const response = await axios.post(urlWarmup, { paso: paso });
                                const data = this.parseRespuesta(response);
                                if (!data.ok) {
                                    throw new Error(data.mensaje || 'Fallo al cargar el modelo');
                                }
                                this.progresoCarga = data.progreso || 0;
                                this.ultimoMensaje = data.mensaje || '';
                                completado = !!data.completado;
                                paso++;
                            } catch (error) {
                                const data = this.parseError(error);
                                this.ultimoError = true;
                                this.ultimoMensaje = data.mensaje || error.message || 'Error al cargar el modelo';
                                throw error;
                            }
                        }
                    },
                    async iniciarInferencia() {
                        if (this.programandoLote || !this.cursos.length) {
                            if (!this.cursos.length) {
                                this.ultimoMensaje = 'No hay cursos para inferir.';
                                this.ultimoError = true;
                            }
                            return;
                        }
                        this.programandoLote = true;
                        this.ultimoError = false;
                        this.erroresInferencia = 0;
                        try {
                            await this.cargarModelo();
                            this.fase = 'inferencia';
                            this.ultimoMensaje = 'Ejecutando inferencia por curso…';
                            for (let i = 0; i < this.cursos.length; i++) {
                                if (this.cursos[i].estado) continue;
                                this.cursos[i].procesando = true;
                                this.cursoActual = (this.cursos[i].curso_id || '') + ' ' + (this.cursos[i].curso || '');
                                try {
                                    const pred = await this.solicitarInferencia(this.cursos[i]);
                                    if (pred.ok) {
                                        this.aplicarPrediccion(i, pred);
                                    } else {
                                        this.marcarError(i, pred.mensaje);
                                        this.ultimoMensaje = pred.mensaje;
                                    }
                                } catch (error) {
                                    const data = this.parseError(error);
                                    this.marcarError(i, data.mensaje);
                                    this.ultimoMensaje = data.mensaje;
                                }
                            }
                            this.fase = 'finalizado';
                            this.cursoActual = '';
                            const revisar = this.resumen.revisar;
                            this.ultimoMensaje = 'Inferencia finalizada: ' + this.resumen.asignados + ' asignados'
                                + (revisar ? ', ' + revisar + ' requieren revisión' : '')
                                + (this.erroresInferencia ? ', ' + this.erroresInferencia + ' con error' : '') + '.';
                            this.ultimoError = this.erroresInferencia > 0;
                        } catch (e) {
                            this.fase = 'listo';
                            this.ultimoError = true;
                        }
                        this.programandoLote = false;
                    },
                    async inferirIndividual(index) {
                        if (this.programandoLote || this.cursos[index].estado) return;
                        this.cursos[index].procesando = true;
                        this.cursoActual = (this.cursos[index].curso_id || '') + ' ' + (this.cursos[index].curso || '');
                        this.ultimoMensaje = '';
                        this.ultimoError = false;
                        try {
                            const pred = await this.solicitarInferencia(this.cursos[index]);
                            if (pred.ok) {
                                this.aplicarPrediccion(index, pred);
                                this.ultimoMensaje = pred.revisar
                                    ? 'Inferido con baja confianza; revisar manualmente.'
                                    : 'Curso inferido correctamente.';
                                this.ultimoError = false;
                            } else {
                                this.marcarError(index, pred.mensaje);
                                this.ultimoMensaje = pred.mensaje;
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
