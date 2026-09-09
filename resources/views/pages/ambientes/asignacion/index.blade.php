@extends('layouts.nifty3.app')
@section('pagetitle', 'Asignación de ambientes - ' . $semestre)

@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('ambientes.index') }}">Ambientes</a></li>
            <li class="breadcrumb-item active" aria-current="page">Asignación</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Asignación de ambientes</h1>
    <p class="lead">
        Asigne ambientes a escuelas por semestre y tipo de horario. Puede trabajar por ambiente o por escuela.
    </p>
@endsection

@section('content')
    <div class="row g-3" id="app">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="card-title mb-0">Asignación</h5>
                        <div>
                            <a href="{{ route('ambientes.reporte.index') }}" class="btn btn-outline-secondary btn-sm">Reporte PDF</a>
                            <a href="{{ route('ambientes.index') }}" class="btn btn-outline-secondary btn-sm">Catálogo</a>
                        </div>
                    </div>

                    <form class="row g-3 align-items-center mb-4" id="form_filtros" method="GET"
                          action="{{ route('ambientes.asignacion.index') }}">
                        <div class="col-12 col-sm-4 col-md-3">
                            <div class="form-floating">
                                <select class="form-select" id="semestres" name="semestre"
                                        onchange="document.getElementById('form_filtros').submit();">
                                    @foreach ($semestres as $s)
                                        <option value="{{ $s->Semestre }}"
                                            {{ $s->Semestre === $semestre ? 'selected' : '' }}>
                                            {{ $s->nombre_completo }}
                                        </option>
                                    @endforeach
                                </select>
                                <label for="semestres">Semestre</label>
                            </div>
                        </div>
                        <div class="col-12 col-sm-4 col-md-3">
                            <div class="form-floating">
                                <select class="form-select" id="tipo_horario" name="tipo_horario"
                                        onchange="document.getElementById('form_filtros').submit();">
                                    @foreach ($tiposHorario as $tipo)
                                        <option value="{{ trim($tipo->TipoHorario) }}"
                                            {{ trim($tipo->TipoHorario) === trim($tipoHorario) ? 'selected' : '' }}>
                                            {{ $tipo->Descripcion }}
                                        </option>
                                    @endforeach
                                </select>
                                <label for="tipo_horario">Tipo de horario</label>
                            </div>
                        </div>
                    </form>

                    <ul class="nav nav-tabs mb-3" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" :class="{ active: modo === 'ambiente' }" type="button"
                                    @click="cambiarModo('ambiente')">
                                Por ambiente
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" :class="{ active: modo === 'escuela' }" type="button"
                                    @click="cambiarModo('escuela')">
                                Por escuela
                            </button>
                        </li>
                    </ul>

                    <div v-if="modo === 'ambiente'">
                        <div class="row g-3 mb-3">
                            <div class="col-12 col-md-6 col-lg-4">
                                <label class="form-label">Ambiente</label>
                                <input type="search" class="form-control mb-2" v-model="filtroSelector"
                                       placeholder="Filtrar ambientes...">
                                <select class="form-select" v-model="ambienteSeleccionado" @change="cargarPorAmbiente">
                                    <option value="">Seleccione un ambiente</option>
                                    <option v-for="opt in ambientesOpciones" :key="opt.ambiente" :value="opt.ambiente"
                                            v-text="opt.etiqueta"></option>
                                </select>
                            </div>
                        </div>

                        <div class="table-responsive" v-if="ambienteSeleccionado">
                            <div class="mb-2">
                                <input type="search" class="form-control form-control-sm" v-model="filtro"
                                       placeholder="Filtrar escuelas...">
                            </div>
                            <table class="table table-bordered table-hover table-sm align-middle">
                                <thead>
                                    <tr>
                                        <th>Escuela</th>
                                        <th class="text-center" style="width: 140px">Asignado</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="item in itemsFiltrados" :key="'e-' + item.id">
                                        <td>
                                            <span class="fw-semibold" v-text="item.nombre"></span>
                                            <br>
                                            <small class="text-muted" v-text="item.abreviatura"></small>
                                        </td>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-sm w-100"
                                                    :class="item.asignado ? 'btn-success' : 'btn-light border'"
                                                    :disabled="guardando"
                                                    @click="toggle(item.id, ambienteSeleccionado, item.asignado)">
                                                <span v-if="item.asignado">Asignado</span>
                                                <span v-else>Sin asignar</span>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr v-if="items.length > 0 && itemsFiltrados.length === 0 && !cargando">
                                        <td colspan="2" class="text-center text-muted">No hay escuelas que coincidan con la búsqueda.</td>
                                    </tr>
                                    <tr v-if="items.length === 0 && !cargando">
                                        <td colspan="2" class="text-center text-muted">No hay escuelas disponibles.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <p v-else class="text-muted mb-0">Seleccione un ambiente para ver las escuelas.</p>
                    </div>

                    <div v-if="modo === 'escuela'">
                        <div class="row g-3 mb-3">
                            <div class="col-12 col-md-6 col-lg-4">
                                <label class="form-label">Escuela</label>
                                <input type="search" class="form-control mb-2" v-model="filtroSelector"
                                       placeholder="Filtrar escuelas...">
                                <select class="form-select" v-model="escuelaSeleccionada" @change="cargarPorEscuela">
                                    <option value="">Seleccione una escuela</option>
                                    <option v-for="opt in escuelasOpciones" :key="opt.id" :value="opt.id"
                                            v-text="opt.etiqueta"></option>
                                </select>
                            </div>
                        </div>

                        <div class="table-responsive" v-if="escuelaSeleccionada">
                            <div class="mb-2">
                                <input type="search" class="form-control form-control-sm" v-model="filtro"
                                       placeholder="Filtrar ambientes...">
                            </div>
                            <table class="table table-bordered table-hover table-sm align-middle">
                                <thead>
                                    <tr>
                                        <th>Código</th>
                                        <th>Descripción</th>
                                        <th class="text-center">Capacidad</th>
                                        <th class="text-center" style="width: 140px">Asignado</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="item in itemsFiltrados" :key="'a-' + item.ambiente">
                                        <td class="fw-semibold" v-text="item.ambiente"></td>
                                        <td v-text="item.descripcion"></td>
                                        <td class="text-center" v-text="item.capacidad"></td>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-sm w-100"
                                                    :class="item.asignado ? 'btn-success' : 'btn-light border'"
                                                    :disabled="guardando"
                                                    @click="toggle(escuelaSeleccionada, item.ambiente, item.asignado)">
                                                <span v-if="item.asignado">Asignado</span>
                                                <span v-else>Sin asignar</span>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr v-if="items.length > 0 && itemsFiltrados.length === 0 && !cargando">
                                        <td colspan="4" class="text-center text-muted">No hay ambientes que coincidan con la búsqueda.</td>
                                    </tr>
                                    <tr v-if="items.length === 0 && !cargando">
                                        <td colspan="4" class="text-center text-muted">No hay ambientes activos.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <p v-else class="text-muted mb-0">Seleccione una escuela para ver los ambientes.</p>
                    </div>

                    <div v-if="cargando" class="text-center text-muted py-3">
                        Cargando...
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        (function() {
            var token = document.head.querySelector('meta[name="token"]');
            if (token) {
                axios.defaults.headers.common['X-CSRF-TOKEN'] = token.getAttribute('value');
            }
            axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

            Vue.createApp({
                data: function() {
                    return {
                        modo: 'ambiente',
                        filtro: '',
                        filtroSelector: '',
                        semestre: {!! json_encode($semestre) !!},
                        tipoHorario: {!! json_encode(trim($tipoHorario)) !!},
                        ambienteSeleccionado: '',
                        escuelaSeleccionada: '',
                        ambientesCatalogo: {!! json_encode($ambientesCatalogo) !!},
                        escuelasCatalogo: {!! json_encode($escuelasCatalogo) !!},
                        items: [],
                        guardando: false,
                        cargando: false,
                        rutas: {
                            porAmbiente: {!! json_encode(route('api.ambientes.asignacion.por_ambiente')) !!},
                            porEscuela: {!! json_encode(route('api.ambientes.asignacion.por_escuela')) !!},
                            toggle: {!! json_encode(route('api.ambientes.asignacion.toggle')) !!}
                        }
                    };
                },
                computed: {
                    ambientesOpciones: function() {
                        return this.filtrarOpciones(this.ambientesCatalogo, 'etiqueta');
                    },
                    escuelasOpciones: function() {
                        return this.filtrarOpciones(this.escuelasCatalogo, 'etiqueta');
                    },
                    itemsFiltrados: function() {
                        var termino = this.filtro.trim().toLowerCase();
                        if (!termino) {
                            return this.items;
                        }
                        if (this.modo === 'ambiente') {
                            return this.items.filter(function(item) {
                                return (item.nombre + ' ' + item.abreviatura).toLowerCase().indexOf(termino) !== -1;
                            });
                        }
                        return this.items.filter(function(item) {
                            return (item.ambiente + ' ' + item.descripcion + ' ' + item.capacidad).toLowerCase().indexOf(termino) !== -1;
                        });
                    }
                },
                methods: {
                    filtrarOpciones: function(opciones, campo) {
                        var termino = this.filtroSelector.trim().toLowerCase();
                        if (!termino) {
                            return opciones;
                        }
                        return opciones.filter(function(opt) {
                            return String(opt[campo]).toLowerCase().indexOf(termino) !== -1;
                        });
                    },
                    cambiarModo: function(nuevoModo) {
                        this.modo = nuevoModo;
                        this.filtro = '';
                        this.filtroSelector = '';
                        this.items = [];
                        if (nuevoModo === 'ambiente' && this.ambienteSeleccionado) {
                            this.cargarPorAmbiente();
                        } else if (nuevoModo === 'escuela' && this.escuelaSeleccionada) {
                            this.cargarPorEscuela();
                        }
                    },
                    cargarPorAmbiente: function() {
                        var vm = this;
                        vm.filtro = '';
                        if (!vm.ambienteSeleccionado) {
                            vm.items = [];
                            return;
                        }
                        vm.cargando = true;
                        axios.get(vm.rutas.porAmbiente, {
                            params: {
                                semestre: vm.semestre,
                                tipo_horario: vm.tipoHorario,
                                ambiente: vm.ambienteSeleccionado
                            }
                        }).then(function(response) {
                            vm.items = response.data.items || [];
                            vm.cargando = false;
                        }).catch(function() {
                            vm.cargando = false;
                            if (typeof swal !== 'undefined') {
                                swal('Error', 'No se pudo cargar la asignación', 'error');
                            }
                        });
                    },
                    cargarPorEscuela: function() {
                        var vm = this;
                        vm.filtro = '';
                        if (!vm.escuelaSeleccionada) {
                            vm.items = [];
                            return;
                        }
                        vm.cargando = true;
                        axios.get(vm.rutas.porEscuela, {
                            params: {
                                semestre: vm.semestre,
                                tipo_horario: vm.tipoHorario,
                                escuela_id: vm.escuelaSeleccionada
                            }
                        }).then(function(response) {
                            vm.items = response.data.items || [];
                            vm.cargando = false;
                        }).catch(function() {
                            vm.cargando = false;
                            if (typeof swal !== 'undefined') {
                                swal('Error', 'No se pudo cargar la asignación', 'error');
                            }
                        });
                    },
                    toggle: function(escuelaId, ambiente, asignadoActual) {
                        var vm = this;
                        var nuevoValor = !asignadoActual;
                        vm.guardando = true;

                        axios.patch(vm.rutas.toggle, {
                            semestre: vm.semestre,
                            tipo_horario: vm.tipoHorario,
                            escuela_id: escuelaId,
                            ambiente: ambiente,
                            asignado: nuevoValor ? 1 : 0
                        }).then(function() {
                            for (var i = 0; i < vm.items.length; i++) {
                                if (vm.modo === 'ambiente' && vm.items[i].id == escuelaId) {
                                    vm.items[i].asignado = nuevoValor;
                                } else if (vm.modo === 'escuela' && vm.items[i].ambiente === ambiente) {
                                    vm.items[i].asignado = nuevoValor;
                                }
                            }
                            vm.guardando = false;
                        }).catch(function() {
                            vm.guardando = false;
                            if (typeof swal !== 'undefined') {
                                swal('Error', 'No se pudo actualizar la asignación', 'error');
                            }
                        });
                    }
                }
            }).mount('#app');
        })();
    </script>
@endsection
