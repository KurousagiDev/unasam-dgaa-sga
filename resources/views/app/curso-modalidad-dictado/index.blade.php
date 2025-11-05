@extends('layouts.nifty3.app')
@section('pagetitle', 'Gestión de Modalidad de Dictado de Cursos')

{{-- Titulo --}}
@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="#">Administración</a></li>
            <li class="breadcrumb-item active" aria-current="page">Modalidad de Dictado</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Gestión de Modalidad de Dictado de Cursos</h1>
    <p class="lead">
        Configure si los cursos se dictarán de manera mensual o semestral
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
                    <h5 class="card-title mb-4">Filtros de búsqueda</h5>

                    <div class="row g-3 mb-4">
                        <div class="col-12 col-md-4">
                            <label for="semestre" class="form-label">Semestre</label>
                            <select class="form-select" v-model="filtros.semestre" @change="limpiarDatos">
                                <option value="">Seleccionar semestre</option>
                                <option v-for="semestre in semestres" :key="semestre.Semestre" :value="semestre.Semestre">
                                    @{{ semestre.nombre || semestre.Semestre }}
                                </option>
                            </select>
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="escuela" class="form-label">Escuela</label>
                            <select class="form-select" v-model="filtros.escuela" @change="cargarCurriculas">
                                <option value="">Seleccionar escuela</option>
                                <option v-for="escuela in escuelas" :key="escuela.id" :value="escuela.id">
                                    @{{ escuela.nombre }}
                                </option>
                            </select>
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="curricula" class="form-label">Currícula</label>
                            <select class="form-select" v-model="filtros.curricula" @change="cargarCursos" :disabled="!filtros.escuela">
                                <option value="">Seleccionar currícula</option>
                                <option v-for="curricula in curriculas" :key="curricula.Curricula" :value="curricula.Curricula">
                                    @{{ curricula.Curricula }}
                                </option>
                            </select>
                        </div>
                    </div>

                    <div v-if="mensaje" :class="['alert', mensaje.tipo === 'success' ? 'alert-success' : 'alert-danger']" class="alert-dismissible fade show" role="alert">
                        @{{ mensaje.texto }}
                        <button type="button" class="btn-close" @click="mensaje = null"></button>
                    </div>

                    <div v-if="cargando" class="text-center py-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Cargando...</span>
                        </div>
                        <p class="mt-3 text-muted">Cargando cursos...</p>
                    </div>

                    <div v-else-if="cursos.length > 0" class="mt-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="card-title mb-0">Cursos disponibles</h5>
                            <div>
                                <span class="badge bg-primary me-2">Total: @{{ cursos.length }}</span>
                                <span class="badge bg-success me-2">Mensuales: @{{ cursosMensuales }}</span>
                                <span class="badge bg-info">Semestrales: @{{ cursosSemestrales }}</span>
                            </div>
                        </div>

                        <div class="alert alert-info">
                            <i class="pli-information"></i>
                            <strong>Instrucciones:</strong> 
                            Marque los cursos que se dictarán de manera mensual e indique el número de separaciones (1-4).
                            Los cursos no marcados se considerarán semestrales.
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover table-sm">
                                <thead class="table-light">
                                    <tr>
                                        <th>Curso</th>
                                        <th class="text-center" style="width: 80px;">Ciclo</th>
                                        <th class="text-center" style="width: 120px;">Modalidad</th>
                                        <th class="text-center" style="width: 150px;">Meses</th>
                                        <th class="text-center" style="width: 150px;">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(curso, index) in cursos" :key="curso.id">
                                        <td>
                                            <div>
                                                <span>@{{ curso.nombre }}</span> <br>
                                                <span class="fw-bold text-primary">@{{ curso.codigo }}</span>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-secondary">@{{ curso.ciclo || '-' }}</span>
                                        </td>
                                        <td class="text-center">
                                            <div class="form-check form-switch d-flex justify-content-center">
                                                <input 
                                                    class="form-check-input" 
                                                    type="checkbox" 
                                                    v-model="curso.es_mensual"
                                                    :id="'switch-' + curso.id"
                                                    :disabled="curso.guardando"
                                                    @change="cambiarModalidad(curso)">
                                                <label class="form-check-label ms-2" :for="'switch-' + curso.id">
                                                    <span v-if="curso.es_mensual" class="badge bg-success">Mensual</span>
                                                    <span v-else class="badge bg-info">Semestral</span>
                                                </label>
                                            </div>
                                        </td>
                                        <td>
                                            <input 
                                                type="number" 
                                                v-model.number="curso.separaciones" 
                                                class="form-control form-control-sm text-center" 
                                                min="1" 
                                                max="4"
                                                :disabled="!curso.es_mensual || curso.guardando"
                                                @change="validarSeparaciones(curso)">
                                        </td>
                                        <td class="text-center">
                                            <button 
                                                @click="guardarCurso(curso)" 
                                                class="btn btn-sm btn-outline-success" 
                                                :disabled="curso.guardando || !esValido(curso)">
                                                <i class="pli-save fs-5 me-2" v-if="!curso.guardando"></i>
                                                <span class="spinner-border spinner-border-sm fs-5 me-2" v-else></span>
                                                Guardar
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-3">
                            <button @click="guardarTodos" class="btn btn-primary" :disabled="guardandoTodos || !hayPendientes">
                                <i class="pli-save" v-if="!guardandoTodos"></i>
                                <span class="spinner-border spinner-border-sm" v-else></span>
                                Guardar Todos los Cambios
                            </button>
                        </div>
                    </div>

                    <div v-else-if="filtros.semestre && filtros.escuela && filtros.curricula && !cargando" class="text-center text-muted py-5">
                        <i class="pli-information fs-1"></i>
                        <p class="mt-3">No se encontraron cursos para esta combinación</p>
                    </div>

                    <div v-else class="text-center text-muted py-5">
                        <i class="pli-information fs-1"></i>
                        <p class="mt-3">Seleccione semestre, escuela y currícula para ver los cursos</p>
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
            semestres: {!! json_encode($semestres) !!},
            escuelas: {!! json_encode($escuelas) !!},
            curriculas: [],
            cursos: [],
            filtros: {
                semestre: '{{ $semestre }}',
                escuela: '',
                curricula: ''
            },
            mensaje: null,
            cargando: false,
            guardandoTodos: false,
            cursosOriginales: []
        }
    },
    computed: {
        cursosMensuales() {
            return this.cursos.filter(c => c.es_mensual).length;
        },
        cursosSemestrales() {
            return this.cursos.filter(c => !c.es_mensual).length;
        },
        hayPendientes() {
            return this.cursos.some((curso, index) => {
                const original = this.cursosOriginales[index];
                return !original || 
                       curso.es_mensual !== original.es_mensual || 
                       curso.separaciones !== original.separaciones;
            });
        }
    },
    methods: {
        limpiarDatos() {
            this.curriculas = [];
            this.cursos = [];
            this.filtros.escuela = '';
            this.filtros.curricula = '';
        },

        cargarCurriculas() {
            if (!this.filtros.escuela) {
                this.curriculas = [];
                this.cursos = [];
                this.filtros.curricula = '';
                return;
            }

            axios.get('/curso-modalidad-dictado/curriculas', {
                params: { escuela: this.filtros.escuela }
            })
            .then(response => {
                if (response.data.success) {
                    this.curriculas = response.data.data;
                    this.filtros.curricula = '';
                    this.cursos = [];
                } else {
                    this.mostrarMensaje(response.data.message, 'danger');
                }
            })
            .catch(error => {
                this.mostrarMensaje('Error al cargar currículas', 'danger');
            });
        },

        cargarCursos() {
            if (!this.filtros.semestre || !this.filtros.escuela || !this.filtros.curricula) {
                this.cursos = [];
                return;
            }

            this.cargando = true;

            axios.get('/curso-modalidad-dictado/cursos', {
                params: {
                    semestre: this.filtros.semestre,
                    escuela: this.filtros.escuela,
                    curricula: this.filtros.curricula
                }
            })
            .then(response => {
                if (response.data.success) {
                    this.cursos = response.data.data.map(curso => ({
                        ...curso,
                        guardando: false
                    }));
                    // Guardar copia de los datos originales
                    this.cursosOriginales = JSON.parse(JSON.stringify(this.cursos));
                } else {
                    this.mostrarMensaje(response.data.message, 'danger');
                }
            })
            .catch(error => {
                this.mostrarMensaje('Error al cargar cursos', 'danger');
            })
            .finally(() => {
                this.cargando = false;
            });
        },

        cambiarModalidad(curso) {
            if (curso.es_mensual && !curso.separaciones) {
                curso.separaciones = 4; // Valor por defecto
            }
        },

        validarSeparaciones(curso) {
            if (curso.separaciones < 1) {
                curso.separaciones = 1;
            } else if (curso.separaciones > 4) {
                curso.separaciones = 4;
            }
        },

        esValido(curso) {
            if (curso.es_mensual) {
                return curso.separaciones >= 1 && curso.separaciones <= 4;
            }
            return true;
        },

        guardarCurso(curso) {
            if (!this.esValido(curso)) {
                this.mostrarMensaje('Datos inválidos. Verifique el número de separaciones.', 'danger');
                return;
            }

            curso.guardando = true;

            const data = {
                curso_id: curso.id,
                semestre: this.filtros.semestre,
                es_mensual: curso.es_mensual,
                separaciones: curso.es_mensual ? curso.separaciones : null
            };

            axios.post('/curso-modalidad-dictado/guardar', data)
            .then(response => {
                if (response.data.success) {
                    this.mostrarMensaje(response.data.message, 'success');
                    // Actualizar el original
                    const index = this.cursos.findIndex(c => c.id === curso.id);
                    if (index !== -1) {
                        this.cursosOriginales[index] = JSON.parse(JSON.stringify(curso));
                    }
                } else {
                    this.mostrarMensaje(response.data.message, 'danger');
                }
            })
            .catch(error => {
                this.mostrarMensaje('Error al guardar: ' + (error.response?.data?.message || error.message), 'danger');
            })
            .finally(() => {
                curso.guardando = false;
            });
        },

        async guardarTodos() {
            if (!this.hayPendientes) {
                this.mostrarMensaje('No hay cambios pendientes', 'info');
                return;
            }

            this.guardandoTodos = true;
            let exitosos = 0;
            let errores = 0;

            for (const curso of this.cursos) {
                if (!this.esValido(curso)) {
                    errores++;
                    continue;
                }

                const data = {
                    curso_id: curso.id,
                    semestre: this.filtros.semestre,
                    es_mensual: curso.es_mensual,
                    separaciones: curso.es_mensual ? curso.separaciones : null
                };

                try {
                    const response = await axios.post('/curso-modalidad-dictado/guardar', data);
                    if (response.data.success) {
                        exitosos++;
                    } else {
                        errores++;
                    }
                } catch (error) {
                    errores++;
                }
            }

            this.guardandoTodos = false;

            if (errores === 0) {
                this.mostrarMensaje(`Se guardaron ${exitosos} curso(s) exitosamente`, 'success');
                this.cargarCursos(); // Recargar para actualizar los originales
            } else {
                this.mostrarMensaje(`Se guardaron ${exitosos} curso(s). ${errores} con errores.`, 'danger');
            }
        },

        mostrarMensaje(texto, tipo) {
            this.mensaje = { texto, tipo };
            setTimeout(() => {
                this.mensaje = null;
            }, 5000);
        }
    },
    mounted() {
        // Si hay semestre seleccionado, no hacer nada más hasta que se seleccione escuela
    }
}).mount('#app');
</script>
@endsection

