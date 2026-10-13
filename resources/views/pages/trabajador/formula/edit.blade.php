@extends('layouts.nifty3.app')
@section('pagetitle', 'Editar fórmula')

@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Inicio</a></li>
            <li class="breadcrumb-item">
                <a href="{{ route('trabajador.show', $trabajador) }}">{{ encode($trabajador->NombreCompleto) }}</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('trabajador.formula.create', $trabajador) }}">Fórmulas</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">
                {{ encode(isset($curso->nombre_curso) ? $curso->nombre_curso : 'Editar') }}
                @if(!empty($curso->seccion))
                    — Sec. {{ $curso->seccion }}
                @endif
            </li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Editar fórmula</h1>
    <p class="lead mb-0">
        Modifique criterios y componentes de evaluación
    </p>
@endsection

@section('content')
    <div class="row g-3" id="app">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                        <div>
                            <h5 class="card-title mb-0" v-text="curso.nombre_escuela"></h5>
                            <small class="text-muted" v-text="curso.nombre_curso"></small>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            @if(user()->administrador())
                                <button type="button"
                                        class="btn btn-sm btn-outline-warning"
                                        @click.prevent="corregirTipos()"
                                        data-bs-toggle="tooltip"
                                        title="Evaluar y corregir tipos de variables inconsistentes">
                                    <i class="pli-repair"></i>
                                    Corregir tipos
                                </button>
                            @endif
                            <button type="button"
                                    class="btn btn-sm btn-outline-secondary btn-icon"
                                    @click.prevent="addCriterio()"
                                    data-bs-toggle="tooltip"
                                    title="Agregar criterio">
                                <i class="pli-add"></i>
                            </button>
                        </div>
                    </div>

                    <form id="form" @submit.prevent>
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th width="10%">Variable</th>
                                        <th width="28%">Descripción</th>
                                        <th width="10%">Peso</th>
                                        <th width="18%">Fecha</th>
                                        <th width="22%" class="text-center">Control</th>
                                        <th width="12%">Estado</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-for="(variable, vIndex) in curso.variables" :key="'v-' + (variable.id || vIndex)">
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
                                                        class="btn btn-sm btn-outline-success btn-icon"
                                                        v-if="!variable.id"
                                                        @click.prevent="saveCriterio(variable, 0, 0)"
                                                        data-bs-toggle="tooltip"
                                                        title="Guardar variable">
                                                    <i class="pli-check"></i>
                                                </button>
                                                <button type="button"
                                                        class="btn btn-sm btn-outline-info btn-icon"
                                                        v-if="variable.id"
                                                        @click.prevent="updateVariable(variable)"
                                                        data-bs-toggle="tooltip"
                                                        title="Guardar modificaciones">
                                                    <i class="pli-refresh"></i>
                                                </button>
                                                <button type="button"
                                                        class="btn btn-sm btn-outline-danger btn-icon"
                                                        v-if="!variable.id || (variable.modificado == 0 && variable.tipo == 1)"
                                                        @click.prevent="destroy(curso.variables, vIndex, variable)"
                                                        data-bs-toggle="tooltip"
                                                        title="Eliminar">
                                                    <i class="pli-trash"></i>
                                                </button>
                                                <button type="button"
                                                        class="btn btn-sm btn-icon"
                                                        :class="variable.visible ? 'btn-info' : (!variable.visible && variable.detalles && variable.detalles.length > 0 ? 'btn-success' : 'btn-outline-secondary')"
                                                        @click.prevent="toggleDetalles(variable)"
                                                        data-bs-toggle="tooltip"
                                                        title="Ver composición">
                                                    <i class="pli-list-view"></i>
                                                </button>
                                            </td>
                                            <td>
                                                <span class="badge"
                                                      :class="variable.class === 'label-danger' ? 'bg-danger' : 'bg-success'"
                                                      v-text="variable.estado || 'Guardado'"></span>
                                            </td>
                                        </tr>
                                        <tr v-show="variable.visible">
                                            <td colspan="6" class="p-0 border-0">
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
                                                         v-if="variable.detalles && variable.detalles.length > 0">
                                                        <table class="table table-sm table-bordered mb-0 bg-white">
                                                            <tbody>
                                                                <tr v-for="(detalle, dIndex) in variable.detalles"
                                                                    :key="'d-' + (detalle.id || dIndex)">
                                                                    <td width="10%">
                                                                        <input type="text" class="form-control form-control-sm"
                                                                               v-model="detalle.variable"
                                                                               placeholder="Variable" maxlength="4" required>
                                                                    </td>
                                                                    <td width="28%">
                                                                        <input type="text" class="form-control form-control-sm"
                                                                               v-model="detalle.descripcion"
                                                                               placeholder="Descripción" required>
                                                                    </td>
                                                                    <td width="10%">
                                                                        <input type="number" class="form-control form-control-sm"
                                                                               v-model="detalle.peso"
                                                                               placeholder="Peso" min="0" step="0.01" required>
                                                                    </td>
                                                                    <td width="18%">
                                                                        <input type="date" class="form-control form-control-sm"
                                                                               :value="toIsoDate(detalle.fecha_programada)"
                                                                               @input="detalle.fecha_programada = fromIsoDate($event.target.value)"
                                                                               required>
                                                                    </td>
                                                                    <td width="22%" class="text-nowrap text-center">
                                                                        <button type="button"
                                                                                class="btn btn-sm btn-outline-info btn-icon"
                                                                                v-if="detalle.id"
                                                                                @click.prevent="updateVariable(detalle)"
                                                                                data-bs-toggle="tooltip"
                                                                                title="Guardar modificaciones">
                                                                            <i class="pli-refresh"></i>
                                                                        </button>
                                                                        <button type="button"
                                                                                class="btn btn-sm btn-outline-success btn-icon"
                                                                                v-if="!detalle.id && variable.id"
                                                                                @click.prevent="saveCriterio(detalle, 1, variable.id)"
                                                                                data-bs-toggle="tooltip"
                                                                                title="Guardar variable">
                                                                            <i class="pli-check"></i>
                                                                        </button>
                                                                        <button type="button"
                                                                                class="btn btn-sm btn-outline-danger btn-icon"
                                                                                v-if="!detalle.id || (detalle.modificado == 0 && detalle.tipo == 1)"
                                                                                @click.prevent="destroy(variable.detalles, dIndex, detalle)"
                                                                                data-bs-toggle="tooltip"
                                                                                title="Eliminar">
                                                                            <i class="pli-trash"></i>
                                                                        </button>
                                                                    </td>
                                                                    <td width="12%">
                                                                        <span class="badge"
                                                                              :class="detalle.class === 'label-danger' ? 'bg-danger' : 'bg-success'"
                                                                              v-text="detalle.estado || 'Guardado'"></span>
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
                </div>
            </div>
        </div>
    </div>
