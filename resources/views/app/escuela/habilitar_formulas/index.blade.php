@extends('layouts.nifty3.app')
@section('pagetitle', 'Habilitar fórmulas vencidas')

@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Inicio</a></li>
            <li class="breadcrumb-item"><a href="#">{{ $escuela->nombre }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">Habilitar fórmulas</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Habilitar fórmulas vencidas</h1>
    <p class="lead mb-0">
        Reapertura temporal del ingreso de notas para cursos con fórmulas fuera de plazo — semestre {{ $semestre }}
    </p>
@endsection

@section('content')
    <div class="row g-3" id="app">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row g-2 align-items-end mb-3">
                        <div class="col-md-5">
                            <label for="escuela_id" class="form-label">Escuela</label>
                            <select class="form-select" id="escuela_id" v-model="escuelaId">
                                @foreach ($escuelas as $e)
                                    <option value="{{ $e->id }}">{{ $e->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="semestre" class="form-label">Semestre</label>
                            <input type="text" class="form-control" id="semestre" v-model="semestre">
                        </div>
                        <div class="col-md-2">
                            <a :href="'/escuela/' + escuelaId + '/habilitar_formulas?semestre=' + encodeURIComponent(semestre)"
                               class="btn btn-secondary w-100">
                                Filtrar
                            </a>
                        </div>
                    </div>

                    <div class="row g-2 align-items-end mb-3" v-if="cursos.length">
                        <div class="col-md-8">
                            <label for="busqueda" class="form-label">Buscar</label>
                            <input type="search" class="form-control" id="busqueda"
                                   v-model.trim="busqueda"
                                   placeholder="Curso, código, docente, DNI o sección…">
                        </div>
                        <div class="col-md-4 text-md-end">
                            <span class="text-muted small"
                                  v-text="cursosFiltrados.length + ' de ' + cursos.length"></span>
                        </div>
                    </div>

                    <div v-if="!cursos.length" class="alert alert-info mb-0">
                        No hay cursos con fórmulas vencidas en este semestre.
                    </div>

                    <div v-else-if="!cursosFiltrados.length" class="alert alert-warning mb-0">
                        Ningún curso coincide con los filtros.
                    </div>

                    <div class="table-responsive" v-else>
                        <table class="table table-bordered table-sm align-middle">
                            <thead class="table-light">
                            <tr>
                                <th>Curso</th>
                                <th class="text-center">Sección</th>
                                <th>Docente</th>
                                <th class="text-center">Vencidas</th>
                                <th>Fórmulas vencidas</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr v-for="curso in cursosFiltrados" :key="curso.curso_programado_id">
                                <td>
                                    <div class="fw-semibold" v-text="curso.nombre_curso"></div>
                                    <small class="text-muted" v-text="curso.curso + ' · Curr. ' + curso.curricula"></small>
                                </td>
                                <td class="text-center" v-text="curso.seccion"></td>
                                <td class="small">
                                    <div v-text="curso.docente"></div>
                                    <div class="fw-bold" v-if="curso.docente_dni" v-text="curso.docente_dni"></div>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-warning text-dark" v-text="curso.cantidad_vencidas"></span>
                                </td>
                                <td>
                                    <div class="table-responsive">
                                        <table class="table table-sm table-borderless mb-0 small">
                                            <thead>
                                            <tr class="text-muted">
                                                <th class="py-0">Var.</th>
                                                <th class="py-0">Modificable hasta</th>
                                                <th class="py-0">Estado</th>
                                                <th class="py-0 text-center">Acción</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <tr v-for="f in curso.formulas_vencidas" :key="f.id">
                                                <td class="py-1 fw-semibold" v-text="f.variable"></td>
                                                <td class="py-1">
                                                    <span v-text="f.modificable_hasta"></span>
                                                    <span class="badge bg-danger ms-1"
                                                          v-text="f.dias_vencida + (f.dias_vencida === 1 ? ' día' : ' días')"></span>
                                                </td>
                                                <td class="py-1">
                                                    <span v-if="f.ya_habilitado" class="badge bg-success">
                                                        Ya habilitada
                                                        <span v-if="f.habilitacion && f.habilitacion.hasta"
                                                              v-text="'hasta ' + f.habilitacion.hasta"></span>
                                                    </span>
                                                    <span v-else class="badge bg-secondary">Pendiente</span>
                                                </td>
                                                <td class="py-1 text-center text-nowrap">
                                                    <button type="button"
                                                            class="btn btn-sm btn-primary"
                                                            :disabled="f.ya_habilitado && !esAdmin"
                                                            @click="abrirModal(curso, f)">
                                                        <i class="pli-unlock me-1"></i>
                                                        Habilitar
                                                    </button>
                                                </td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Modal --}}
        <div class="modal fade" id="modalHabilitar" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content" v-if="cursoActivo && formulaActiva">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            Habilitar <span v-text="formulaActiva.variable"></span>
                            — <span v-text="cursoActivo.nombre_curso"></span>
                            (Sec. <span v-text="cursoActivo.seccion"></span>)
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body">
                        <p class="small text-muted">
                            Se reabrirá el ingreso de notas de esta fórmula
                            (<span v-if="!esAdmin">por @{{ diasDefault }} días calendario</span>
                            <span v-else>hasta la fecha que indique</span>.
                        </p>
                        <div class="mb-3">
                            <label class="form-label">Justificación <span class="text-danger">*</span></label>
                            <textarea class="form-control" rows="3" v-model="form.justificacion"
                                      placeholder="Motivo de la reapertura" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Documento (PDF, opcional)</label>
                            <input type="file" class="form-control" accept="application/pdf"
                                   @change="onFileChange">
                        </div>
                        <div class="mb-3" v-if="esAdmin">
                            <label class="form-label">Habilitado hasta <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" v-model="form.habilitado_hasta"
                                   :min="minFecha">
                        </div>
                        <div class="alert alert-warning small mb-0" v-if="formulaActiva.ya_habilitado && esAdmin">
                            Esta fórmula ya tiene una habilitación. Como administrador puede volver a habilitarla.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn btn-primary" :disabled="saving" @click="guardar">
                            <span v-if="saving">Guardando…</span>
                            <span v-else>Confirmar habilitación</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

{{-- Modal y backdrop deben vivir en body: .content__boxed tiene z-index 99 y atrapa el stacking del modal. --}}
@section('css')
    <style>
        body > .modal { z-index: 1055; }
        body > .modal-backdrop { z-index: 1050; }
    </style>
@endsection

@section('js')
    <script>
        var token = document.head.querySelector('meta[name="token"]');
        if (token) {
            axios.defaults.headers.common['X-CSRF-TOKEN'] = token.getAttribute('value');
        }
        axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

        Vue.createApp({
            data: function () {
                return {
                    escuelaId: {{ (int) $escuela->id }},
                    semestre: {!! json_encode($semestre) !!},
                    cursos: {!! json_encode(array_values($cursosConVencidas)) !!},
                    esAdmin: {{ $esAdmin ? 'true' : 'false' }},
                    diasDefault: {{ (int) \App\Formula::DIAS_MODIFICABLE }},
                    fechaDefault: {!! json_encode($fechaDefault) !!},
                    minFecha: {!! json_encode(\Carbon\Carbon::tomorrow()->format('Y-m-d')) !!},
                    busqueda: '',
                    cursoActivo: null,
                    formulaActiva: null,
                    form: {
                        justificacion: '',
                        documento: null,
                        habilitado_hasta: {!! json_encode($fechaDefault) !!}
                    },
                    saving: false,
                    modal: null
                };
            },
            computed: {
                cursosFiltrados: function () {
                    var q = (this.busqueda || '').toLowerCase();
                    return this.cursos.filter(function (curso) {
                        if (!(curso.formulas_vencidas || []).length) {
                            return false;
                        }
                        if (!q) {
                            return true;
                        }
                        var variables = (curso.formulas_vencidas || []).map(function (f) {
                            return f.variable;
                        }).join(' ');
                        var haystack = [
                            curso.nombre_curso,
                            curso.curso,
                            curso.docente,
                            curso.docente_dni,
                            curso.seccion,
                            curso.curricula,
                            variables
                        ].join(' ').toLowerCase();
                        return haystack.indexOf(q) !== -1;
                    });
                }
            },
            mounted: function () {
                var el = document.getElementById('modalHabilitar');
                if (el && window.bootstrap) {
                    // Sacar el modal del stacking context de .content__boxed (z-index 99)
                    // para que quede al mismo nivel que .modal-backdrop en body.
                    if (el.parentNode !== document.body) {
                        document.body.appendChild(el);
                    }
                    this.modal = new bootstrap.Modal(el);
                }
            },
            methods: {
                abrirModal: function (curso, formula) {
                    var self = this;
                    if (formula.ya_habilitado && !this.esAdmin) {
                        return;
                    }
                    this.cursoActivo = curso;
                    this.formulaActiva = formula;
                    this.form.justificacion = '';
                    this.form.documento = null;
                    this.form.habilitado_hasta = this.fechaDefault;
                    this.$nextTick(function () {
                        if (self.modal) {
                            self.modal.show();
                        }
                    });
                },
                onFileChange: function (e) {
                    this.form.documento = e.target.files && e.target.files[0] ? e.target.files[0] : null;
                },
                marcarFormulaHabilitada: function (hasta) {
                    var curso = this.cursoActivo;
                    var formula = this.formulaActiva;
                    if (!curso || !formula) {
                        return;
                    }
                    formula.ya_habilitado = true;
                    formula.habilitacion = { hasta: hasta, desde: null };
                    // Al habilitarse ya no está vencida: quitarla del listado
                    curso.formulas_vencidas = (curso.formulas_vencidas || []).filter(function (f) {
                        return f.id !== formula.id;
                    });
                    curso.cantidad_vencidas = curso.formulas_vencidas.length;
                    if (!curso.formulas_vencidas.length) {
                        this.cursos = this.cursos.filter(function (c) {
                            return c.curso_programado_id !== curso.curso_programado_id;
                        });
                    }
                },
                guardar: function () {
                    var self = this;
                    if (!self.cursoActivo || !self.formulaActiva) {
                        return;
                    }
                    if (!self.form.justificacion || self.form.justificacion.length < 10) {
                        Swal.fire({ icon: 'warning', title: 'Justificación', text: 'Ingrese una justificación (mínimo 10 caracteres).' });
                        return;
                    }
                    if (self.esAdmin && !self.form.habilitado_hasta) {
                        Swal.fire({ icon: 'warning', title: 'Fecha', text: 'Indique hasta cuándo habilitar.' });
                        return;
                    }

                    var fd = new FormData();
                    fd.append('formula_id', self.formulaActiva.id);
                    fd.append('justificacion', self.form.justificacion);
                    fd.append('semestre', self.semestre);
                    if (self.esAdmin) {
                        fd.append('habilitado_hasta', self.form.habilitado_hasta);
                    }
                    if (self.form.documento) {
                        fd.append('documento', self.form.documento);
                    }

                    self.saving = true;
                    axios.post(
                        '/escuela/' + self.escuelaId + '/habilitar_formulas/' + self.cursoActivo.curso_programado_id,
                        fd,
                        { headers: { 'Content-Type': 'multipart/form-data' } }
                    ).then(function (response) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Habilitado',
                            text: response.data.message,
                            timer: 2500,
                            showConfirmButton: false
                        });
                        self.marcarFormulaHabilitada(response.data.habilitado_hasta);
                        if (self.modal) {
                            self.modal.hide();
                        }
                    }).catch(function (error) {
                        var message = 'No se pudo habilitar';
                        if (error.response && error.response.data) {
                            if (error.response.data.message) {
                                message = error.response.data.message;
                            } else if (error.response.data.justificacion) {
                                message = error.response.data.justificacion[0];
                            } else if (error.response.data.formula_id) {
                                message = error.response.data.formula_id[0];
                            }
                        }
                        Swal.fire({ icon: 'error', title: 'Error', text: message });
                    }).finally(function () {
                        self.saving = false;
                    });
                }
            }
        }).mount('#app');
    </script>
@endsection
