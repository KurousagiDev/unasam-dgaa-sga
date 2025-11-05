@extends('layouts.nifty3.app')
@section('pagetitle', 'Gestión de Créditos por Escuela-Ciclo')
{{-- Titulo --}}
@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="#">Administración</a></li>
            <li class="breadcrumb-item active" aria-current="page">Créditos por Escuela-Ciclo</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Gestión de Créditos por Escuela-Ciclo</h1>
    <p class="lead">
        Administre los créditos obligatorios y electivos por escuela, ciclo y curricula
    </p>
@endsection

{{-- Contenido --}}
@section('content')
    <div id="app" class="row g-3">
        <div class="col-12 col-lg-1">
            
        </div>
        <div class="col-12 col-lg-10">
            <div class="card">
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-12">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="card-title mb-0">Filtros de búsqueda</h5>
                                <button @click="agregarFila" class="btn btn-primary" :disabled="!filtros.escuela_id || !filtros.curricula">
                                    <i class="pli-add"></i> Agregar Crédito
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-12 col-md-4">
                            <label for="escuela_id" class="form-label">Escuela</label>
                            <select class="form-select" v-model="filtros.escuela_id" @change="cargarCurriculas">
                                <option value="">Seleccionar escuela</option>
                                <option v-for="escuela in escuelas" :key="escuela.id" :value="escuela.id">
                                    @{{ escuela.nombre }}
                                </option>
                            </select>
                        </div>
                        <div class="col-12 col-md-4">
                            <label for="curricula" class="form-label">Currícula</label>
                            <select class="form-select" v-model="filtros.curricula" @change="cargarDatos">
                                <option value="">Seleccionar currícula</option>
                                <option v-for="curricula in curriculas" :key="curricula.Curricula" :value="curricula.Curricula">
                                    @{{ curricula.Curricula }}
                                </option>
                            </select>
                        </div>
                        <div class="col-12 col-md-4">
                            <label for="ciclo_id" class="form-label">Ciclo (Filtro opcional)</label>
                            <select class="form-select" v-model="filtros.ciclo_id" @change="cargarDatos">
                                <option value="">Todos los ciclos</option>
                                <option v-for="ciclo in ciclos" :key="ciclo.id" :value="ciclo.id">
                                    @{{ ciclo.Ciclo }}
                                </option>
                            </select>
                        </div>
                    </div>

                    <div v-if="mensaje" :class="['alert', mensaje.tipo === 'success' ? 'alert-success' : 'alert-danger']" class="alert-dismissible fade show" role="alert">
                        @{{ mensaje.texto }}
                        <button type="button" class="btn-close" @click="mensaje = null"></button>
                    </div>

                    <div v-if="creditos.length > 0" class="table-responsive">
                        <table class="table table-bordered table-hover table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>Ciclo</th>
                                    <th class="text-center">Obligatorios</th>
                                    <th class="text-center">Electivos</th>
                                    <th class="text-center">Desde</th>
                                    <th class="text-center">Hasta</th>
                                    <th class="text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(credito, index) in creditos" :key="credito.id || index">
                                    <td>
                                        <select v-model="credito.ciclo_id" class="form-select form-select-sm" :disabled="credito.guardando">
                                            <option value="">Seleccionar ciclo</option>
                                            <option v-for="ciclo in ciclos" :key="ciclo.id" :value="ciclo.id">
                                                @{{ ciclo.Ciclo }}
                                            </option>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="number" v-model="credito.obligatorios" class="form-control form-control-sm" min="0" :disabled="credito.guardando">
                                    </td>
                                    <td>
                                        <input type="number" v-model="credito.electivos" class="form-control form-control-sm" min="0" :disabled="credito.guardando">
                                    </td>
                                    <td>
                                        <input type="number" v-model="credito.desde" class="form-control form-control-sm" min="0" :disabled="credito.guardando">
                                    </td>
                                    <td>
                                        <input type="number" v-model="credito.hasta" class="form-control form-control-sm" min="0" :disabled="credito.guardando">
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <button @click="guardarCredito(credito, index)" 
                                                    class="btn btn-sm btn-outline-success" 
                                                    :disabled="credito.guardando || !esValido(credito)"
                                                    v-if="!credito.id">
                                                <i class="pli-save" v-if="!credito.guardando"></i>
                                                <i class="pli-reload" v-else></i>
                                            </button>
                                            <button @click="actualizarCredito(credito, index)" 
                                                    class="btn btn-sm btn-outline-info" 
                                                    :disabled="credito.guardando || !esValido(credito)"
                                                    v-if="credito.id">
                                                <i class="pli-save" v-if="!credito.guardando"></i>
                                                <i class="pli-reload" v-else></i>
                                            </button>
                                            <button @click="eliminarCredito(credito, index)" 
                                                    class="btn btn-sm btn-outline-danger" 
                                                    :disabled="credito.guardando">
                                                <i class="pli-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div v-else-if="filtros.escuela_id && filtros.curricula" class="text-center text-muted py-4">
                        <i class="pli-information"></i> No se encontraron registros para esta combinación
                    </div>

                    <div v-else class="text-center text-muted py-4">
                        <i class="pli-information"></i> Seleccione una escuela y currícula para ver los datos
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
<script>
const { createApp } = Vue;

