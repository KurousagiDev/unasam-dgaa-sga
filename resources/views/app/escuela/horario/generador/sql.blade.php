@extends('layouts.nifty3.app')

@section('pagetitle', 'Método SQL - Generador de horarios - ' . $escuela->abreviatura)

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
            <li class="breadcrumb-item active" aria-current="page">Método SQL</li>
        </ol>
    </nav>
    <h1 class="page-title mb-1 mt-3 display-6 fw-bold">Método SQL</h1>
    <p class="lead">Generación de horarios — {{ $escuela->nombre }}</p>
@endsection

@section('content')
    @if(user()->administrador())
        <div class="row" id="app">
            <div class="col-lg-8">
                <div class="card border">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Método SQL — Generación de horarios</h5>
                    </div>
                    <div class="card-body">
                        <div class="row align-items-center g-3">
                            <div class="col-md-8">
                                <p class="mb-2">
                                    Está a punto de generar horarios según el siguiente detalle, por favor revise si
                                    todos los datos son correctos:
                                </p>
                                <h5 class="mb-0">Por favor <strong>NO CIERRE</strong> esta página hasta que el proceso termine.</h5>
                            </div>
                            <div class="col-md-4 text-md-center">
                                <button type="button"
                                        class="btn btn-outline-success rounded-pill"
                                        :disabled="programandoLote || programando !== ''"
                                        @click="iniciarProgramacion()">
                                    Iniciar Programación
                                </button>
                            </div>
                            <input type="hidden" id="cursos" value='{!! json_encode($cursos) !!}'>
                        </div>

                        <div class="mt-3" v-if="programandoLote || ultimoMensaje">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <small class="text-muted">
                                    Progreso: @{{ progreso }} / @{{ cursos.length }}
                                    <span v-if="cursoActual">— @{{ cursoActual }}</span>
                                </small>
                                <small>@{{ porcentajeProgreso }}%</small>
                            </div>
                            <div class="progress" style="height: 8px">
                                <div class="progress-bar"
                                     :class="ultimoError ? 'bg-danger' : 'bg-success'"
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
                                    <th>Gru.</th>
                                    <th>Tipo Hora</th>
                                    <th>Ambientes</th>
                                    <th>Estado</th>
                                    <th></th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="(curso, key) in cursos" :key="key">
                                    <td>@{{ curso.curso_id }}</td>
                                    <td>@{{ curso.curso }}</td>
                                    <td>@{{ curso.ciclo }}</td>
                                    <td>@{{ curso.seccion }}</td>
                                    <td>@{{ curso.grupo }}</td>
                                    <td>@{{ curso.tipo_hora }}</td>
                                    <td>
                                        <span class="badge bg-danger"
                                              role="button"
                                              @click="verAmbientes(curso)"
                                              v-if="curso.ambientes && curso.enforzar_ambiente">@{{ curso.ambientes }}</span>
                                        <span class="badge bg-success"
                                              role="button"
                                              @click="verAmbientes(curso)"
                                              v-if="curso.ambientes && !curso.enforzar_ambiente">@{{ curso.ambientes }}</span>
                                        <span class="badge bg-info"
                                              v-if="!curso.ambientes">Sin restricción</span>
                                    </td>
                                    <td>
                                        <span v-if="curso.estado" class="badge bg-success">Programado</span>
                                        <span v-else-if="curso.error" class="badge bg-warning text-dark"
                                              :title="curso.error">Error</span>
                                        <span v-else class="badge bg-danger">No programado</span>
                                    </td>
                                    <td class="text-center">
                                        <button type="button"
                                                class="btn btn-sm btn-success rounded-pill"
                                                v-if="!curso.estado"
                                                @click="programarIndividual(key)"
                                                :disabled="programandoLote || programando !== ''">
                                            Programar
                                        </button>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card border">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            Método SQL
                            <small class="text-muted d-block">{{ $escuela->nombre }}</small>
                        </h5>
                    </div>
                    <div class="card-body">
                        <h5 class="mb-3">Sobre la generación de horarios</h5>
                        <p>
                            Este horario autogenerado solo será válido y apto para su publicación, si usted
                            concluye satisfactoriamente con el proceso de la validación de horarios. Siendo esta
                            una propuesta opcional que los directores de escuela pueden optar para evitar
                            inconvenientes a la hora de programar los horarios.
                        </p>
                        <p class="fw-bold text-uppercase mb-2">Atención</p>
                        <h5>
                            La función de generación de horarios es experimental y OPCIONAL, al aceptar la
                            generación de horarios usted acepta tener conocimiento de estas restricciones.
                        </h5>
                        <hr>
                        @if(user()->administrador())
                            <div class="mb-3">
                                <label for="ciclo" class="form-label">Índice de inicio</label>
                                <input type="text" class="form-control" id="ciclo" v-model="ciclo"
                                       placeholder="0">
                                <div class="form-text">Posición en la lista desde la que inicia el lote (0 = primero).</div>
                            </div>
                        @endif

                        <div v-if="resultados.length">
                            <hr>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="mb-0">Resumen de respuestas</h6>
                                <button type="button"
                                        class="btn btn-sm btn-outline-secondary"
                                        @click="resultados = []"
                                        :disabled="programandoLote || programando !== ''">
                                    Limpiar
                                </button>
                            </div>
                            <div class="d-flex flex-wrap gap-2 mb-2">
                                <span class="badge bg-success">Éxitos: @{{ resumenResultados.exitos }}</span>
                                <span class="badge bg-danger">Errores: @{{ resumenResultados.errores }}</span>
                                <span class="badge bg-secondary">Total: @{{ resultados.length }}</span>
                            </div>

                            <h6 class="mb-2">Consolidado por mensaje</h6>
                            <div class="table-responsive mb-3">
                                <table class="table table-sm table-bordered align-middle mb-0" style="font-size: 11px">
                                    <thead class="table-light">
                                    <tr>
                                        <th>Mensaje</th>
                                        <th class="text-center" style="width: 70px">Cant.</th>
                                        <th class="text-center" style="width: 70px">OK</th>
                                        <th class="text-center" style="width: 70px">Error</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr v-for="(grupo, gIdx) in consolidadoPorMensaje" :key="gIdx"
                                        :class="grupo.errores && !grupo.exitos ? 'table-danger' : (grupo.errores ? 'table-warning' : '')">
                                        <td style="white-space: normal;">@{{ grupo.mensaje }}</td>
                                        <td class="text-center fw-bold">@{{ grupo.count }}</td>
                                        <td class="text-center">
                                            <span v-if="grupo.exitos" class="badge bg-success">@{{ grupo.exitos }}</span>
                                            <span v-else class="text-muted">0</span>
                                        </td>
                                        <td class="text-center">
                                            <span v-if="grupo.errores" class="badge bg-danger">@{{ grupo.errores }}</span>
                                            <span v-else class="text-muted">0</span>
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>

                            <h6 class="mb-2">Detalle por curso</h6>
                            <div class="table-responsive" style="max-height: 360px; overflow-y: auto;">
                                <table class="table table-sm table-bordered align-middle mb-0" style="font-size: 11px">
                                    <thead class="table-light sticky-top">
                                    <tr>
                                        <th>#</th>
                                        <th>Código</th>
                                        <th>Curso</th>
                                        <th>Tipo</th>
                                        <th>Resultado</th>
                                        <th>Mensaje</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr v-for="(item, idx) in resultados" :key="idx"
                                        :class="item.ok ? '' : 'table-danger'">
                                        <td>@{{ idx + 1 }}</td>
                                        <td>@{{ item.curso_id }}</td>
                                        <td>
                                            <span class="d-inline-block text-truncate" style="max-width: 120px"
                                                  :title="item.curso">@{{ item.curso }}</span>
                                            <div class="text-muted">
                                                Ciclo @{{ item.ciclo }} · Sec. @{{ item.seccion }} · Gru. @{{ item.grupo }}
                                            </div>
                                        </td>
                                        <td>@{{ item.tipo_hora }}</td>
                                        <td>
                                            <span v-if="item.ok" class="badge bg-success">OK</span>
                                            <span v-else class="badge bg-danger">Error</span>
                                        </td>
                                        <td>
                                            <span class="d-inline-block" style="max-width: 140px; white-space: normal;"
                                                  :title="item.mensaje">@{{ item.mensaje }}</span>
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <teleport to="body">
                @include('app.escuela.horario.generador.index.modal_ambientes')
            </teleport>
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

