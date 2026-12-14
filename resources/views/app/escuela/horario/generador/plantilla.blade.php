@extends('layouts.nifty3.app')

@section('pagetitle', 'Plantilla semestre anterior - ' . $escuela->abreviatura)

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
            <li class="breadcrumb-item active" aria-current="page">Plantilla</li>
        </ol>
    </nav>
    <h1 class="page-title mb-1 mt-3 display-6 fw-bold">Plantilla del semestre anterior</h1>
    <p class="lead">Clonado de horarios — {{ $escuela->nombre }}</p>
@endsection

@section('content')
    @if(user()->administrador())
        <div class="row" id="app">
            <div class="col-lg-8">
                <div class="card border mb-3">
                    <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <h5 class="card-title mb-0">Aplicación de plantilla</h5>
                        <span class="badge" :class="faseBadgeClass">@{{ faseLabel }}</span>
                    </div>
                    <div class="card-body">
                        <div class="row align-items-center g-3">
                            <div class="col-md-8">
                                <p class="mb-2">
                                    Este proceso <strong>clona la carga lectiva</strong> del semestre
                                    <strong>{{ $semestreOrigen }}</strong> hacia
                                    <strong>{{ $semestre }}</strong>: empareja curricula y secciones, reutiliza
                                    ambientes y bloques cuando siguen siendo válidos, y detecta
                                    <strong>conflictos</strong> (cambio de docente, ambiente no disponible, cruces)
                                    o <strong>cursos nuevos</strong> sin correspondencia en el origen. Lo reutilizado
                                    se aplica de inmediato; lo demás queda marcado para revisión.
                                </p>
                                <h5 class="mb-0">Por favor <strong>NO CIERRE</strong> esta página hasta que el proceso termine.</h5>
                            </div>
                            <div class="col-md-4 text-md-center">
                                <button type="button"
                                        class="btn btn-outline-success rounded-pill"
                                        :disabled="programandoLote || fase === 'cargando'"
                                        @click="iniciarAplicacion()">
                                    Aplicar plantilla
                                </button>
                            </div>
                            <input type="hidden" id="cursos" value='{!! json_encode($cursos) !!}'>
                            <input type="hidden" id="plantilla" value='{!! json_encode($plantilla) !!}'>
                        </div>

                        <div class="mt-3" v-if="fase !== 'listo' || ultimoMensaje">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <small class="text-muted">
                                    <span v-if="fase === 'cargando'">Cargando plantilla origen…</span>
                                    <span v-else-if="fase === 'aplicando'">
                                        Aplicando: @{{ progreso }} / @{{ cursos.length }}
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
                        <h5 class="mb-3">Cursos</h5>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered align-middle" style="font-size: 11px">
                                <thead class="table-light">
                                <tr>
                                    <th>Código</th>
                                    <th>Curso</th>
                                    <th>Ciclo</th>
                                    <th>Sec.</th>
                                    <th>Tipo</th>
                                    <th>Ambiente origen</th>
                                    <th>Bloque origen</th>
                                    <th>Resultado</th>
                                    <th>Estado</th>
                                    <th></th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="(curso, key) in cursos" :key="key"
                                    :class="{
                                        'table-success': curso.estado && curso.resultado === 'reutilizado',
                                        'table-warning': curso.revisar,
                                        'table-danger': !!curso.error
                                    }">
                                    <td>@{{ curso.curso_id }}</td>
                                    <td>@{{ curso.curso }}</td>
                                    <td>@{{ curso.ciclo }}</td>
                                    <td>@{{ curso.seccion }}</td>
                                    <td>@{{ curso.tipo_hora }}</td>
                                    <td>
                                        <span v-if="curso.ambiente_origen">@{{ curso.ambiente_origen }}</span>
                                        <span v-else class="text-muted">—</span>
                                    </td>
                                    <td>
                                        <span v-if="curso.bloque_origen">@{{ curso.bloque_origen }}</span>
                                        <span v-else class="text-muted">—</span>
                                    </td>
                                    <td>
                                        <span v-if="curso.resultado === 'reutilizado'" class="badge bg-success">Reutilizado</span>
                                        <span v-else-if="curso.resultado === 'conflicto'" class="badge bg-warning text-dark">Conflicto</span>
                                        <span v-else-if="curso.resultado === 'nuevo'" class="badge bg-info">Nuevo</span>
                                        <span v-else class="text-muted">—</span>
                                    </td>
                                    <td>
                                        <span v-if="curso.estado && !curso.revisar" class="badge bg-success">Aplicado</span>
                                        <span v-else-if="curso.revisar" class="badge bg-warning text-dark">Revisar</span>
                                        <span v-else-if="curso.error" class="badge bg-danger" :title="curso.error">Error</span>
                                        <span v-else-if="curso.procesando" class="badge bg-info">Aplicando…</span>
                                        <span v-else class="badge bg-secondary">Pendiente</span>
                                    </td>
                                    <td class="text-center">
                                        <button type="button"
                                                class="btn btn-sm btn-success rounded-pill"
                                                v-if="!curso.estado"
                                                @click="aplicarIndividual(key)"
                                                :disabled="programandoLote || curso.procesando">
                                            Aplicar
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
                            Fuente de plantilla
                            <small class="text-muted d-block">@{{ plantilla.nombre }} · v@{{ plantilla.version }}</small>
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="badge bg-success">Activa</span>
                            <small class="text-muted">{{ $semestreOrigen }} → {{ $semestre }}</small>
                        </div>
                        <dl class="row mb-0 small">
                            <dt class="col-5 text-muted">Estrategia</dt>
                            <dd class="col-7">@{{ plantilla.estrategia }}</dd>
                            <dt class="col-5 text-muted">Origen</dt>
                            <dd class="col-7">@{{ plantilla.semestre_origen }}</dd>
                            <dt class="col-5 text-muted">Destino</dt>
                            <dd class="col-7">@{{ plantilla.semestre_destino }}</dd>
                        </dl>
                        <hr>
                        <h6 class="mb-2">Indicadores esperados</h6>
                        <div class="mb-2">
                            <div class="d-flex justify-content-between small mb-1">
                                <span>Reutilización</span>
                                <span>@{{ plantilla.tasa_reuso_esperada }}%</span>
                            </div>
                            <div class="progress" style="height: 6px">
                                <div class="progress-bar bg-success" :style="{ width: plantilla.tasa_reuso_esperada + '%' }"></div>
                            </div>
                        </div>
                        <div class="mb-2">
                            <div class="d-flex justify-content-between small mb-1">
                                <span>Conflictos</span>
                                <span>@{{ plantilla.conflictos_tipicos }}%</span>
                            </div>
                            <div class="progress" style="height: 6px">
                                <div class="progress-bar bg-warning" :style="{ width: plantilla.conflictos_tipicos + '%' }"></div>
                            </div>
                        </div>
                        <div class="mb-0">
                            <div class="d-flex justify-content-between small mb-1">
                                <span>Cursos nuevos</span>
                                <span>@{{ plantilla.cursos_nuevos_tipicos }}%</span>
                            </div>
                            <div class="progress" style="height: 6px">
                                <div class="progress-bar bg-info" :style="{ width: plantilla.cursos_nuevos_tipicos + '%' }"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border mb-3">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Reglas de clonado</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex flex-wrap gap-1">
                            <span class="badge bg-light text-dark border"
                                  v-for="(regla, i) in plantilla.reglas" :key="i">@{{ regla }}</span>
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
                                <div class="fs-4 fw-bold">@{{ resumen.reutilizados }}</div>
                                <small class="text-muted">Reutilizados</small>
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
                            La propuesta clonada debe pasar por validación de horarios antes de publicarse.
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

            const urlWarmup = '{{ route('escuela.generador.plantilla.warmup', $escuela) }}';
            const urlAplicar = '{{ route('escuela.generador.plantilla.aplicar', $escuela) }}';

            Vue.createApp({
                data() {
                    return {
                        cursos: [],
                        plantilla: {},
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
                        if (this.fase === 'cargando') return 'Cargando plantilla';
                        if (this.fase === 'aplicando') return 'Aplicando';
                        if (this.fase === 'finalizado') return 'Finalizado';
                        return 'Plantilla lista';
                    },
                    faseBadgeClass() {
                        if (this.fase === 'cargando') return 'bg-info';
                        if (this.fase === 'aplicando') return 'bg-primary';
                        if (this.fase === 'finalizado') return 'bg-success';
                        return 'bg-secondary';
                    },
                    barraClase() {
                        if (this.ultimoError) return 'bg-danger';
                        if (this.fase === 'cargando') return 'bg-info progress-bar-striped progress-bar-animated';
                        if (this.fase === 'aplicando') return 'bg-primary progress-bar-striped progress-bar-animated';
                        return 'bg-success';
                    },
                    resumen() {
                        return {
                            reutilizados: this.cursos.filter(function (c) { return c.resultado === 'reutilizado'; }).length,
                            revisar: this.cursos.filter(function (c) { return !!c.revisar; }).length,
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
                                c.ambiente_origen = null;
                                c.bloque_origen = null;
                                c.resultado = null;
                                c.revisar = false;
                                c.procesando = false;
                                c.error = null;
                                return c;
                            });
                        } catch (e) { this.cursos = []; }
                        cursosEl.remove();
                    }
                    const plantillaEl = document.getElementById('plantilla');
                    if (plantillaEl && plantillaEl.value) {
                        try { this.plantilla = JSON.parse(plantillaEl.value); } catch (e) { this.plantilla = {}; }
                        plantillaEl.remove();
                    }
                },
                methods: {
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
                        actual.ambiente_origen = data.ambiente_origen || null;
                        actual.bloque_origen = data.bloque_origen || null;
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
                    async cargarPlantilla() {
                        this.fase = 'cargando';
                        this.progresoCarga = 0;
                        this.ultimoMensaje = 'Localizando semestre origen…';
                        this.ultimoError = false;
                        let paso = 0;
                        let completado = false;
                        while (!completado) {
                            const response = await axios.post(urlWarmup, { paso: paso });
                            const data = this.parseRespuesta(response);
                            if (!data.ok) throw new Error(data.mensaje || 'Fallo al cargar plantilla');
                            this.progresoCarga = data.progreso || 0;
                            this.ultimoMensaje = data.mensaje || '';
                            completado = !!data.completado;
                            paso++;
                        }
                    },
                    async solicitarAplicar(curso) {
                        const response = await axios.post(urlAplicar, { curso: curso });
                        return this.parseRespuesta(response);
                    },
                    async iniciarAplicacion() {
                        if (this.programandoLote || !this.cursos.length) {
                            if (!this.cursos.length) {
                                this.ultimoMensaje = 'No hay cursos para aplicar.';
                                this.ultimoError = true;
                            }
                            return;
                        }
                        this.programandoLote = true;
                        this.ultimoError = false;
                        this.errores = 0;
                        try {
                            await this.cargarPlantilla();
                            this.fase = 'aplicando';
                            this.ultimoMensaje = 'Aplicando plantilla por curso…';
                            for (let i = 0; i < this.cursos.length; i++) {
                                if (this.cursos[i].estado) continue;
                                this.cursos[i].procesando = true;
                                this.cursoActual = (this.cursos[i].curso_id || '') + ' ' + (this.cursos[i].curso || '');
                                try {
                                    const data = await this.solicitarAplicar(this.cursos[i]);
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
                            this.ultimoMensaje = 'Plantilla aplicada: ' + this.resumen.reutilizados + ' reutilizados'
                                + (this.resumen.revisar ? ', ' + this.resumen.revisar + ' a revisar' : '')
                                + (this.errores ? ', ' + this.errores + ' con error' : '') + '.';
                            this.ultimoError = this.errores > 0;
                        } catch (e) {
                            this.fase = 'listo';
                            this.ultimoError = true;
                            this.ultimoMensaje = e.message || 'Error al cargar la plantilla';
                        }
                        this.programandoLote = false;
                    },
                    async aplicarIndividual(index) {
                        if (this.programandoLote || this.cursos[index].estado) return;
                        this.cursos[index].procesando = true;
                        this.cursoActual = (this.cursos[index].curso_id || '') + ' ' + (this.cursos[index].curso || '');
                        this.ultimoMensaje = '';
                        this.ultimoError = false;
                        try {
                            const data = await this.solicitarAplicar(this.cursos[index]);
                            if (data.ok) {
                                this.aplicarResultado(index, data);
                                this.ultimoMensaje = data.revisar ? data.mensaje : 'Curso aplicado desde plantilla.';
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