@endsection

@section('css')
    <style>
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

        /** d/m/Y (API) ↔ Y-m-d (input type=date) */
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
                    curso: {!! json_encode($curso) !!}
                };
            },
            mounted: function () {
                if (!this.curso.variables) {
                    this.curso.variables = [];
                }
                this.curso.variables.forEach(function (variable) {
                    if (!variable.detalles) {
                        variable.detalles = [];
                    }
                    if (typeof variable.visible === 'undefined') {
                        variable.visible = false;
                    }
                });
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
                updateVariable: function (variable) {
                    var self = this;
                    if (!variable.id) {
                        return;
                    }
                    Swal.fire({
                        title: '¿Modificar esta variable?',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: 'Sí',
                        cancelButtonText: 'Cancelar'
                    }).then(function (result) {
                        if (!result.isConfirmed) {
                            self.notify('warning', 'No guardado', 'Cancelado');
                            return;
                        }
                        axios.patch(formulaBaseUrl + '/' + variable.id, { variable: variable })
                            .then(function (response) {
                                self.notify('success', 'Variable modificada', response.data.message);
                            })
                            .catch(function (error) {
                                var message = (error.response && error.response.data && error.response.data.message)
                                    ? error.response.data.message
                                    : 'No se pudo actualizar';
                                self.notify('error', 'Error', message);
                            });
                    });
                },
                destroy: function (parent, index, variable) {
                    var self = this;
                    if (variable && variable.id) {
                        Swal.fire({
                            title: '¿Eliminar este criterio?',
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonText: 'Sí, eliminar',
                            cancelButtonText: 'Cancelar'
                        }).then(function (result) {
                            if (!result.isConfirmed) {
                                self.notify('warning', 'No guardado', 'Cancelado');
                                return;
                            }
                            axios.delete(formulaBaseUrl + '/' + variable.id)
                                .then(function (response) {
                                    parent.splice(index, 1);
                                    if (response.data.padre) {
                                        self.aplicarPadreActualizado(response.data.padre);
                                    }
                                    self.notify('success', 'Eliminado', response.data.message);
                                    refreshTooltips();
                                })
                                .catch(function () {
                                    self.notify('error', 'Error', 'No se pudo eliminar');
                                });
                        });
                        return;
                    }
                    parent.splice(index, 1);
                    refreshTooltips();
                },
                aplicarPadreActualizado: function (padre) {
                    if (!padre || !padre.id) {
                        return;
                    }
                    this.curso.variables.forEach(function (parentVar) {
                        if (parentVar.id == padre.id) {
                            parentVar.tipo = padre.tipo;
                        }
                    });
                },
                addDetalle: function (variable) {
                    if (!variable.detalles) {
                        variable.detalles = [];
                    }
                    variable.detalles.push({
                        variable: '',
                        descripcion: '',
                        peso: 1,
                        fecha_programada: '',
                        estado: 'No guardado',
                        class: 'label-danger'
                    });
                    refreshTooltips();
                },
                toggleDetalles: function (variable) {
                    variable.visible = !variable.visible;
                    if (variable.visible) {
                    }
                    refreshTooltips();
                },
                addCriterio: function () {
                    this.curso.variables.push({
                        variable: '',
                        descripcion: '',
                        peso: 1,
                        detalles: [],
                        visible: false,
                        fecha_programada: '',
                        estado: 'No guardado',
                        class: 'label-danger'
                    });
                    refreshTooltips();
                },
                corregirTipos: function () {
                    var self = this;
                    Swal.fire({
                        title: '¿Corregir tipos inconsistentes?',
                        text: 'Se evaluará cada variable: con subvariables → tipo 0; sin subvariables → tipo 1. También se ajustarán notas asociadas.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Sí, corregir',
                        cancelButtonText: 'Cancelar'
                    }).then(function (result) {
                        if (!result.isConfirmed) {
                            return;
                        }
                        axios.post(formulaBaseUrl + '/' + self.curso.curso_programado_id + '/corregir')
                            .then(function (response) {
                                if (response.data.curso) {
                                    self.curso = response.data.curso;
                                    if (!self.curso.variables) {
                                        self.curso.variables = [];
                                    }
                                    self.curso.variables.forEach(function (variable) {
                                        if (!variable.detalles) {
                                            variable.detalles = [];
                                        }
                                        if (typeof variable.visible === 'undefined') {
                                            variable.visible = false;
                                        }
                                    });
                                }
                                self.notify('success', 'Corrección', response.data.message);
                                refreshTooltips();
                            })
                            .catch(function (error) {
                                var message = (error.response && error.response.data && error.response.data.message)
                                    ? error.response.data.message
                                    : 'No se pudo corregir';
                                self.notify('error', 'Error', message);
                            });
                    });
                },
                saveCriterio: function (variable, tipo, padre) {
                    var self = this;
                    Swal.fire({
                        title: '¿Añadir este criterio?',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: 'Sí',
                        cancelButtonText: 'Cancelar'
                    }).then(function (result) {
                        if (!result.isConfirmed) {
                            self.notify('warning', 'No guardado', 'Cancelado');
                            return;
                        }
                        axios.post(formulaBaseUrl + '/' + self.curso.curso_programado_id + '/criterio', {
                            variable: variable,
                            tipo: tipo,
                            padre: padre
                        }).then(function (response) {
                            var idx = self.curso.variables.indexOf(variable);
                            if (idx !== -1) {
                                self.curso.variables.splice(idx, 1);
                            }
                            if (tipo == 1 && padre) {
                                self.curso.variables.forEach(function (parentVar) {
                                    if (parentVar.id == padre) {
                                        if (!parentVar.detalles) {
                                            parentVar.detalles = [];
                                        }
                                        parentVar.detalles.push(response.data.variable);
                                        if (response.data.padre) {
                                            parentVar.tipo = response.data.padre.tipo;
                                        } else {
                                            parentVar.tipo = 0;
                                        }
                                    }
                                });
                            } else {
                                if (!response.data.variable.detalles) {
                                    response.data.variable.detalles = [];
                                }
                                self.curso.variables.push(response.data.variable);
                            }
                            self.notify('success', 'Guardado', response.data.message);
                            refreshTooltips();
                        }).catch(function (error) {
                            var message = (error.response && error.response.data && error.response.data.message)
                                ? error.response.data.message
                                : 'No se pudo añadir';
                            self.notify('error', 'Error', message);
                        });
                    });
                }
            }
        }).mount('#app');
    </script>
@endsection
