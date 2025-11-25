@extends('layouts.nifty3.app')
@section('pagetitle', 'Crear Registro - Semestre 2025-2')
{{-- Titulo --}}
@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="#">Administración</a></li>
            <li class="breadcrumb-item"><a href="#">Pronabec</a></li>
            <li class="breadcrumb-item"><a href="{{ route('pronabec.semestre20252.index') }}">Semestre 2025-2</a></li>
            <li class="breadcrumb-item active" aria-current="page">Crear Registro</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Crear Registro - Semestre 2025-2</h1>
    <p class="lead">
        Ingrese los datos del nuevo estudiante
    </p>
@endsection

{{-- Contenido --}}
@section('content')
<div class="row g-3" id="app">
    <div class="col-12 col-lg-1">
        
    </div>
    <div class="col-12 col-lg-10">
        <div class="card">
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">Crear Nuevo Registro</h5>
                            <a href="{{ route('pronabec.semestre20252.index') }}" class="btn btn-outline-secondary">
                                <i class="pli-arrow-left"></i> Volver al Listado
                            </a>
                        </div>
                    </div>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Error:</strong>
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form id="createForm" method="POST" action="{{ route('pronabec.semestre20252.store') }}" @submit="guardarRegistro">
                    {{ csrf_field() }}
                    <div class="row g-4">
                        <!-- Datos del Estudiante -->
                        <div class="col-md-6">
                            <div class="card border-info">
                                <div class="card-header bg-transparent border-bottom">
                                    <h5 class="card-title mb-0">Datos del Estudiante</h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label for="codigo" class="form-label">Código: <span class="text-danger">*</span></label>
                                        <input type="text" id="codigo" name="codigo" v-model="registro.codigo" class="form-control" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="dni" class="form-label">DNI: <span class="text-danger">*</span></label>
                                        <input type="text" id="dni" name="dni" v-model="registro.dni" class="form-control" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="alumno" class="form-label">Alumno: <span class="text-danger">*</span></label>
                                        <input type="text" id="alumno" name="alumno" v-model="registro.alumno" class="form-control" required>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Datos de la Institución -->
                        <div class="col-md-6">
                            <div class="card border-success">
                                <div class="card-header bg-transparent border-bottom">
                                    <h5 class="card-title mb-0">Institución</h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label for="escuela" class="form-label">Escuela: <span class="text-danger">*</span></label>
                                        <input type="text" id="escuela" name="escuela" v-model="registro.escuela" class="form-control" list="escuelas-list" required>
                                        <datalist id="escuelas-list">
                                            <option v-for="escuela in escuelas" :key="escuela" :value="escuela">
                                        </datalist>
                                    </div>
                                    <div class="mb-3">
                                        <label for="facultad" class="form-label">Facultad: <span class="text-danger">*</span></label>
                                        <input type="text" id="facultad" name="facultad" v-model="registro.facultad" class="form-control" list="facultades-list" required>
                                        <datalist id="facultades-list">
                                            <option v-for="facultad in facultades" :key="facultad" :value="facultad">
                                        </datalist>
                                    </div>
                                    <div class="mb-3">
                                        <label for="sede" class="form-label">Sede:</label>
                                        <select id="sede" name="sede" v-model="registro.sede" class="form-select">
                                            <option value="">Seleccionar...</option>
                                            <option value="SEDE HUARAZ">SEDE HUARAZ</option>
                                            <option value="SEDE INDEPENDENCIA">SEDE INDEPENDENCIA</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-4 mt-1">
                        <!-- Datos 2025-1 -->
                        <div class="col-md-6">
                            <div class="card border-warning">
                                <div class="card-header bg-transparent border-bottom">
                                    <h5 class="card-title mb-0">Datos 2025-1</h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label for="puesto_20251" class="form-label">Puesto 2025-1:</label>
                                        <input type="number" id="puesto_20251" name="puesto_20251" v-model="registro.puesto_20251" class="form-control" min="0">
                                    </div>
                                    <div class="mb-3">
                                        <label for="ciclo_20251" class="form-label">Ciclo 2025-1:</label>
                                        <select id="ciclo_20251" name="ciclo_20251" v-model="registro.ciclo_20251" class="form-select">
                                            <option value="">Seleccionar...</option>
                                            <option v-for="n in 14" :key="n" :value="n">@{{ n }}</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="ponderado_20251" class="form-label">Ponderado 2025-1:</label>
                                        <input type="number" id="ponderado_20251" name="ponderado_20251" v-model="registro.ponderado_20251" class="form-control" min="0" step="0.01">
                                    </div>
                                    <div class="mb-3">
                                        <label for="orden_merito_20251" class="form-label">Orden de Mérito 2025-1:</label>
                                        <select id="orden_merito_20251" name="orden_merito_20251" v-model="registro.orden_merito_20251" class="form-select">
                                            <option value="">Seleccionar...</option>
                                            <option value="Medio superior">Medio superior</option>
                                            <option value="Tercio superior">Tercio superior</option>
                                            <option value="Quinto superior">Quinto superior</option>
                                            <option value="Primer puesto">Primer puesto</option>
                                            <option value="Segundo puesto">Segundo puesto</option>
                                            <option value="Décimo superior">Décimo superior</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Datos 2025-2 -->
                        <div class="col-md-6">
                            <div class="card border-primary">
                                <div class="card-header bg-transparent border-bottom">
                                    <h5 class="card-title mb-0">Datos 2025-2</h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label for="ciclo_20252" class="form-label">Ciclo 2025-2:</label>
                                        <select id="ciclo_20252" name="ciclo_20252" v-model="registro.ciclo_20252" class="form-select">
                                            <option value="">Seleccionar...</option>
                                            <option v-for="n in 14" :key="n" :value="n">@{{ n }}</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="ponderado_20252" class="form-label">Ponderado 2025-2:</label>
                                        <input type="number" id="ponderado_20252" name="ponderado_20252" v-model="registro.ponderado_20252" class="form-control" min="0" step="0.01">
                                    </div>
                                    <div class="mb-3">
                                        <label for="duracion_semestres" class="form-label">Duración en Semestres:</label>
                                        <input type="number" id="duracion_semestres" name="duracion_semestres" v-model="registro.duracion_semestres" class="form-control" min="0">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Botones de Acción -->
                    <div class="row mt-4">
                        <div class="col-12 text-center">
                            <div class="d-flex gap-3 justify-content-center">
                                <button type="submit" class="btn btn-success" :disabled="guardando || !esValido()">
                                    <i class="pli-save" v-if="!guardando"></i>
                                    <i class="pli-reload" v-else></i>
                                    @{{ guardando ? 'Guardando...' : 'Guardar Registro' }}
                                </button>
                                <a href="{{ route('pronabec.semestre20252.index') }}" class="btn btn-outline-secondary">
                                    <i class="pli-close"></i> Cancelar
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-1">
        
    </div>
</div>
@endsection

@section('js')
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
const { createApp } = Vue;

createApp({
    data() {
        return {
            registro: {
                codigo: '',
                dni: '',
                alumno: '',
                escuela: '',
                facultad: '',
                sede: '',
                duracion: '',
                duracion_semestres: 10,
                puesto_20251: null,
                ciclo_20251: '',
                ponderado_20251: null,
                orden_merito_20251: '',
                ciclo_20252: '',
                ponderado_20252: null
            },
            escuelas: {!! json_encode($escuelas) !!},
            facultades: {!! json_encode($facultades) !!},
            guardando: false
        }
    },
    methods: {
        esValido() {
            return this.registro.codigo && 
                   this.registro.dni && 
                   this.registro.alumno && 
                   this.registro.escuela && 
                   this.registro.facultad;
        },

        guardarRegistro(e) {
            if (!this.esValido()) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Campos incompletos',
                    text: 'Por favor complete todos los campos obligatorios (marcados con *)',
                    confirmButtonText: 'Entendido'
                });
                return false;
            }

            this.guardando = true;
            // El formulario se enviará normalmente
        }
    }
}).mount('#app');
</script>
@endsection

