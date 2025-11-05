@extends('layouts.nifty3.app')
@section('pagetitle', 'Registro de Carga Mensual')

{{-- Titulo --}}
@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="#">Departamento</a></li>
            <li class="breadcrumb-item"><a href="#">{{ $departamento->nombre }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">Carga Mensual</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Registro de Carga Mensual</h1>
    <p class="lead">
        Registre la carga académica mensual del departamento de {{ $departamento->nombre }}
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
                            <select class="form-select" v-model="filtros.semestre" @change="cargarCursos">
                                <option value="">Seleccionar semestre</option>
                                <option v-for="semestre in semestres" :key="semestre.Semestre" :value="semestre.Semestre">
                                    @{{ semestre.nombre || semestre.Semestre }}
                                </option>
                            </select>
                        </div>
                        
                        <div class="col-12 col-md-6">
                            <label for="departamento" class="form-label">Departamento</label>
                            <input type="text" class="form-control" :value="departamento.nombre" disabled>
                        </div>
                    </div>

                    <div v-if="mensaje" :class="['alert', mensaje.tipo === 'success' ? 'alert-success' : 'alert-danger']" class="alert-dismissible fade show" role="alert">
                        @{{ mensaje.texto }}
                        <button type="button" class="btn-close" @click="mensaje = null"></button>
                    </div>

                    <div v-if="filtros.semestre && cursos.length > 0" class="mt-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="card-title mb-0">Cursos vinculados al departamento</h5>
                            <span class="badge bg-primary">@{{ cursos.length }} curso(s)</span>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover table-sm">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 80px;">Código</th>
                                        <th>Nombre del Curso</th>
                                        <th class="text-center" style="width: 100px;">Escuela</th>
                                        <th class="text-center" style="width: 100px;">Ciclo</th>
                                        <th class="text-center" style="width: 120px;">Secciones</th>
                                        <th class="text-center" style="width: 120px;">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="curso in cursos" :key="curso.id">
                                        <td>@{{ curso.codigo }}</td>
                                        <td>@{{ curso.nombre }}</td>
                                        <td class="text-center">@{{ curso.escuela }}</td>
                                        <td class="text-center">@{{ curso.ciclo }}</td>
                                        <td class="text-center">
                                            <span class="badge bg-info">@{{ curso.secciones }}</span>
                                        </td>
                                        <td class="text-center">
                                            <button @click="verDetalle(curso)" class="btn btn-sm btn-outline-primary">
                                                <i class="pli-eye"></i> Ver
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div v-else-if="filtros.semestre && cursos.length === 0 && !cargando" class="text-center text-muted py-5">
                        <i class="pli-information fs-1"></i>
                        <p class="mt-3">No se encontraron cursos vinculados para este semestre</p>
                    </div>

                    <div v-else-if="!filtros.semestre" class="text-center text-muted py-5">
                        <i class="pli-information fs-1"></i>
                        <p class="mt-3">Seleccione un semestre para ver los cursos disponibles</p>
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
            departamento: {!! json_encode($departamento) !!},
            semestres: {!! json_encode($semestres) !!},
            cursos: [],
            filtros: {
                semestre: '{{ $semestre }}',
                departamento_id: {{ $departamento->id }}
            },
            mensaje: null,
            cargando: false
        }
    },
    methods: {
        cargarCursos() {
            if (!this.filtros.semestre) {
                this.cursos = [];
                return;
            }

            this.cargando = true;
            
            // Mock de datos - se reemplazará con llamada real a API
            setTimeout(() => {
                this.cursos = this.generarCursosMock();
                this.cargando = false;
            }, 500);

            // Cuando se implemente la API real, usar esto:
            /*
            axios.get('/api/departamento/' + this.filtros.departamento_id + '/cursos', {
                params: { 
                    semestre: this.filtros.semestre 
                }
            })
            .then(response => {
                this.cursos = response.data;
                this.cargando = false;
            })
            .catch(error => {
                this.mostrarMensaje('Error al cargar los cursos', 'danger');
                this.cargando = false;
            });
            */
        },

        generarCursosMock() {
            // Datos mock para demostración
            return [
                {
                    id: 1,
                    codigo: 'MAT101',
                    nombre: 'Cálculo Diferencial',
                    escuela: 'ING. SISTEMAS',
                    ciclo: 'I',
                    secciones: 3
                },
                {
                    id: 2,
                    codigo: 'MAT102',
                    nombre: 'Álgebra Lineal',
                    escuela: 'ING. SISTEMAS',
                    ciclo: 'II',
                    secciones: 2
                },
                {
                    id: 3,
                    codigo: 'FIS101',
                    nombre: 'Física I',
                    escuela: 'ING. CIVIL',
                    ciclo: 'I',
                    secciones: 4
                },
                {
                    id: 4,
                    codigo: 'MAT201',
                    nombre: 'Cálculo Integral',
                    escuela: 'ING. SISTEMAS',
                    ciclo: 'II',
                    secciones: 2
                },
                {
                    id: 5,
                    codigo: 'EST101',
                    nombre: 'Estadística Aplicada',
                    escuela: 'ECONOMÍA',
                    ciclo: 'III',
                    secciones: 3
                }
            ];
        },

        verDetalle(curso) {
            this.mostrarMensaje('Funcionalidad de detalle en desarrollo. Curso: ' + curso.nombre, 'success');
        },

        mostrarMensaje(texto, tipo) {
            this.mensaje = { texto, tipo };
            setTimeout(() => {
                this.mensaje = null;
            }, 5000);
        }
    },
    mounted() {
        // Cargar cursos si hay semestre seleccionado
        if (this.filtros.semestre) {
            this.cargarCursos();
        }
    }
}).mount('#app');
</script>
@endsection

