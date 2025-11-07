@extends('layouts.nifty3.app')
@section('pagetitle', 'Registro de Carga Mensual')

{{-- Titulo --}}
@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="#">Administración</a></li>
            <li class="breadcrumb-item active" aria-current="page">Carga Mensual</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Registro de Carga Mensual</h1>
    <p class="lead">
        Registre la carga académica mensual por departamento
    </p>
@endsection

{{-- Contenido --}}
@section('content')
    <div id="app" class="row g-3">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-4">Filtros de selección</h5>
                    
                    <div class="row g-3 mb-4">
                        <div class="col-12 col-md-6">
                            <label for="semestre" class="form-label">Semestre</label>
                            <select class="form-select" v-model="filtros.semestre" @change="limpiarCursos">
                                <option value="">Seleccionar semestre</option>
                                <option v-for="semestre in semestres" :key="semestre.Semestre" :value="semestre.Semestre">
                                    @{{ semestre.nombre || semestre.Semestre }}
                                </option>
                            </select>
                        </div>
                        
                        <div class="col-12 col-md-6">
                            <label for="departamento" class="form-label">Departamento</label>
                            <select class="form-select" v-model="filtros.departamento_id" @change="cargarCursos">
                                <option value="">Seleccionar departamento</option>
                                <option v-for="departamento in departamentos" :key="departamento.id" :value="departamento.id">
                                    @{{ departamento.nombre }}
                                </option>
                            </select>
                        </div>
                    </div>

                    <div v-if="mensaje" :class="['alert', mensaje.tipo === 'success' ? 'alert-success' : 'alert-danger']" class="alert-dismissible fade show" role="alert">
                        @{{ mensaje.texto }}
                        <button type="button" class="btn-close" @click="mensaje = null"></button>
                    </div>

                    <div v-if="filtros.semestre && filtros.departamento_id && cursos.length > 0" class="mt-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="card-title mb-0">Cursos mensuales del departamento</h5>
                            <span class="badge bg-primary">@{{ cursos.length }} curso(s)</span>
                        </div>

                        <div class="alert alert-info">
                            <i class="pli-information"></i>
                            <strong>Nota:</strong> Solo se muestran los cursos configurados como mensuales para este departamento y semestre.
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover table-sm">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 50px;">#</th>
                                        <th>Curso</th>
                                        <th class="text-center" style="width: 120px;">Escuela</th>
                                        <th class="text-center" style="width: 80px;">Ciclo</th>
                                        <th class="text-center" style="width: 100px;">Tipo</th>
                                        <th class="text-center" style="width: 120px;">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="curso in cursos" :key="curso.curso?.id" :class="{'table-warning': curso.tiene_prioridad}">
                                        <td class="text-center">@{{ curso.n }}</td>
                                        <td>
                                            <div>
                                                <span>@{{ curso.curso?.nombre }}</span>
                                                <span class="fw-bold text-primary ms-2">@{{ curso.curso?.codigo }}</span>
                                            </div>
                                            <small class="text-muted">Currícula: @{{ curso.curso?.curricula }}</small>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-secondary" :title="curso.curso?.escuela?.nombre">
                                                @{{ curso.curso?.escuela?.abreviatura }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-info">@{{ curso.curso?.ciclo_romano || '-' }}</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge" :class="curso.curso?.tipo_curso === 'Obligatorio' ? 'bg-primary' : 'bg-warning'">
                                                @{{ curso.curso?.tipo_curso }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <a :href="generarUrlGestion(curso)" class="btn btn-sm btn-outline-primary">
                                                <i class="pli-calendar"></i> Gestionar
                                            </a>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div v-else-if="filtros.semestre && filtros.departamento_id && cursos.length === 0 && !cargando" class="text-center text-muted py-5">
                        <i class="pli-information fs-1"></i>
                        <p class="mt-3">No se encontraron cursos mensuales para este departamento y semestre</p>
                        <small class="text-muted">Configure primero los cursos como mensuales en el módulo de Modalidad de Dictado</small>
                    </div>

                    <div v-else-if="!filtros.semestre || !filtros.departamento_id" class="text-center text-muted py-5">
                        <i class="pli-information fs-1"></i>
                        <p class="mt-3">Seleccione un semestre y departamento para ver los cursos mensuales</p>
                    </div>

                    <div v-if="cargando" class="text-center py-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Cargando...</span>
                        </div>
                        <p class="mt-3 text-muted">Cargando cursos...</p>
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
            departamentos: {!! json_encode($departamentos) !!},
            semestres: {!! json_encode($semestres) !!},
            cursos: [],
            filtros: {
                semestre: '{{ $semestre }}',
                departamento_id: ''
            },
            mensaje: null,
            cargando: false
        }
    },
    methods: {
        limpiarCursos() {
            this.cursos = [];
            this.filtros.departamento_id = '';
        },

        cargarCursos() {
            if (!this.filtros.semestre || !this.filtros.departamento_id) {
                this.cursos = [];
                return;
            }

            this.cargando = true;
            
            axios.get('/departamento/cargas/mensual/cursos', {
                params: { 
                    semestre: this.filtros.semestre,
                    departamento_id: this.filtros.departamento_id
                }
            })
            .then(response => {
                if (response.data.success) {
                    this.cursos = response.data.data;
                    console.log(this.cursos);
                    if (this.cursos.length === 0) {
                        this.mostrarMensaje('No se encontraron cursos mensuales configurados', 'info');
                    }
                } else {
                    this.mostrarMensaje(response.data.message, 'danger');
                }
            })
            .catch(error => {
                this.mostrarMensaje('Error al cargar los cursos: ' + (error.response?.data?.message || error.message), 'danger');
            })
            .finally(() => {
                this.cargando = false;
            });
        },

        generarUrlGestion(curso) {
            // Generar la URL para gestionar la carga mensual del curso
            console.log(curso);
            const params = new URLSearchParams({
                semestre: this.filtros.semestre,
                curso_id: curso.curso?.id
            });
            
            return '/departamento/cargas/mensual/gestionar?' + params.toString();
        },

        mostrarMensaje(texto, tipo) {
            this.mensaje = { texto, tipo };
            setTimeout(() => {
                this.mensaje = null;
            }, 5000);
        }
    },
    mounted() {
        // No cargar automáticamente, esperar a que el usuario seleccione
    }
}).mount('#app');
</script>
@endsection

