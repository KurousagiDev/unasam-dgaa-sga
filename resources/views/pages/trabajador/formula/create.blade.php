@extends('layouts.nifty3.app')
@section('pagetitle', 'Fórmulas')

@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Inicio</a></li>
            <li class="breadcrumb-item">
                <a href="{{ route('trabajador.show', $trabajador) }}">{{ encode($trabajador->NombreCompleto) }}</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">Fórmulas</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Registrar fórmulas</h1>
    <p class="lead">
        Defina las fórmulas de evaluación por curso
    </p>
@endsection

@section('content')
    <div class="row g-3" id="app">
        <div class="col-12 col-lg-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="mb-3">
                        <label for="semestres" class="form-label">Semestre</label>
                        <select class="form-select" id="semestres" v-model="semestre" @change="showCursos(semestre)">
                            @foreach($semestres as $key => $sem)
                                <option value="{{ $sem }}" {{ $key == 0 ? 'selected' : '' }}>{{ $sem }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="list-group list-group-flush formula-curso-list">
                        <a v-for="item in cursos" :key="item.curso_programado_id"
                           href="#"
                           class="list-group-item list-group-item-action"
                           :class="{ active: curso && curso.curso_programado_id === item.curso_programado_id }"
                           @click.prevent="showFormula(item)">
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <div>
                                    <div class="fw-semibold" v-text="item.nombre_curso + ' — Sección ' + item.seccion"></div>
                                    <small class="text-muted" v-text="item.nombre_escuela"></small>
                                </div>
                                <span class="badge" :class="item.nuevo ? 'bg-danger' : 'bg-success'"
                                      v-text="item.nuevo ? 'Falta fórmula' : 'Correcto'"></span>
                            </div>
                        </a>
                        <div v-if="!cursos.length" class="text-muted text-center py-3">
                            No hay cursos para este semestre.
                        </div>
                    </div>

                    <div v-if="curso && curso.curso_programado_id" class="mt-3 pt-3 border-top">
                        <div v-if="curso.nuevo" class="mb-3">
                            <p class="text-center fw-semibold mb-1">
                                <span v-text="getFormulaText(curso.variables)"></span>
                            </p>
                            <p class="text-center text-muted mb-0" v-text="sumarPesosVariable(curso.variables)"></p>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            <button v-if="curso.nuevo && variables.length > 0"
                                    type="button"
                                    class="btn btn-primary"
                                    @click="guardarFormulas()">
                                <i class="pli-disk me-1"></i>
                                Guardar
                            </button>
                            <button v-if="!curso.nuevo"
                                    type="button"
                                    class="btn btn-outline-danger"
                                    @click="guardarFormulas()">
                                <i class="pli-disk me-1"></i>
                                Eliminar y guardar
                            </button>
                            <a v-if="!curso.nuevo"
                               :href="'{{ url('trabajador/' . $trabajador->Trabajador . '/formula') }}/' + curso.curso_programado_id + '/edit'"
                               class="btn btn-outline-primary">
                                <i class="pli-pencil me-1"></i>
                                Editar
                            </a>
                        </div>
                        <p v-if="curso.nuevo" class="text-danger small mt-2 mb-0">
                            Asegúrese de que la fórmula ingresada sea la correcta.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-8" v-if="curso && curso.curso_programado_id">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                        <div>
                            <h5 class="card-title mb-0" v-text="curso.nombre_escuela"></h5>
                            <small class="text-muted" v-text="curso.nombre_curso"></small>
                        </div>
                        <button type="button"
                                class="btn btn-sm btn-outline-secondary btn-icon"
                                @click.prevent="addCriterio()"
                                data-bs-toggle="tooltip"
                                title="Agregar criterio">
                            <i class="pli-add"></i>
                        </button>
                    </div>

                    <form id="form" @submit.prevent>
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th width="10%">Variable</th>
                                        <th width="40%">Descripción</th>
                                        <th width="10%">Peso</th>
                                        <th width="20%">Fecha</th>
                                        <th width="20%" class="text-center">Control</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-for="(variable, vIndex) in variables" :key="'v-' + vIndex">
                                        <tr>
                                            <td>
                                                <input type="text" class="form-control form-control-sm"
                                                       v-model="variable.variable"
                                                       placeholder="Variable" maxlength="4" required>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control form-control-sm"
                                                       v-model="variable.descripcion"
                                                       placeholder="Descripción" required>
                                            </td>
                                            <td>
                                                <input type="number" class="form-control form-control-sm"
                                                       v-model="variable.peso"
                                                       placeholder="Peso" min="0" step="0.01" required>
                                            </td>
                                            <td>
                                                <input type="date" class="form-control form-control-sm"
                                                       :value="toIsoDate(variable.fecha_programada)"
                                                       @input="variable.fecha_programada = fromIsoDate($event.target.value)"
                                                       required>
                                            </td>
                                            <td class="text-nowrap text-center">
                                                <button type="button"
                                                        class="btn btn-sm btn-outline-danger btn-icon"
                                                        @click.prevent="destroy(vIndex)"
                                                        data-bs-toggle="tooltip"
                                                        title="Eliminar">
                                                    <i class="pli-trash"></i>
                                                </button>
                                                <button type="button"
                                                        class="btn btn-sm btn-icon"
                                                        :class="variable.visible ? 'btn-info' : (variable.detalles.length > 0 ? 'btn-success' : 'btn-outline-secondary')"
                                                        @click.prevent="toggleDetalles(variable)"
                                                        data-bs-toggle="tooltip"
                                                        title="Ver composición">
                                                    <i class="pli-list-view"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        <tr v-show="variable.visible">
                                            <td colspan="5" class="p-0 border-0">
                                                <div class="formula-composicion">
                                                    <div class="formula-composicion__header d-flex justify-content-between align-items-center gap-2">
                                                        <span class="fw-semibold">
                                                            <i class="pli-indent-first-line me-1"></i>
                                                            Composición de la variable
                                                            <span class="text-muted fw-normal" v-if="variable.variable"
                                                                  v-text="'(' + variable.variable + ')'"></span>
                                                        </span>
                                                        <button type="button"
                                                                class="btn btn-sm btn-outline-primary btn-icon"
                                                                @click.prevent="addDetalle(variable)"
                                                                data-bs-toggle="tooltip"
                                                                title="Añadir componente">
                                                            <i class="pli-add"></i>
                                                        </button>
                                                    </div>
                                                    <div class="formula-composicion__body"
                                                         v-if="variable.detalles.length > 0">
                                                        <table class="table table-sm table-bordered mb-0 bg-white">
                                                            <tbody>
                                                                <tr v-for="(detalle, dIndex) in variable.detalles"
                                                                    :key="'d-' + vIndex + '-' + dIndex">
                                                                    <td width="10%">
                                                                        <input type="text" class="form-control form-control-sm"
                                                                               v-model="detalle.variable"
                                                                               placeholder="Variable" maxlength="4" required>
                                                                    </td>
                                                                    <td width="40%">
                                                                        <input type="text" class="form-control form-control-sm"
                                                                               v-model="detalle.descripcion"
                                                                               placeholder="Descripción" required>
                                                                    </td>
                                                                    <td width="10%">
                                                                        <input type="number" class="form-control form-control-sm"
                                                                               v-model="detalle.peso"
                                                                               placeholder="Peso" min="0" step="0.01" required>
                                                                    </td>
                                                                    <td width="20%">
                                                                        <input type="date" class="form-control form-control-sm"
                                                                               :value="toIsoDate(detalle.fecha_programada)"
                                                                               @input="detalle.fecha_programada = fromIsoDate($event.target.value)"
                                                                               required>
                                                                    </td>
                                                                    <td width="20%" class="text-center">
                                                                        <button type="button"
                                                                                class="btn btn-sm btn-outline-danger btn-icon"
                                                                                @click.prevent="destroyDetalle(variable.detalles, dIndex)"
                                                                                data-bs-toggle="tooltip"
                                                                                title="Eliminar">
                                                                            <i class="pli-trash"></i>
                                                                        </button>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                    <p v-else class="text-muted small mb-0 mt-2">
                                                        Sin componentes. Use el botón + para añadir.
                                                    </p>
                                                </div>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </form>

                    <div class="mt-3 pt-3 border-top text-center" v-if="curso.variables">
                        <p class="fw-semibold mb-1">
                            <span v-text="getFormulaText(curso.variables, false)"></span>
                        </p>
                        <p class="text-muted" v-text="sumarPesosVariable(curso.variables)"></p>
                        <div v-for="(variable, index) in curso.variables" :key="'sum-' + index" class="mb-2">
                            <div class="fw-semibold" v-text="variable.variable + ': ' + variable.descripcion"></div>
                            <div v-text="getFormulaText(variable.detalles, true)"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('css')
    <style>
        .formula-curso-list {
            max-height: 420px;
            overflow-y: auto;
        }
        .btn-icon {
            width: 2rem;
            height: 2rem;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .formula-composicion {
            margin: 0.5rem 0.75rem 1rem;
            padding: 0.85rem 1rem;
            border-left: 4px solid #0d6efd;
            background: #f3f7ff;
            border-radius: 0.35rem;
            box-shadow: inset 0 0 0 1px rgba(13, 110, 253, 0.12);
        }
        .formula-composicion__header {
            margin-bottom: 0.75rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px dashed rgba(13, 110, 253, 0.35);
        }
        .formula-composicion__body {
            background: #fff;
            border-radius: 0.25rem;
        }
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
    </style>
@endsection

@section('js')
    <script src="{{ asset('js/plugins/lodash.js') }}"></script>
    <script>
        var formulaBaseUrl = '{{ url('trabajador/' . $trabajador->Trabajador . '/formula') }}';
        var token = document.head.querySelector('meta[name="token"]');
        if (token) {
            axios.defaults.headers.common['X-CSRF-TOKEN'] = token.getAttribute('value');
        }
        axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

        function defaultVariables() {
            return [
                { variable: 'UD1', descripcion: 'Unidad didáctica 1', peso: 1, detalles: [], visible: false },
                { variable: 'UD2', descripcion: 'Unidad didáctica 2', peso: 1, detalles: [], visible: false },
                { variable: 'UD3', descripcion: 'Unidad didáctica 3', peso: 1, detalles: [], visible: false },
                { variable: 'UD4', descripcion: 'Unidad didáctica 4', peso: 1, detalles: [], visible: false }
            ];
        }

        function toIsoDate(value) {
            if (!value) {
                return '';
            }
            var s = String(value);
            if (/^\d{4}-\d{2}-\d{2}/.test(s)) {
                return s.substring(0, 10);
            }
            var p = s.split(/[\/\-]/);
            if (p.length >= 3) {
                return p[2] + '-' + ('0' + p[1]).slice(-2) + '-' + ('0' + p[0]).slice(-2);
            }
            return '';
        }
        function fromIsoDate(value) {
            if (!value) {
                return '';
            }
            var p = String(value).substring(0, 10).split('-');
            if (p.length !== 3) {
                return '';
            }
            return p[2] + '/' + p[1] + '/' + p[0];
        }

        function refreshTooltips() {
            setTimeout(function () {
                document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (el) {
                    var existing = bootstrap.Tooltip.getInstance(el);
                    if (existing) {
                        existing.dispose();
                    }
                    new bootstrap.Tooltip(el);
                });
            }, 150);
        }

        Vue.createApp({
            data: function () {
                return {
                    cursos: {!! $cursos->values()->toJson() !!},
                    semestre: {!! json_encode(isset($semestres[0]) ? $semestres[0] : '') !!},
                    curso: {},
                    variables: defaultVariables()
                };
            },
            mounted: function () {
                this.prepareCursos();
                if (this.cursos.length) {
                    this.showFormula(this.cursos[0]);
                }
                refreshTooltips();
            },
            methods: {
                toIsoDate: toIsoDate,
                fromIsoDate: fromIsoDate,
                notify: function (icon, title, text) {
                    Swal.fire({
                        icon: icon === 'danger' ? 'error' : icon,
                        title: title,
                        text: text,
                        timer: icon === 'success' ? 2500 : undefined,
                        showConfirmButton: icon !== 'success'
                    });
                },
                prepareCursos: function () {
                    var self = this;
                    this.cursos.forEach(function (curso) {
                        if (!curso.variables || !curso.variables.length) {
                            curso.variables = defaultVariables();
                            curso.nuevo = true;
                        } else if (typeof curso.nuevo === 'undefined') {
                            curso.nuevo = false;
                        }
                        curso.variables.forEach(function (variable) {
                            if (!variable.detalles) {
                                variable.detalles = [];
                            }
                            if (typeof variable.visible === 'undefined') {
                                variable.visible = false;
                            }
                        });
                    });
                },
                showCursos: function (semestre) {
                    var self = this;
                    axios.get(formulaBaseUrl, { params: { semestre: semestre } })
                        .then(function (response) {
                            self.cursos = response.data;
                            self.prepareCursos();
                            if (self.cursos.length) {
                                self.showFormula(self.cursos[0]);
                            } else {
                                self.curso = {};
                                self.variables = defaultVariables();
                            }
                        })
                        .catch(function () {
                            self.notify('error', 'Error', 'No se pudieron cargar los cursos');
                        });
                },
                showFormula: function (curso) {
                    this.curso = curso;
                    this.variables = curso.variables || defaultVariables();
                    refreshTooltips();
                },
                destroy: function (index) {
                    this.variables.splice(index, 1);
                    refreshTooltips();
                },
                destroyDetalle: function (detalles, index) {
                    detalles.splice(index, 1);
                    refreshTooltips();
                },
                addDetalle: function (variable) {
                    variable.detalles.push({
                        variable: '', descripcion: '', peso: 1, fecha_programada: ''
                    });
                    refreshTooltips();
                },
                toggleDetalles: function (variable) {
                    variable.visible = !variable.visible;
                    if (variable.visible) {
                    }
                    refreshTooltips();
                },
                guardarFormulas: function () {
                    var self = this;
                    var form = document.getElementById('form');
                    if (form && !form.checkValidity()) {
                        this.notify('warning', 'No guardado', 'Está intentando guardar variables vacías.');
                        form.reportValidity();
                        return;
                    }

                    Swal.fire({
                        title: '¿Guardar fórmula?',
                        text: 'Esto eliminará cualquier nota ya ingresada en este curso.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Sí, guardar',
                        cancelButtonText: 'Cancelar'
                    }).then(function (result) {
                        if (!result.isConfirmed) {
                            self.notify('warning', 'No guardado', 'Cancelado');
                            return;
                        }
                        axios.post(formulaBaseUrl, {
                            curso_programado_id: self.curso.curso_programado_id,
                            variables: self.curso.variables
                        }).then(function () {
                            self.curso.nuevo = false;
                            self.notify('success', 'Completado', 'Fórmula guardada');
                        }).catch(function (error) {
                            var message = (error.response && error.response.data && error.response.data.message)
                                ? error.response.data.message
                                : 'No se pudo guardar la fórmula';
                            self.notify('error', 'Error', message);
                        });
                    });
                },
                addCriterio: function () {
                    this.variables.push({
                        variable: '', descripcion: '', peso: 1,
                        detalles: [], visible: false, fecha_programada: ''
                    });
                    refreshTooltips();
                },
                sumarPesosVariable: function (variables) {
                    if (!variables || !variables.length) {
                        return '0.00';
                    }
                    var suma = _.sumBy(variables, function (o) {
                        return parseFloat(o.peso) || 0;
                    });
                    return suma.toFixed(2);
                },
                getFormulaText: function (variables, bool) {
                    if (!variables || !variables.length) {
                        return '';
                    }
                    var formula = '';
                    for (var index in variables) {
                        if (!variables.hasOwnProperty(index)) continue;
                        var item = variables[index];
                        var peso;
                        if (item.peso % 1 != 0) {
                            peso = parseFloat(item.peso).toFixed(2);
                        } else {
                            peso = item.peso;
                        }
                        var piece = bool ? '(' + item.variable + ')' : (peso + '(' + item.variable + ')');
                        formula = formula === '' ? piece : (formula + ' + ' + piece);
                    }
                    return formula;
                }
            }
        }).mount('#app');
    </script>
@endsection
