@extends('layouts.nifty3.app')
@section('pagetitle', 'Gestión de Semestre 2025-2')
{{-- Titulo --}}
@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="#">Administración</a></li>
            <li class="breadcrumb-item"><a href="#">Pronabec</a></li>
            <li class="breadcrumb-item active" aria-current="page">Semestre 2025-2</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Gestión de Semestre 2025-2</h1>
    <p class="lead">
        Administre los registros de estudiantes del semestre 2025-2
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
                                <div class="d-flex gap-2">
                                    <a href="{{ route('pronabec.semestre20252.create') }}" class="btn btn-primary">
                                        <i class="pli-add"></i> Crear Nuevo Registro
                                    </a>
                                    <button @click="agregarFila" class="btn btn-outline-primary">
                                        <i class="pli-add"></i> Agregar Fila
                                    </button>
                                    <button @click="actualizarPronabecMasivo" class="btn btn-warning" :disabled="actualizandoPronabec">
                                        <i class="pli-reload" v-if="actualizandoPronabec"></i>
                                        <i class="pli-check" v-else></i>
                                        @{{ actualizandoPronabec ? 'Actualizando...' : 'Actualizar Pronabec Masivo' }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-12 col-md-3">
                            <label for="buscar" class="form-label">Búsqueda General</label>
                            <input type="text" class="form-control" v-model="filtros.buscar" placeholder="Código, DNI o Nombre">
                        </div>
                        <div class="col-12 col-md-3">
                            <label for="escuela" class="form-label">Escuela</label>
                            <select class="form-select" v-model="filtros.escuela">
                                <option value="">Todas las escuelas</option>
                                <option v-for="escuela in escuelas" :key="escuela" :value="escuela">
                                    @{{ escuela }}
                                </option>
                            </select>
                        </div>
                        <div class="col-12 col-md-3">
                            <label for="facultad" class="form-label">Facultad</label>
                            <select class="form-select" v-model="filtros.facultad">
                                <option value="">Todas las facultades</option>
                                <option v-for="facultad in facultades" :key="facultad" :value="facultad">
                                    @{{ facultad }}
                                </option>
                            </select>
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label">&nbsp;</label>
                            <div class="d-flex gap-2">
                                <button @click="cargarDatos" class="btn btn-outline-primary">
                                    <i class="pli-magnifier"></i> Buscar
                                </button>
                                <button @click="limpiarFiltros" class="btn btn-outline-secondary">
                                    <i class="pli-close"></i> Limpiar
                                </button>
                            </div>
                        </div>
                    </div>

                    <div v-if="mensaje" :class="['alert', mensaje.tipo === 'success' ? 'alert-success' : 'alert-danger']" class="alert-dismissible fade show" role="alert">
                        @{{ mensaje.texto }}
                        <button type="button" class="btn-close" @click="mensaje = null"></button>
                    </div>

                    <div v-if="!tieneFiltros()" class="alert alert-info">
                        <i class="pli-information"></i> Mostrando los primeros 15 registros. Use los filtros de búsqueda para encontrar registros específicos.
                    </div>

                    <div v-if="registros.length > 0" class="table-responsive">
                        <table class="table table-bordered table-hover table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>Institución</th>
                                    <th>Datos del Estudiante</th>
                                    <th>Puesto 2025-1</th>
                                    <th>Ciclo 2025-1</th>
                                    <th>Ponderado 2025-1</th>
                                    <th>Orden Mérito 2025-1</th>
                                    <th>Ciclo 2025-2</th>
                                    <th class="text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(registro, index) in registros" :key="registro.id || index">
                        
                        <td>
                            <div class="mb-1">
                                <span class="text-primary fw-semibold">@{{ registro.escuela }}</span>
                            </div>
                            <div>
                                <span class="text-secondary">@{{ registro.facultad }}</span>
                            </div>
                        </td>
                        <td>
                           <div>
                               <span class="fw-bold text-nowrap">@{{ registro.alumno }}</span>
                           </div>
                           <div class="mb-1">
                               <span class="text-muted small">@{{ registro.codigo }}</span>
                           </div>
                           <div class="mb-1">
                               <span class="text-muted small">@{{ registro.dni }}</span>
                           </div>
                       </td>
                                    <td>
                                        <input type="number" v-model="registro.puesto_20251" class="form-control form-control-sm" min="0" :disabled="registro.guardando">
                                    </td>
                                    <td>
                                        <select v-model="registro.ciclo_20251" class="form-control form-control-sm" :disabled="registro.guardando">
                                            <option value="">Seleccionar...</option>
                                            <option v-for="n in 14" :key="n" :value="n">@{{ n }}</option>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="number" v-model="registro.ponderado_20251" class="form-control form-control-sm" min="0" step="0.01" :disabled="registro.guardando">
                                    </td>
                                    <td>
                                        <select v-model="registro.orden_merito_20251" class="form-select form-select-sm" :disabled="registro.guardando">
                                            <option value="">Seleccionar...</option>
                                            <option value="Medio superior">Medio superior</option>
                                            <option value="Tercio superior">Tercio superior</option>
                                            <option value="Quinto superior">Quinto superior</option>
                                            <option value="Primer puesto">Primer puesto</option>
                                            <option value="Segundo puesto">Segundo puesto</option>
                                            <option value="Décimo superior">Décimo superior</option>
                                        </select>
                                    </td>
                                    <td>
                                        <select v-model="registro.ciclo_20252" class="form-control form-control-sm" :disabled="registro.guardando">
                                            <option value="">Seleccionar...</option>
                                            <option v-for="n in 14" :key="n" :value="n">@{{ n }}</option>
                                        </select>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <button @click="actualizarRegistro(registro, index)"
                                                    class="btn btn-sm btn-outline-info"
                                                    :disabled="registro.guardando || !esValido(registro)"
                                                    v-if="registro.id">
                                                <i class="pli-save" v-if="!registro.guardando"></i>
                                                <i class="pli-reload" v-else></i>
                                                Actualizar
                                            </button>
                                            <a :href="'/pronabec/semestre20252/' + registro.id + '/edit'"
                                               class="btn btn-sm btn-outline-primary"
                                               v-if="registro.id">
                                                <i class="pli-pencil"></i> Editar
                                            </a>
                                            <button @click="guardarRegistro(registro, index)"
                                                    class="btn btn-sm btn-outline-success"
                                                    :disabled="registro.guardando || !esValido(registro)"
                                                    v-if="!registro.id">
                                                <i class="pli-save" v-if="!registro.guardando"></i>
                                                <i class="pli-reload" v-else></i>
                                                Guardar
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div v-else class="text-center text-muted py-4">
                        <i class="pli-information"></i> No se encontraron registros
                    </div>

                    @if(is_object($registros) && method_exists($registros, 'hasPages') && $registros->hasPages())
                        <div class="d-flex justify-content-center">
                            {{ $registros->appends(request()->query())->links() }}
                        </div>
                    @elseif(!is_object($registros) || !method_exists($registros, 'hasPages'))
                        <div class="alert alert-info text-center">
                            <i class="pli-information"></i> Mostrando los primeros 15 registros. Use los filtros para buscar registros específicos.
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-1">
        </div>
    </div>
@endsection

@section('js')
<script>
const { createApp } = Vue;

createApp({
    data() {
        return {
            registros: {!! json_encode(is_object($registros) && method_exists($registros, 'items') ? $registros->items() : $registros) !!},
            escuelas: {!! json_encode($escuelas) !!},
            facultades: {!! json_encode($facultades) !!},
            filtros: {
                buscar: '',
                escuela: '',
                facultad: ''
            },
            mensaje: null,
            actualizandoPronabec: false
        }
    },
    methods: {
        cargarDatos() {
            const params = {};
            
            if (this.filtros.buscar) params.buscar = this.filtros.buscar;
            if (this.filtros.escuela) params.escuela = this.filtros.escuela;
            if (this.filtros.facultad) params.facultad = this.filtros.facultad;

            axios.get('/pronabec/semestre20252/data', { params })
            .then(response => {
                this.registros = response.data;
            })
            .catch(error => {
                this.mostrarMensaje('Error al cargar datos', 'danger');
            });
        },

        limpiarFiltros() {
            this.filtros = {
                buscar: '',
                escuela: '',
                facultad: ''
            };
            this.cargarDatos();
        },

        agregarFila() {
            this.registros.push({
                id: null,
                facultad: 'Nueva Facultad',
                escuela: 'Nueva Escuela',
                codigo: 'Nuevo Código',
                dni: 'Nuevo DNI',
                alumno: 'Nuevo Alumno',
                sede: 'Nueva Sede',
                duracion: 'Nueva Duración',
                duracion_semestres: 0,
                puesto_20251: null,
                ciclo_20251: '',
                ponderado_20251: null,
                orden_merito_20251: '',
                ciclo_20252: '',
                ponderado_20252: null,
                guardando: false
            });
        },

        esValido(registro) {
            // Solo validar campos editables
            return registro.puesto_20251 !== null && 
                   registro.ciclo_20251 !== '' && 
                   registro.ponderado_20251 !== null;
        },

        guardarRegistro(registro, index) {
            if (!this.esValido(registro)) {
                this.mostrarMensaje('Por favor complete todos los campos obligatorios', 'danger');
                return;
            }

            registro.guardando = true;
            
            axios.post('/pronabec/semestre20252/save', registro)
            .then(response => {
                if (response.data.success) {
                    this.registros[index] = response.data.data;
                    this.mostrarMensaje(response.data.message, 'success');
                } else {
                    this.mostrarMensaje(response.data.message, 'danger');
                }
            })
            .catch(error => {
                this.mostrarMensaje('Error al guardar el registro', 'danger');
            })
            .finally(() => {
                registro.guardando = false;
            });
        },

        actualizarRegistro(registro, index) {
            if (!this.esValido(registro)) {
                this.mostrarMensaje('Por favor complete todos los campos obligatorios', 'danger');
                return;
            }

            registro.guardando = true;
            
            axios.post('/pronabec/semestre20252/save', registro)
            .then(response => {
                if (response.data.success) {
                    this.registros[index] = response.data.data;
                    this.mostrarMensaje(response.data.message, 'success');
                } else {
                    this.mostrarMensaje(response.data.message, 'danger');
                }
            })
            .catch(error => {
                this.mostrarMensaje('Error al actualizar el registro', 'danger');
            })
            .finally(() => {
                registro.guardando = false;
            });
        },

        mostrarMensaje(texto, tipo) {
            this.mensaje = { texto, tipo };
            setTimeout(() => {
                this.mensaje = null;
            }, 5000);
        },

        tieneFiltros() {
            return this.filtros.buscar || this.filtros.escuela || this.filtros.facultad;
        },

        actualizarPronabecMasivo() {
            if (this.actualizandoPronabec) {
                return;
            }

            if (!confirm('¿Está seguro de que desea actualizar masivamente el campo pronabec en todos los alumnos? Esta acción actualizará todos los alumnos cuyo código esté en Semestre20252.')) {
                return;
            }

            this.actualizandoPronabec = true;

            axios.post('{{ route("pronabec.semestre20252.actualizar-pronabec-masivo") }}')
            .then(response => {
                this.mostrarMensaje('Actualización masiva completada exitosamente', 'success');
                // Recargar la página después de 2 segundos para mostrar el mensaje del servidor
                setTimeout(() => {
                    window.location.reload();
                }, 2000);
            })
            .catch(error => {
                let mensaje = 'Error al actualizar los registros';
                if (error.response && error.response.data && error.response.data.message) {
                    mensaje = error.response.data.message;
                }
                this.mostrarMensaje(mensaje, 'danger');
            })
            .finally(() => {
                this.actualizandoPronabec = false;
            });
        }
    },
    mounted() {
        // No cargar datos automáticamente, mantener los 15 registros iniciales
        // Los datos ya están cargados desde el servidor
    }
}).mount('#app');
</script>
@endsection
