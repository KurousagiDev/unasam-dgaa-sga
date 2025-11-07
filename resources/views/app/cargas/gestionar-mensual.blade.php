@extends('layouts.nifty3.app')
@section('pagetitle', 'Gestión de Carga Mensual')

{{-- Titulo --}}
@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="#">Administración</a></li>
            <li class="breadcrumb-item"><a href="{{ route('departamento.cargas.createMensual') }}">Carga Mensual</a></li>
            <li class="breadcrumb-item active" aria-current="page">Gestionar Curso</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Gestión de Carga Mensual</h1>
    <p class="lead">
        Administre las separaciones mensuales del curso
    </p>
@endsection

{{-- Contenido --}}
@section('content')
    <div id="app">
        <!-- Información del curso -->
        <div class="row g-3 mb-4">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h5 class="card-title mb-1">{{ $curso->nombre }}</h5>
                                <p class="text-muted mb-2">
                                    <strong>Código:</strong> {{ $curso->codigo }} | 
                                    <strong>Créditos:</strong> {{ $curso->creditos }} | 
                                    <strong>Horas:</strong> {{ $curso->horas_semanales }}
                                </p>
                            </div>
                            <a href="{{ route('departamento.cargas.createMensual') }}?semestre={{ $semestre }}" class="btn btn-outline-secondary btn-sm">
                                <i class="pli-arrow-left"></i> Volver
                            </a>
                        </div>
                        
                        <div class="row g-3">
                            <div class="col-md-3">
                                <small class="text-muted d-block">Departamento</small>
                                <strong>{{ $departamento->nombre }}</strong>
                            </div>
                            <div class="col-md-3">
                                <small class="text-muted d-block">Escuela</small>
                                <strong>{{ $escuela->nombre }}</strong>
                            </div>
                            <div class="col-md-3">
                                <small class="text-muted d-block">Semestre</small>
                                <strong>{{ $semestre }}</strong>
                            </div>
                            <div class="col-md-3">
                                <small class="text-muted d-block">Separaciones</small>
                                <span class="badge bg-primary fs-6">{{ $modalidad->separaciones }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Alertas -->
        <div v-if="mensaje" :class="['alert', 'alert-dismissible', 'fade', 'show', mensaje.tipo === 'success' ? 'alert-success' : (mensaje.tipo === 'warning' ? 'alert-warning' : 'alert-danger')]" role="alert">
            <i :class="['pli-' + (mensaje.tipo === 'success' ? 'check' : (mensaje.tipo === 'warning' ? 'exclamation' : 'close'))]"></i>
            @{{ mensaje.texto }}
            <button type="button" class="btn-close" @click="mensaje = null"></button>
        </div>

        <!-- Pestañas de separaciones mensuales -->
        <div class="row g-3" v-if="separaciones.length > 0">
            <div class="col-12">
                <div class="card shadow-sm" style="z-index: 97; position: relative;">
                    <div class="card-body">
                        <ul class="nav nav-tabs mb-4" role="tablist">
                            <li class="nav-item" v-for="(separacion, index) in separaciones" :key="index">
                                <button 
                                    class="nav-link" 
                                    :class="{ active: separacionActiva === index }"
                                    @click="cambiarSeparacion(index)"
                                    type="button">
                                    <i class="pli-calendar-4 me-2"></i> Mes @{{ index + 1 }}
                                    <span v-if="separacion.grupos && separacion.grupos.length > 0" class="badge bg-success ms-2">@{{ separacion.grupos.length }}</span>
                                </button>
                            </li>
                        </ul>

                        <!-- Contenido de la separación activa -->
                        <div class="tab-content" v-if="separaciones[separacionActiva]">
                            <div class="tab-pane fade show active">
                                <!-- Grupos de la separación -->
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h6 class="mb-0">Grupos asignados</h6>
                                    <button class="btn btn-sm btn-success" @click="mostrarModalNuevoGrupo">
                                        <i class="pli-add"></i> Agregar Grupo
                                    </button>
                                </div>

                                <div v-if="separaciones[separacionActiva].grupos && separaciones[separacionActiva].grupos.length === 0" class="alert alert-info">
                                    <i class="pli-information"></i>
                                    No hay grupos asignados a esta separación. Agregue grupos para continuar.
                                </div>

                                <div v-else-if="separaciones[separacionActiva].grupos && separaciones[separacionActiva].grupos.length > 0" class="table-responsive">
                                    <table class="table table-bordered table-hover table-sm">
                                        <thead class="table-light">
                                            <tr>
                                                <th style="width: 80px;">Grupo</th>
                                                <th>Docente</th>
                                                <th style="width: 200px;">Horario</th>
                                                <th class="text-center" style="width: 120px;">Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(grupo, index) in separaciones[separacionActiva].grupos" :key="index">
                                                <td class="text-center">
                                                    <span class="badge bg-primary">@{{ grupo.numero_grupo }}</span>
                                                </td>
                                                <td>
                                                    <div v-if="grupo.docente">
                                                        <strong>@{{ grupo.docente.NombreCompleto }}</strong>
                                                    </div>
                                                    <span v-else class="text-muted">Sin asignar</span>
                                                </td>
                                                <td>
                                                    <small v-if="grupo.horarios && grupo.horarios.length > 0">
                                                        <div v-for="horario in grupo.horarios" :key="horario.dia">
                                                            @{{ horario.dia }}: @{{ horario.hora_inicio }} - @{{ horario.hora_fin }}
                                                        </div>
                                                    </small>
                                                    <span v-else class="text-muted">Sin horario</span>
                                                </td>
                                                <td class="text-center">
                                                    <button 
                                                        @click="editarGrupo(index)" 
                                                        class="btn btn-sm btn-outline-primary me-1"
                                                        title="Editar">
                                                        <i class="pli-pencil"></i>
                                                    </button>
                                                    <button 
                                                        @click="eliminarGrupo(index)" 
                                                        class="btn btn-sm btn-outline-danger"
                                                        title="Eliminar">
                                                        <i class="pli-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Resumen estadístico -->
                                <div class="row mt-4" v-if="separaciones[separacionActiva] && separaciones[separacionActiva].grupos">
                                    <div class="col-md-6">
                                        <div class="card border-primary">
                                            <div class="card-body text-center bg-primary bg-opacity-10">
                                                <h6 class="text-primary fw-bold mb-2">
                                                    <i class="pli-folder-with-document me-1"></i> Total Grupos
                                                </h6>
                                                <h2 class="mb-0 text-primary fw-bold">@{{ separaciones[separacionActiva].grupos.length }}</h2>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="card border-success">
                                            <div class="card-body text-center bg-success bg-opacity-10">
                                                <h6 class="text-success fw-bold mb-2">
                                                    <i class="pli-male me-1"></i> Docentes Asignados
                                                </h6>
                                                <h2 class="mb-0 text-success fw-bold">@{{ contarDocentesAsignados() }}</h2>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal para agregar/editar grupo -->
        <div class="modal fade" id="modalGrupo" tabindex="-1" ref="modalGrupo" style="z-index: 100;">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">@{{ modoEdicion ? 'Editar Grupo' : 'Nuevo Grupo' }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">Número de Grupo *</label>
                                <input 
                                    type="text" 
                                    class="form-control" 
                                    v-model="grupoForm.numero_grupo"
                                    placeholder="Ej: A, B, 01, 02">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Docente</label>
                                <select class="form-select" v-model="grupoForm.docente_id">
                                    <option value="">Seleccionar docente</option>
                                    <option v-for="docente in docentesDisponibles" :key="docente.id" :value="docente.id">
                                        @{{ docente.NombreCompleto }}
                                    </option>
                                </select>
                            </div>
                            <div class="col-12">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <label class="form-label mb-0">Horarios</label>
                                    <button 
                                        type="button" 
                                        class="btn btn-sm btn-outline-primary" 
                                        @click="agregarHorario">
                                        <i class="pli-add"></i> Agregar horario
                                    </button>
                                </div>
                                <div v-for="(horario, index) in grupoForm.horarios" :key="index" class="row g-2 mb-2">
                                    <div class="col-md-3">
                                        <select class="form-select form-select-sm" v-model="horario.dia">
                                            <option value="">Día</option>
                                            <option value="Lunes">Lunes</option>
                                            <option value="Martes">Martes</option>
                                            <option value="Miércoles">Miércoles</option>
                                            <option value="Jueves">Jueves</option>
                                            <option value="Viernes">Viernes</option>
                                            <option value="Sábado">Sábado</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <select class="form-select form-select-sm" v-model="horario.hora_inicio">
                                            <option value="">Hora inicio</option>
                                            <option value="06:00">06:00</option>
                                            <option value="07:00">07:00</option>
                                            <option value="08:00">08:00</option>
                                            <option value="09:00">09:00</option>
                                            <option value="10:00">10:00</option>
                                            <option value="11:00">11:00</option>
                                            <option value="12:00">12:00</option>
                                            <option value="13:00">13:00</option>
                                            <option value="14:00">14:00</option>
                                            <option value="15:00">15:00</option>
                                            <option value="16:00">16:00</option>
                                            <option value="17:00">17:00</option>
                                            <option value="18:00">18:00</option>
                                            <option value="19:00">19:00</option>
                                            <option value="20:00">20:00</option>
                                            <option value="21:00">21:00</option>
                                            <option value="22:00">22:00</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <select class="form-select form-select-sm" v-model="horario.hora_fin">
                                            <option value="">Hora fin</option>
                                            <option value="07:00">07:00</option>
                                            <option value="08:00">08:00</option>
                                            <option value="09:00">09:00</option>
                                            <option value="10:00">10:00</option>
                                            <option value="11:00">11:00</option>
                                            <option value="12:00">12:00</option>
                                            <option value="13:00">13:00</option>
                                            <option value="14:00">14:00</option>
                                            <option value="15:00">15:00</option>
                                            <option value="16:00">16:00</option>
                                            <option value="17:00">17:00</option>
                                            <option value="18:00">18:00</option>
                                            <option value="19:00">19:00</option>
                                            <option value="20:00">20:00</option>
                                            <option value="21:00">21:00</option>
                                            <option value="22:00">22:00</option>
                                            <option value="23:00">23:00</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <button 
                                            type="button" 
                                            class="btn btn-sm btn-outline-danger w-100" 
                                            @click="eliminarHorario(index)">
                                            <i class="pli-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn btn-primary" @click="guardarGrupo" :disabled="guardando">
                            <i class="pli-save"></i> @{{ modoEdicion ? 'Actualizar' : 'Guardar' }}
                        </button>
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
            cursoId: {{ $curso->id }},
            semestre: '{{ $semestre }}',
            departamentoId: {{ $departamento->id }},
            separacionActiva: 0,
            separaciones: [],
            mensaje: null,
            guardando: false,
            modoEdicion: false,
            grupoEditandoIndex: null,
            modalGrupoInstance: null,
            grupoForm: {
                numero_grupo: '',
                docente_id: '',
                horarios: []
            },
            // Docentes disponibles del departamento/semestre
            docentesDisponibles: {!! json_encode($docentes) !!}
        }
    },
    methods: {
        inicializarSeparaciones() {
            const numSeparaciones = {{ $modalidad->separaciones }};
            this.separaciones = [];
            
            for (let i = 0; i < numSeparaciones; i++) {
                this.separaciones.push({
                    numero: i + 1,
                    grupos: []
                });
            }
        },

        cambiarSeparacion(index) {
            this.separacionActiva = index;
        },

        mostrarModalNuevoGrupo() {
            this.modoEdicion = false;
            this.grupoEditandoIndex = null;
            this.grupoForm = {
                numero_grupo: '',
                docente_id: '',
                horarios: []
            };
            this.modalGrupoInstance.show();
        },

        editarGrupo(index) {
            this.modoEdicion = true;
            this.grupoEditandoIndex = index;
            const grupo = this.separaciones[this.separacionActiva].grupos[index];
            
            this.grupoForm = {
                numero_grupo: grupo.numero_grupo,
                docente_id: grupo.docente_id || '',
                horarios: JSON.parse(JSON.stringify(grupo.horarios || []))
            };
            
            this.modalGrupoInstance.show();
        },

        guardarGrupo() {
            if (!this.grupoForm.numero_grupo) {
                this.mostrarMensaje('Debe especificar el número de grupo', 'warning');
                return;
            }

            this.guardando = true;

            // Mock: Simular guardado
            setTimeout(() => {
                const docente = this.docentesDisponibles.find(d => d.id == this.grupoForm.docente_id);
                
                const grupoData = {
                    numero_grupo: this.grupoForm.numero_grupo,
                    docente_id: this.grupoForm.docente_id,
                    docente: docente || null,
                    horarios: this.grupoForm.horarios.filter(h => h.dia && h.hora_inicio && h.hora_fin)
                };

                if (this.modoEdicion) {
                    this.separaciones[this.separacionActiva].grupos[this.grupoEditandoIndex] = grupoData;
                    this.mostrarMensaje('Grupo actualizado correctamente', 'success');
                } else {
                    this.separaciones[this.separacionActiva].grupos.push(grupoData);
                    this.mostrarMensaje('Grupo agregado correctamente', 'success');
                }

                console.log('Guardando grupo:', {
                    curso_id: this.cursoId,
                    semestre: this.semestre,
                    separacion: this.separacionActiva + 1,
                    grupo: grupoData
                });

                this.guardando = false;
                this.modalGrupoInstance.hide();
            }, 500);
        },

        eliminarGrupo(index) {
            if (confirm('¿Está seguro de eliminar este grupo?')) {
                const grupo = this.separaciones[this.separacionActiva].grupos[index];
                
                // Mock: Simular eliminación
                this.separaciones[this.separacionActiva].grupos.splice(index, 1);
                this.mostrarMensaje('Grupo eliminado correctamente', 'success');
                
                console.log('Eliminando grupo:', {
                    curso_id: this.cursoId,
                    semestre: this.semestre,
                    separacion: this.separacionActiva + 1,
                    numero_grupo: grupo.numero_grupo
                });
            }
        },

        agregarHorario() {
            this.grupoForm.horarios.push({
                dia: '',
                hora_inicio: '',
                hora_fin: ''
            });
        },

        eliminarHorario(index) {
            this.grupoForm.horarios.splice(index, 1);
        },

        contarDocentesAsignados() {
            if (!this.separaciones[this.separacionActiva] || !this.separaciones[this.separacionActiva].grupos) {
                return 0;
            }
            const docentesUnicos = new Set();
            this.separaciones[this.separacionActiva].grupos.forEach(grupo => {
                if (grupo.docente_id) {
                    docentesUnicos.add(grupo.docente_id);
                }
            });
            return docentesUnicos.size;
        },

        mostrarMensaje(texto, tipo) {
            this.mensaje = { texto, tipo };
            setTimeout(() => {
                this.mensaje = null;
            }, 5000);
        }
    },
    mounted() {
        // Inicializar Bootstrap Modal con backdrop personalizado
        this.modalGrupoInstance = new bootstrap.Modal(this.$refs.modalGrupo, {
            backdrop: true
        });
        
        // Ajustar z-index del backdrop cuando se muestra el modal
        this.$refs.modalGrupo.addEventListener('show.bs.modal', () => {
            setTimeout(() => {
                const backdrop = document.querySelector('.modal-backdrop');
                if (backdrop) {
                    backdrop.style.zIndex = '98';
                }
            }, 10);
        });
        
        // Inicializar separaciones
        this.inicializarSeparaciones();
        
        console.log('Sistema de gestión de carga mensual iniciado');
        console.log('Curso ID:', this.cursoId);
        console.log('Semestre:', this.semestre);
        console.log('Departamento ID:', this.departamentoId);
    }
}).mount('#app');
</script>
@endsection