createApp({
    data() {
        return {
            escuelas: {!! json_encode($escuelas) !!},
            curriculas: [],
            ciclos: {!! json_encode($ciclos) !!},
            creditos: {!! json_encode($creditos) !!},
            filtros: {
                escuela_id: '',
                curricula: '',
                ciclo_id: ''
            },
            mensaje: null
        }
    },
    methods: {
        cargarCurriculas() {
            if (!this.filtros.escuela_id) {
                this.curriculas = [];
                this.filtros.curricula = '';
                this.creditos = [];
                return;
            }

            axios.get('/escuela-ciclo-creditos/curriculas', {
                params: { escuela_id: this.filtros.escuela_id }
            })
            .then(response => {
                this.curriculas = response.data;
                this.filtros.curricula = '';
                this.creditos = [];
            })
            .catch(error => {
                this.mostrarMensaje('Error al cargar currículas', 'danger');
            });
        },

        cargarDatos() {
            if (!this.filtros.escuela_id || !this.filtros.curricula) {
                this.creditos = [];
                return;
            }

            const params = {
                escuela_id: this.filtros.escuela_id,
                curricula: this.filtros.curricula
            };

            if (this.filtros.ciclo_id) {
                params.ciclo_id = this.filtros.ciclo_id;
            }

            axios.get('/escuela-ciclo-creditos/data', { params })
            .then(response => {
                this.creditos = response.data;
            })
            .catch(error => {
                this.mostrarMensaje('Error al cargar datos', 'danger');
            });
        },

        agregarFila() {
            this.creditos.push({
                id: null,
                escuela_id: this.filtros.escuela_id,
                ciclo_id: '',
                obligatorios: 0,
                electivos: 0,
                desde: 0,
                hasta: 0,
                curricula: this.filtros.curricula,
                guardando: false
            });
        },

        esValido(credito) {
            return credito.ciclo_id && 
                   credito.obligatorios >= 0 && 
                   credito.electivos >= 0 && 
                   credito.desde >= 0 && 
                   credito.hasta >= credito.desde;
        },

        guardarCredito(credito, index) {
            if (!this.esValido(credito)) {
                this.mostrarMensaje('Por favor complete todos los campos correctamente', 'danger');
                return;
            }

            credito.guardando = true;
            
            axios.post('/escuela-ciclo-creditos/save', credito)
            .then(response => {
                if (response.data.success) {
                    this.creditos[index] = response.data.data;
                    this.mostrarMensaje(response.data.message, 'success');
                } else {
                    this.mostrarMensaje(response.data.message, 'danger');
                }
            })
            .catch(error => {
                this.mostrarMensaje('Error al guardar el crédito', 'danger');
            })
            .finally(() => {
                credito.guardando = false;
            });
        },

        actualizarCredito(credito, index) {
            if (!this.esValido(credito)) {
                this.mostrarMensaje('Por favor complete todos los campos correctamente', 'danger');
                return;
            }

            credito.guardando = true;
            
            axios.post('/escuela-ciclo-creditos/save', credito)
            .then(response => {
                if (response.data.success) {
                    this.creditos[index] = response.data.data;
                    this.mostrarMensaje(response.data.message, 'success');
                } else {
                    this.mostrarMensaje(response.data.message, 'danger');
                }
            })
            .catch(error => {
                this.mostrarMensaje('Error al actualizar el crédito', 'danger');
            })
            .finally(() => {
                credito.guardando = false;
            });
        },

        eliminarCredito(credito, index) {
            if (!confirm('¿Está seguro de eliminar este registro?')) {
                return;
            }

            if (!credito.id) {
                this.creditos.splice(index, 1);
                return;
            }

            credito.guardando = true;
            
            axios.delete('/escuela-ciclo-creditos/delete', { data: { id: credito.id } })
            .then(response => {
                if (response.data.success) {
                    this.creditos.splice(index, 1);
                    this.mostrarMensaje(response.data.message, 'success');
                } else {
                    this.mostrarMensaje(response.data.message, 'danger');
                }
            })
            .catch(error => {
                this.mostrarMensaje('Error al eliminar el crédito', 'danger');
            })
            .finally(() => {
                credito.guardando = false;
            });
        },

        mostrarMensaje(texto, tipo) {
            this.mensaje = { texto, tipo };
            setTimeout(() => {
                this.mensaje = null;
            }, 5000);
        }
    },
    mounted() {
        // Cargar datos iniciales si hay filtros aplicados
        if (this.filtros.escuela_id) {
            this.cargarCurriculas();
        }
    }
}).mount('#app');
</script>
@endsection
