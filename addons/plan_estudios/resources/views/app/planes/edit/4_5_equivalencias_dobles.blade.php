@extends('plan_estudios::layouts.app')
@section('title')
    <div class="row">
        <div class="col-xs-10">
            <h1 class="page-header text-overflow">Plan de estudios</h1>
        </div>
        <div class="col-xs-2">
            <ui-button buttonType="a" style="width: 100%; height: 4rem; font-size: 1.2rem" size="small"
                       href="{{ route('plan_estudios.plan.edit', [$plan]) }}"
                       type="primary" color="default" raised>Atrás
            </ui-button>
        </div>
    </div>
    <div class="row mar-top">
        <div class="col-xs-12 text-end">
            <ui-button buttonType="a" href="{{ route('plan_estudios.plan.equivalencias', [$plan]) }}"
                       type="primary" color="primary" size="small" icon="edit" raised>
                Ir a equivalencias simples
            </ui-button>
        </div>
    </div>
@endsection
@section('breadcrumb')
    <li>
        <a href="{{ route('plan_estudios.plan.edit', ['plan' => $plan->id]) }}">{{ $plan->escuela->abreviatura }}</a>
    </li>
    <li class="active">Equivalencias dobles</li>
@endsection

@section('content')
    <div class="row" id="app">
        <div class="col-md-12">
            <div class="panel panel-bordered-default" id="panel" data-target="#panel">
                <div class="anchor" id="areas_desempenio"></div>
                <div class="panel-heading">
                    <h3 class="panel-title">Equivalencias dobles (un curso de esta currícula equivale a dos de la otra)</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="curricula" class="control-label">Currícula equivalente</label>
                                <select class="form-control" id="curricula" name="curricula"
                                        v-model="curricula_equivalente">
                                    @foreach ($curriculas as $curricula)
                                        <option value="{{ $curricula->Curricula }}">{{ $curricula->Curricula }}
                                            - {{ encode($curricula->Descripcion) }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="control-label">&nbsp;</label><br>
                                <button class="btn btn-info btn-labeled fa fa-plus" @click="obtenerDatos">Seleccionar
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="row" v-if="curso_seleccionado.id">
                        <div class="col-md-12">
                            <div class="alert alert-info" style="font-size: 12px;">
                                <p class="mb-1"><strong>Curso del plan seleccionado:</strong> @{{ curso_seleccionado.nombre }} (@{{ curso_seleccionado.codigo }})</p>
                                <p class="mb-1" v-if="slot1_id"><strong>Equivalente 1:</strong> @{{ nombreCursoEquivalente(slot1_id) }}</p>
                                <p class="mb-1" v-if="slot2_id"><strong>Equivalente 2:</strong> @{{ nombreCursoEquivalente(slot2_id) }}</p>
                                <button type="button" class="btn btn-success btn-sm mt-1"
                                        v-if="puedeRegistrar"
                                        :disabled="loading"
                                        @click="registrarEquivalenciaDoble">
                                    Registrar equivalencia doble
                                </button>
                                <button type="button" class="btn btn-danger btn-sm mt-1"
                                        v-if="tieneEquivalenciaRegistrada"
                                        :disabled="loading"
                                        @click="eliminarEquivalenciaDoble">
                                    Quitar equivalencia doble
                                </button>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Esta currícula</h5>
                        </div>
                        <div class="col-md-6">
                            <h5>Currícula equivalente — asigne dos cursos (botones 1 y 2)</h5>
                        </div>
                    </div>
                    <div class="row eq-equivalencias-tablas" @mouseleave="quitaEquivalenciasResaltadas">
                        <div class="col-md-6 table-responsive">
                            <table class="table table-bordered table-sm">
                                <thead>
                                    <tr>
                                        <th>Curso</th>
                                        <th class="text-center">Ciclo<br>Tipo</th>
                                        <th class="text-center">Créd.<br>(HT-HP) </th>
                                        <th class="text-center"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="c in cursos" @mouseenter="resaltaEquivalencias(c)"
                                        style="font-size: 11px;"
                                        :class="clasesFilaPlan(c)">
                                        <td style="max-width: 300px;" :title="c.nombre" data-bs-toggle="tooltip" data-bs-placement="top">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="text-truncate me-2">@{{ c.nombre }}</span>
                                                <span class="badge text-bg-secondary flex-shrink-0">@{{ c.codigo }}</span>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center align-items-center">
                                                <span class="badge text-bg-secondary flex-shrink-0">@{{ c.ciclo }}, @{{ c.tipo_curso }}</span>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge text-bg-dark flex-shrink-0">
                                                <span style="font-size: 10px;">@{{ c.numero_creditos }}</span> (@{{ c.horas_teoria }}-@{{ c.horas_practica }})
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <span v-if="cursoTieneEquivalenciaDoble(c)" class="badge bg-secondary me-1" title="Tiene equivalencia doble">2:1</span>
                                            <button class="btn btn-outline-info btn-xs"
                                                    @click="seleccionar(c)" v-if="!c.seleccionado">Editar
                                            </button>
                                            <button v-else class="btn btn-danger btn-xs" @click="deseleccionar(c)">Quitar selección</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="col-md-6 table-responsive">
                            <table class="table table-bordered table-sm">
                                <thead>
                                    <tr>
                                        <th class="text-center">1 / 2</th>
                                        <th>Curso</th>
                                        <th class="text-center">Ciclo<br>Tipo</th>
                                        <th class="text-center">Créd.<br>(HT-HP) </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="c2 in cursos_equivalentes"
                                        style="font-size: 11px;"
                                        :class="clasesFilaEquivalente(c2)">
                                        <td class="text-center">
                                            <div class="btn-group btn-group-xs eq-slot-btns" role="group">
                                                <button type="button" class="btn btn-xs eq-btn-slot"
                                                        :class="botonSlotClase(c2, 1)"
                                                        :disabled="!curso_seleccionado.id || tieneEquivalenciaRegistrada"
                                                        @click="asignarSlot(c2, 1)"
                                                        title="Asignar como primer equivalente">1</button>
                                                <button type="button" class="btn btn-xs eq-btn-slot"
                                                        :class="botonSlotClase(c2, 2)"
                                                        :disabled="!curso_seleccionado.id || tieneEquivalenciaRegistrada"
                                                        @click="asignarSlot(c2, 2)"
                                                        title="Asignar como segundo equivalente">2</button>
                                            </div>
                                        </td>
                                        <td style="max-width: 300px;" :title="c2.nombre" data-bs-toggle="tooltip" data-bs-placement="top">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="text-truncate me-2">@{{ c2.nombre }}</span>
                                                <span class="badge text-bg-secondary flex-shrink-0">@{{ c2.codigo }}</span>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center align-items-center">
                                                <span class="badge text-bg-secondary flex-shrink-0">@{{ c2.ciclo }}, @{{ c2.tipo_curso }}</span>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge text-bg-dark flex-shrink-0">
                                                <span style="font-size: 10px;">@{{ c2.numero_creditos }}</span> (@{{ c2.horas_teoria }}-@{{ c2.horas_practica }})
                                            </span>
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
        Vue.component('v-select', VueSelect.VueSelect);
        new Vue({
            el: "#main_app",
            data: {
                plan: {
                    cursos: []
                },
                curso_seleccionado: {
                    id: 0
                },
                curricula_equivalente: '{{ $curricula_equivalente }}',
                cursos: [],
                cursos_equivalentes: [],
                equivalencias: [],
                loading: false,
                filtro: '',
                slot1_id: null,
                slot2_id: null,
                _eqListoWatchCurricula: false,
            },
            computed: {
                tieneEquivalenciaRegistrada: function() {
                    if (!this.curso_seleccionado || !this.curso_seleccionado.id) {
                        return false;
                    }
                    var sid = this.normId(this.curso_seleccionado.id);
                    var self = this;
                    return this.equivalencias.some(function(e) {
                        return self.idEq(e.curso_id, sid);
                    });
                },
                puedeRegistrar: function() {
                    if (this.tieneEquivalenciaRegistrada) {
                        return false;
                    }
                    if (!this.slot1_id || !this.slot2_id) {
                        return false;
                    }
                    return !this.idEq(this.slot1_id, this.slot2_id);
                }
            },
            mounted: function() {
                var self = this;
                this.obtenerDatos();
                $("#main_app").removeClass("sb--pinned");
                this.$nextTick(function() {
                    self._eqListoWatchCurricula = true;
                    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
                    tooltipTriggerList.map(function(tooltipTriggerEl) {
                        return new bootstrap.Tooltip(tooltipTriggerEl);
                    });
                });
            },
            methods: {
                /** Evita fallos por string vs number en JSON / SQL (includes falla entre "12" y 12). */
                normId: function(id) {
                    if (id === null || id === undefined || id === '') {
                        return null;
                    }
                    var n = Number(id);
                    return isNaN(n) ? id : n;
                },
                idEq: function(a, b) {
                    if (a === null || a === undefined || b === null || b === undefined) {
                        return false;
                    }
                    return this.normId(a) === this.normId(b);
                },
                idsIncluye: function(arr, id) {
                    var nid = this.normId(id);
                    var self = this;
                    return arr.some(function(x) {
                        return self.idEq(x, nid);
                    });
                },
                normalizarEquivalenciasRespuesta: function(eq) {
                    if (!eq) {
                        return [];
                    }
                    var list = Array.isArray(eq) ? eq : [];
                    var self = this;
                    return list.map(function(e) {
                        return {
                            curso_id: self.normId(e.curso_id),
                            curso_equivalente_id_1: self.normId(e.curso_equivalente_id_1),
                            curso_equivalente_id_2: self.normId(e.curso_equivalente_id_2)
                        };
                    });
                },
                cursoTieneEquivalenciaDoble: function(c) {
                    var self = this;
                    return this.equivalencias.some(function(e) {
                        return self.idEq(e.curso_id, c.id);
                    });
                },
                clasesFilaPlan: function(c) {
                    return {
                        'eq-row-plan': true,
                        'eq-row-plan--selected': !!c.seleccionado,
                        'eq-row-plan--hover': !!c.equivalente,
                        'eq-row-plan--has-double': this.cursoTieneEquivalenciaDoble(c)
                    };
                },
                clasesFilaEquivalente: function(c2) {
                    return {
                        'eq-row-equiv': true,
                        'eq-row-equiv--selected': !!c2.seleccionado,
                        'eq-row-equiv--hover': !!c2.equivalente,
                        'eq-row-equiv--slot1': this.idEq(this.slot1_id, c2.id),
                        'eq-row-equiv--slot2': this.idEq(this.slot2_id, c2.id)
                    };
                },
                botonSlotClase: function(c2, slot) {
                    var active = slot === 1
                        ? this.idEq(this.slot1_id, c2.id)
                        : this.idEq(this.slot2_id, c2.id);
                    return {
                        'btn-primary': active,
                        'btn-outline-primary': !active,
                        'eq-btn-slot--active': active
                    };
                },
                nombreCursoEquivalente: function(id) {
                    var self = this;
                    var c = this.cursos_equivalentes.find(function(x) {
                        return self.idEq(x.id, id);
                    });
                    return c ? c.nombre + ' (' + c.codigo + ')' : '';
                },
                obtenerDatos: function() {
                    var self = this;
                    this.$http.get('/api/plan_estudios/plan/' + '{{ $plan->id }}' + '/equivalencias-dobles', {
                        params: {
                            curricula_equivalente: this.curricula_equivalente
                        }
                    }).then(function(response) {
                        var d = response.data || response.body || {};
                        self.plan = d.plan;
                        self.cursos = d.cursos || [];
                        self.cursos_equivalentes = d.cursos_equivalentes || [];
                        self.equivalencias = self.normalizarEquivalenciasRespuesta(d.equivalencias);
                        self.slot1_id = null;
                        self.slot2_id = null;
                        self.$nextTick(function() {
                            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
                            tooltipTriggerList.map(function(tooltipTriggerEl) {
                                return new bootstrap.Tooltip(tooltipTriggerEl);
                            });
                        });
                    });
                },
                asignarSlot: function(c2, slot) {
                    if (!this.normId(this.curso_seleccionado.id)) {
                        return;
                    }
                    var nid = this.normId(c2.id);
                    if (slot === 1) {
                        this.slot1_id = nid;
                    } else {
                        this.slot2_id = nid;
                    }
                },
                seleccionar: function(curso) {
                    var self = this;
                    this.curso_seleccionado = curso;
                    for (let i in this.cursos) {
                        this.cursos[i].seleccionado = false;
                    }
                    curso.seleccionado = true;

                    let equi = this.equivalencias.filter(function(e) {
                        return self.idEq(e.curso_id, curso.id);
                    });
                    this.slot1_id = null;
                    this.slot2_id = null;
                    if (equi.length) {
                        let e = equi[0];
                        this.slot1_id = this.normId(e.curso_equivalente_id_1);
                        this.slot2_id = this.normId(e.curso_equivalente_id_2);
                    }
                    let ids = [];
                    if (equi.length) {
                        ids = [this.normId(equi[0].curso_equivalente_id_1), this.normId(equi[0].curso_equivalente_id_2)];
                    }
                    for (let i in this.cursos_equivalentes) {
                        if (this.idsIncluye(ids, this.cursos_equivalentes[i].id)) {
                            this.cursos_equivalentes[i].seleccionado = true;
                        } else {
                            this.cursos_equivalentes[i].seleccionado = false;
                        }
                    }
                },
                deseleccionar: function(curso) {
                    this.curso_seleccionado = {
                        id: 0
                    };
                    for (let i in this.cursos) {
                        this.cursos[i].seleccionado = false;
                    }
                    this.slot1_id = null;
                    this.slot2_id = null;
                    this.quitaEquivalenciasResaltadas();
                },
                resaltaEquivalencias: function(curso) {
                    var i, ce, equi, e, id1, id2;
                    for (i = 0; i < this.cursos.length; i++) {
                        this.$set(this.cursos[i], 'equivalente', false);
                    }
                    this.$set(curso, 'equivalente', true);
                    equi = this.equivalencias.filter(function(e) {
                        return e.curso_id == curso.id;
                    });
                    if (equi.length) {
                        e = equi[0];
                        id1 = e.curso_equivalente_id_1;
                        id2 = e.curso_equivalente_id_2;
                        for (i = 0; i < this.cursos_equivalentes.length; i++) {
                            ce = this.cursos_equivalentes[i];
                            if (ce.id == id1 || ce.id == id2) {
                                this.$set(ce, 'equivalente', true);
                            } else {
                                this.$set(ce, 'equivalente', false);
                            }
                        }
                    } else {
                        for (i = 0; i < this.cursos_equivalentes.length; i++) {
                            this.$set(this.cursos_equivalentes[i], 'equivalente', false);
                        }
                    }
                },
                quitaEquivalenciasResaltadas: function() {
                    var i;
                    for (i = 0; i < this.cursos.length; i++) {
                        this.$set(this.cursos[i], 'equivalente', false);
                    }
                    for (i = 0; i < this.cursos_equivalentes.length; i++) {
                        this.$set(this.cursos_equivalentes[i], 'equivalente', false);
                    }
                },
                registrarEquivalenciaDoble: function() {
                    if (!this.puedeRegistrar) {
                        return;
                    }
                    this.loading = true;
                    var self = this;
                    this.$http.post('/api/plan_estudios/plan/' + '{{ $plan->id }}' + '/equivalencias-dobles', {
                        curso_id: this.curso_seleccionado.id,
                        curso_equivalente_id_1: this.slot1_id,
                        curso_equivalente_id_2: this.slot2_id,
                        curricula_equivalente: this.curricula_equivalente
                    }).then(function(response) {
                        self.loading = false;
                        var d = response.data || response.body || {};
                        self.equivalencias = self.normalizarEquivalenciasRespuesta(d.equivalencias);
                        var curso = self.cursos.find(function(c) {
                            return self.idEq(c.id, self.curso_seleccionado.id);
                        });
                        if (curso) {
                            self.seleccionar(curso);
                        }
                    }).catch(function() {
                        self.loading = false;
                    });
                },
                eliminarEquivalenciaDoble: function() {
                    var self = this;
                    let equi = this.equivalencias.filter(function(e) {
                        return self.idEq(e.curso_id, self.curso_seleccionado.id);
                    })[0];
                    if (!equi) {
                        return;
                    }
                    this.loading = true;
                    this.$http.delete('/api/plan_estudios/plan/' + '{{ $plan->id }}' + '/equivalencias-dobles', {
                        params: {
                            curso_id: this.curso_seleccionado.id,
                            curso_equivalente_id_1: equi.curso_equivalente_id_1,
                            curso_equivalente_id_2: equi.curso_equivalente_id_2,
                            curricula_equivalente: this.curricula_equivalente
                        }
                    }).then(function(response) {
                        self.loading = false;
                        var d = response.data || response.body || {};
                        self.equivalencias = self.normalizarEquivalenciasRespuesta(d.equivalencias);
                        self.slot1_id = null;
                        self.slot2_id = null;
                        for (let i in self.cursos_equivalentes) {
                            self.cursos_equivalentes[i].seleccionado = false;
                        }
                    }).catch(function() {
                        self.loading = false;
                    });
                }
            },
            watch: {
                curricula_equivalente: function() {
                    if (!this._eqListoWatchCurricula) {
                        return;
                    }
                    this.obtenerDatos();
                }
            }
        });
    </script>
@endsection
@section('css')
    <style>
        td,
        th,
        tr {
            vertical-align: middle !important;
        }

        .eq-row-plan--selected {
            outline: 3px solid #0d6efd;
            outline-offset: -2px;
            background-color: rgba(13, 110, 253, 0.12) !important;
            box-shadow: inset 0 0 0 1px rgba(13, 110, 253, 0.35);
        }

        .eq-row-plan--has-double:not(.eq-row-plan--selected) {
            background-color: rgba(25, 135, 84, 0.08) !important;
        }

        .eq-row-plan--hover {
            background-color: rgba(13, 202, 240, 0.12) !important;
        }

        .eq-row-equiv--selected {
            outline: 3px solid #198754;
            outline-offset: -2px;
            background-color: rgba(25, 135, 84, 0.14) !important;
        }

        .eq-row-equiv--hover {
            background-color: rgba(13, 202, 240, 0.12) !important;
        }

        .eq-row-equiv--slot1,
        .eq-row-equiv--slot2 {
            border-left: 4px solid #0d6efd;
        }

        .eq-row-equiv--slot2 {
            border-left-color: #6610f2;
        }

        .eq-btn-slot.eq-btn-slot--active,
        .eq-btn-slot.btn-primary {
            font-weight: 700;
            box-shadow: 0 0 0 2px rgba(255, 255, 255, 0.85) inset;
        }

        .eq-slot-btns .btn {
            min-width: 2rem;
        }
    </style>
@endsection
