@extends('layouts.nifty3.app')
@section('pagetitle', 'Ingreso de notas')

@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Inicio</a></li>
            <li class="breadcrumb-item">
                <a href="{{ route('trabajador.show', $trabajador) }}">{{ encode($trabajador->NombreCompleto) }}</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('trabajador.nota.index', $trabajador) }}">Notas</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">
                {{ encode(isset($curso->nombre_curso) ? $curso->nombre_curso : ($curso->datoscurso ? $curso->datoscurso->Nombre : 'Editar')) }}
                @if(!empty($curso->seccion))
                    — Sec. {{ $curso->seccion }}
                @endif
            </li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Ingreso de notas</h1>
    <p class="lead mb-0">
        {{ isset($curso->nombre_escuela) ? $curso->nombre_escuela : '' }}
    </p>
@endsection

@section('content')
    <div class="row g-3" id="app">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    @if(user()->administrador())
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input" type="checkbox" id="modificableAdmin" v-model="modificable_admin">
                                <label class="form-check-label" for="modificableAdmin">Todo modificable</label>
                            </div>
                            <a href="{{ route('trabajador.nota.diagnostico', [$trabajador, $curso->CursoProgramado]) }}"
                               class="btn btn-sm btn-outline-secondary">
                                <i class="pli-information"></i>
                                Diagnóstico de modificables
                            </a>
                        </div>
                    @endif
                    <form action="{{ route('trabajador.nota.update', [$trabajador, $curso->CursoProgramado]) }}"
                          method="POST"
                          id="form_notas"
                          @submit.prevent="saveNotas">
                        {{ method_field('PUT') }}
                        <input type="hidden" id="variables" value="{{ $variables }}">
                        <input type="hidden" id="notas" value="{{ $notas }}">

                        <div class="table-responsive">
                            <table class="table table-bordered table-sm align-middle mb-3" id="table_notas_edit">
                                <thead class="table-light">
                                <tr>
                                    <th rowspan="2" class="text-center col-nro">N°</th>
                                    <th rowspan="2">Código</th>
                                    <th rowspan="2">Alumno</th>
                                    <template v-for="(variable, vIdx) in variables" :key="'vh-' + vIdx">
                                        <th v-if="variable.detalles && variable.detalles.length > 0"
                                            :colspan="variable.detalles.length"
                                            class="text-center small"
                                            v-text="variable.descripcion"></th>
                                        <th rowspan="2" class="text-center">
                                            <span v-text="variable.variable"></span>
                                            <i v-if="variable.tipo == 1"
                                               class="pli-information ms-1"
                                               data-bs-toggle="tooltip"
                                               data-bs-html="true"
                                               :title="tooltipModificable(variable)"></i>
                                        </th>
                                    </template>
                                    <th rowspan="2" class="text-center">P.Final</th>
                                </tr>
                                <tr>
                                    <template v-for="(variable, vIdx) in variables" :key="'vd-' + vIdx">
                                        <th v-for="(detalle, dIdx) in variable.detalles"
                                            :key="'dd-' + vIdx + '-' + dIdx"
                                            class="text-center text-nowrap small">
                                            <span v-text="detalle.variable"></span>
                                            <i class="pli-information ms-1"
                                               data-bs-toggle="tooltip"
                                               data-bs-html="true"
                                               :title="tooltipModificable(detalle)"></i>
                                        </th>
                                    </template>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="(nota, nIdx) in notas"
                                    :key="'n-' + nota.alumno"
                                    :class="{ 'table-success': getPromedioFinal(nota) >= 10.5 }">
                                    <td class="small text-center col-nro" v-text="nIdx + 1"></td>
                                    <td class="small" v-text="nota.alumno"></td>
                                    <td class="small text-nowrap" v-text="nota.nombre_alumno"></td>
                                    <template v-for="(variable, vIdx) in nota.variables" :key="'nv-' + nIdx + '-' + vIdx">
                                        <td v-for="(detalle, dIdx) in variable.detalles"
                                            :key="'nd-' + nIdx + '-' + vIdx + '-' + dIdx"
                                            class="p-1">
                                            <input v-if="detalle.tipo == 1"
                                                   type="number"
                                                   class="form-control form-control-sm text-center"
                                                   v-model="detalle.valor"
                                                   :disabled="celdaBloqueada(nota, detalle)"
                                                   min="0" step="0.01" max="20">
                                        </td>
                                        <td class="p-1 bg-light">
                                            <input v-if="variable.tipo == 1"
                                                   type="number"
                                                   class="form-control form-control-sm text-center"
                                                   v-model="variable.valor"
                                                   :disabled="celdaBloqueada(nota, variable)"
                                                   min="0" step="0.01" max="20">
                                            <p v-else class="text-end fw-semibold mb-0 small px-1">
                                                @{{ promedioVariable(variable.detalles).toFixed(2) }}
                                            </p>
                                        </td>
                                    </template>
                                    <td class="text-end fw-semibold small text-nowrap bg-secondary-subtle">
                                        @{{ getPromedioFinal(nota).toFixed(2) }}
                                        | @{{ Math.round(getPromedioFinal(nota)) }}
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>

                        <button type="submit" class="btn btn-primary" :disabled="saving">
                            <i class="pli-disk me-1"></i>
                            Guardar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('css')
    <style>
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        #table_notas_edit th {
            vertical-align: middle;
            text-align: center;
        }
        #table_notas_edit .col-nro {
            width: 2.5rem;
            white-space: nowrap;
        }

        input[type="number"] {
            padding: 2px;
            min-width: 32px;
        }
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
                    variables: [],
                    notas: [],
                    modificable_admin: false,
                    saving: false,
                    updateUrl: '{{ route('trabajador.nota.update', [$trabajador, $curso->CursoProgramado]) }}'
                };
            },
            mounted: function () {
                var variablesEl = document.getElementById('variables');
                var notasEl = document.getElementById('notas');
                this.variables = JSON.parse(variablesEl.value);
                this.notas = JSON.parse(notasEl.value);
                this.notas.forEach(function (nota) {
                    (nota.variables || []).forEach(function (variable) {
                        if (variable.tipo == 1 && parseFloat(variable.valor) >= 21) {
                            variable.valor = '';
                        }
                        (variable.detalles || []).forEach(function (detalle) {
                            if (parseFloat(detalle.valor) >= 21) {
                                detalle.valor = '';
                            }
                        });
                    });
                });
                variablesEl.remove();
                notasEl.remove();
                this.$nextTick(function () {
                    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (el) {
                        var existing = bootstrap.Tooltip.getInstance(el);
                        if (existing) {
                            existing.dispose();
                        }
                        new bootstrap.Tooltip(el);
                    });
                });
            },
            methods: {
                /**
                 * Bloquea si modificable_hasta ya pasó y la nota no tiene excepción (modificable).
                 * Coincide con updateNotas en el backend.
                 */
                /**
                 * Parsea Y-m-d / d/m/Y / objeto Carbon como fecha LOCAL (evita Date.parse UTC).
                 */
                parseFechaLocal: function (valor) {
                    if (!valor) {
                        return null;
                    }
                    if (valor instanceof Date) {
                        return isNaN(valor.getTime()) ? null : valor;
                    }
                    if (typeof valor === 'object' && valor.date) {
                        valor = String(valor.date);
                    }
                    var s = String(valor);
                    var m = s.match(/^(\d{4})-(\d{2})-(\d{2})/);
                    if (m) {
                        return new Date(parseInt(m[1], 10), parseInt(m[2], 10) - 1, parseInt(m[3], 10));
                    }
                    m = s.match(/^(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})/);
                    if (m) {
                        return new Date(parseInt(m[3], 10), parseInt(m[2], 10) - 1, parseInt(m[1], 10));
                    }
                    return null;
                },
                /**
                 * Límite efectivo: si BD tiene 2100 (default), usa fecha_programada + 7 días.
                 */
                limiteModificable: function (item) {
                    if (!item) {
                        return null;
                    }
                    var hasta = item.modificable_hasta;
                    var esDefault = !hasta || String(hasta).indexOf('2100') === 0
                        || (typeof hasta === 'object' && hasta.date && String(hasta.date).indexOf('2100') === 0);
                    if (esDefault && item.fecha_programada) {
                        var d = this.parseFechaLocal(item.fecha_programada);
                        if (d) {
                            d.setDate(d.getDate() + 7);
                            return d;
                        }
                    }
                    return this.parseFechaLocal(hasta);
                },
                fechaPasada: function (item) {
                    var limite = this.limiteModificable(item);
                    if (!limite) {
                        return false;
                    }
                    // Inclusivo: el día de modificable_hasta aún permite editar (cierra al día siguiente).
                    var diaLimite = new Date(limite.getFullYear(), limite.getMonth(), limite.getDate());
                    var hoy = new Date();
                    hoy = new Date(hoy.getFullYear(), hoy.getMonth(), hoy.getDate());
                    // == 0: incluye 0, '0', null/undefined (misma regla que el edit legacy)
                    return diaLimite < hoy && item.modificable == 0;
                },
                celdaBloqueada: function (nota, item) {
                    if (this.modificable_admin) {
                        return false;
                    }
                    if (nota && nota.inhabilitado) {
                        return true;
                    }
                    return this.fechaPasada(item);
                },
                tooltipModificable: function (item) {
                    if (!item) {
                        return '';
                    }
                    var limite = this.limiteModificable(item);
                    var limiteTxt = '—';
                    if (limite) {
                        var dd = ('0' + limite.getDate()).slice(-2);
                        var mm = ('0' + (limite.getMonth() + 1)).slice(-2);
                        limiteTxt = dd + '/' + mm + '/' + limite.getFullYear();
                    }
                    var html = '<strong>' + (item.descripcion || item.variable || '') + '</strong>'
                        + '<br>Modificable hasta:<br>' + limiteTxt;
                    if (this.fechaPasada(item)) {
                        html += '<br><br>Si desea modificar estas notas, solicite autorización de su director de escuela.';
                    }
                    return html;
                },
                notaVacia: function (valor) {
                    return valor === '' || valor === null || typeof valor === 'undefined'
                        || (isFinite(parseFloat(valor)) && parseFloat(valor) >= 21);
                },
                completarVaciosComoCero: function () {
                    var self = this;
                    var formulasConNota = {};
                    this.notas.forEach(function (nota) {
                        (nota.variables || []).forEach(function (variable) {
                            if (variable.tipo == 1 && !self.notaVacia(variable.valor)) {
                                formulasConNota[variable.id] = true;
                            }
                            (variable.detalles || []).forEach(function (detalle) {
                                if (!self.notaVacia(detalle.valor)) {
                                    formulasConNota[detalle.id] = true;
                                }
                            });
                        });
                    });
                    this.notas.forEach(function (nota) {
                        (nota.variables || []).forEach(function (variable) {
                            if (variable.tipo == 1
                                && formulasConNota[variable.id]
                                && self.notaVacia(variable.valor)
                                && !self.celdaBloqueada(nota, variable)
                            ) {
                                variable.valor = 0;
                            }
                            (variable.detalles || []).forEach(function (detalle) {
                                if (formulasConNota[detalle.id]
                                    && self.notaVacia(detalle.valor)
                                    && !self.celdaBloqueada(nota, detalle)
                                ) {
                                    detalle.valor = 0;
                                }
                            });
                        });
                    });
                },
                promedioVariable: function (variable) {
                    var peso = 0;
                    var valor = 0;
                    for (var i in variable) {
                        peso = parseFloat(variable[i].peso) + peso;
                        valor = valor + (variable[i].peso * (parseFloat(variable[i].valor) || 0));
                    }
                    if (!peso) {
                        return 0;
                    }
                    return valor / peso;
                },
                getPromedioFinal: function (nota) {
                    var variables = nota.variables;
                    for (var i in variables) {
                        if (variables[i].tipo != 1) {
                            variables[i].valor = this.promedioVariable(variables[i].detalles);
                        }
                    }
                    return this.promedioVariable(variables);
                },
                saveNotas: function () {
                    var self = this;
                    self.saving = true;
                    axios.put(self.updateUrl, { notas: self.notas })
                        .then(function (response) {
                            self.completarVaciosComoCero();
                            var message = (response.data && response.data.message) ? response.data.message : 'Notas guardadas';
                            Swal.fire({ icon: 'success', title: 'Correcto', text: message, timer: 2500, showConfirmButton: false });
                        })
                        .catch(function (error) {
                            var message = (error.response && error.response.data && (error.response.data.message || error.response.data[0]))
                                ? (error.response.data.message || error.response.data[0])
                                : 'No se pudo guardar';
                            Swal.fire({ icon: 'error', title: 'Error', text: message });
                        })
                        .finally(function () {
                            self.saving = false;
                        });
                }
            }
        }).mount('#app');
    </script>
@endsection