@section('css')
    <link rel="stylesheet" href="{{ asset('css/plugins/select2.css') }}">
@endsection

@section('js')
    @if(user()->administrador())
    <script src="{{ asset('js/plugins/select2.js') }}"></script>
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

            Vue.createApp({
                data() {
                    return {
                        cursos: [],
                        curso: {},
                        ciclo: 0,
                        programando: '',
                        programandoLote: false,
                        progreso: 0,
                        cursoActual: '',
                        ultimoMensaje: '',
                        ultimoError: false,
                        resultados: [],
                        ambientes: [],
                        ambientes_programados: []
                    };
                },
                computed: {
                    porcentajeProgreso() {
                        if (!this.cursos.length) {
                            return 0;
                        }
                        return Math.round((this.progreso / this.cursos.length) * 100);
                    },
                    resumenResultados() {
                        let exitos = 0;
                        let errores = 0;
                        this.resultados.forEach(function (item) {
                            if (item.ok) {
                                exitos++;
                            } else {
                                errores++;
                            }
                        });
                        return { exitos: exitos, errores: errores };
                    },
                    consolidadoPorMensaje() {
                        const mapa = {};
                        this.resultados.forEach(function (item) {
                            const mensaje = (item.mensaje || '').trim() || '(sin mensaje)';
                            if (!mapa[mensaje]) {
                                mapa[mensaje] = {
                                    mensaje: mensaje,
                                    count: 0,
                                    exitos: 0,
                                    errores: 0
                                };
                            }
                            mapa[mensaje].count++;
                            if (item.ok) {
                                mapa[mensaje].exitos++;
                            } else {
                                mapa[mensaje].errores++;
                            }
                        });
                        return Object.keys(mapa)
                            .map(function (key) { return mapa[key]; })
                            .sort(function (a, b) {
                                if (b.count !== a.count) {
                                    return b.count - a.count;
                                }
                                return a.mensaje.localeCompare(b.mensaje);
                            });
                    }
                },
                mounted() {
                    const cursosEl = document.getElementById('cursos');
                    if (cursosEl && cursosEl.value) {
                        try {
                            this.cursos = JSON.parse(cursosEl.value);
                        } catch (e) {
                            this.cursos = [];
                        }
                        cursosEl.remove();
                    }
                    this.progreso = this.cursos.filter(function (c) { return !!c.estado; }).length;
                },
                methods: {
                    respuestaProgramacion(response) {
                        const data = (response && response.data) ? response.data : {};
                        return {
                            ok: !!data.ok,
                            mensaje: data.mensaje || 'Respuesta sin mensaje',
                            curso_id: data.curso_id || null
                        };
                    },
                    errorProgramacion(error) {
                        if (error && error.response && error.response.data) {
                            return {
                                ok: false,
                                mensaje: error.response.data.mensaje || 'Error al programar',
                                curso_id: error.response.data.curso_id || null
                            };
                        }
                        return {
                            ok: false,
                            mensaje: 'Error de comunicación con el servidor',
                            curso_id: null
                        };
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
                        if (!actual) {
                            return;
                        }
                        this.registrarResultado(actual, resultado);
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
                    iniciarProgramacion() {
                        if (this.programandoLote || this.programando !== '') {
                            return;
                        }
                        this.programandoLote = true;
                        this.resultados = [];
                        this.ultimoMensaje = '';
                        this.ultimoError = false;
                        this.programa(Number(this.ciclo) || 0);
                    },
                    programarIndividual(index) {
                        if (this.programando !== '' || this.programandoLote) {
                            return;
                        }
                        this.programando = index;
                        this.ultimoMensaje = '';
                        this.ultimoError = false;
                        this.cursoActual = (this.cursos[index].curso_id || '') + ' ' + (this.cursos[index].curso || '');
                        axios.post('/escuela/' + escuelaId + '/generador', {
                            curso: this.cursos[index]
                        }).then((response) => {
                            const resultado = this.respuestaProgramacion(response);
                            this.aplicarResultado(index, resultado);
                            if (!resultado.ok) {
                                alert(resultado.mensaje);
                            }
                            this.programando = '';
                        }).catch((error) => {
                            const resultado = this.errorProgramacion(error);
                            this.aplicarResultado(index, resultado);
                            alert(resultado.mensaje);
                            this.programando = '';
                        });
                    },
                    programa(index) {
                        if (index >= this.cursos.length) {
                            this.programandoLote = false;
                            const errores = this.cursos.filter(function (c) { return !!c.error && !c.estado; }).length;
                            this.ultimoError = errores > 0;
                            this.ultimoMensaje = 'Programación finalizada: ' + this.progreso + ' de ' + this.cursos.length
                                + (errores > 0 ? ' (' + errores + ' con error)' : '');
                            this.cursoActual = '';
                            return;
                        }

                        const actual = this.cursos[index];
                        this.cursoActual = (actual.curso_id || '') + ' ' + (actual.curso || '');

                        if (actual.estado) {
                            this.$nextTick(() => {
                                this.programa(index + 1);
                            });
                            return;
                        }

                        axios.post('/escuela/' + escuelaId + '/generador', {
                            curso: actual
                        }).then((response) => {
                            const resultado = this.respuestaProgramacion(response);
                            this.aplicarResultado(index, resultado);
                            this.$nextTick(() => {
                                this.programa(index + 1);
                            });
                        }).catch((error) => {
                            const resultado = this.errorProgramacion(error);
                            this.aplicarResultado(index, resultado);
                            this.$nextTick(() => {
                                this.programa(index + 1);
                            });
                        });
                    },
                    initSelectAmbientes() {
                        const $sel = $('#ambientes_programados');
                        if ($sel.hasClass('select2-hidden-accessible')) {
                            $sel.off('change.vue').select2('destroy');
                        }
                        $sel.select2({
                            width: '100%',
                            dropdownParent: $('#agregar_ambiente_modal')
                        });
                        $sel.val(this.ambientes_programados).trigger('change');
                        $sel.off('change.vue').on('change.vue', () => {
                            this.ambientes_programados = $sel.val() || [];
                        });
                    },
                    verAmbientes(curso) {
                        axios.get('/escuela/' + escuelaId + '/generador/' + curso.id + '/edit')
                            .then((response) => {
                                this.ambientes = response.data.ambientes;
                                this.ambientes_programados = response.data.ambientes_programados;
                                this.curso = curso;
                                this.$nextTick(() => {
                                    this.initSelectAmbientes();
                                    bootstrap.Modal.getOrCreateInstance(
                                        document.getElementById('agregar_ambiente_modal')
                                    ).show();
                                });
                            });
                    },
                    guardarAmbientes(curso) {
                        axios.put('/escuela/' + escuelaId + '/generador/' + curso.id, {
                            ambientes: this.ambientes_programados
                        }).then(() => {
                            bootstrap.Modal.getOrCreateInstance(
                                document.getElementById('agregar_ambiente_modal')
                            ).hide();
                            curso.ambientes = this.ambientes_programados;
                        });
                    }
                }
            }).mount('#app');
        })();
    </script>
    @endif
@endsection
