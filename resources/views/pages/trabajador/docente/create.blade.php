@extends('layouts.nifty3.app')
@section('pagetitle', 'Ficha docente')

{{-- Titulo --}}
@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{url('/')}}">Inicio</a></li>
            <li class="breadcrumb-item"><a href="#">Trabajador</a></li>
            <li class="breadcrumb-item active" aria-current="page">Ficha docente</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Ficha del docente</h1>
    <p class="lead">
        Complete su información académica y profesional
    </p>
@endsection

{{-- Content --}}
@section('content')
    <div class="row g-3" id="app">
        <div class="col-12">
            <form @submit.prevent="guardarFicha()">
                {{csrf_field()}}
                <input type="hidden" v-model="docente.departamento_academico" value="{{$docente->DepartamentoAcademico}}">
                <input type="hidden" v-model="docente.trabajador" value="{{$docente->Trabajador}}">

                <div class="row g-3">
                    <div class="col-12 col-md-3 order-1 order-md-2">
                        @include('pages.trabajador.docente._secciones_nav')
                    </div>
                    <div class="col-12 col-md-9 order-2 order-md-1">
                        {{-- Sección I: Información Personal --}}
                        <div class="card mb-4 border-success border-2 ficha-seccion" id="seccion-personal">
                            <div class="card-header">
                                <h5 class="card-title mb-0">
                                    <i class="pli-male me-2"></i> Sección I: Información Personal
                                </h5>
                            </div>
                            <div class="card-body">
                                @include('pages.trabajador.docente.datos_personales')
                                @include('pages.trabajador.docente.informacion_unasam')
                            </div>
                        </div>

                        {{-- Sección II: Formación Académica --}}
                        <div class="card mb-4 border-info border-2 ficha-seccion" id="seccion-formacion">
                            <div class="card-header">
                                <h5 class="card-title mb-0">
                                    <i class="pli-diploma me-2"></i> Sección II: Formación Académica
                                </h5>
                            </div>
                            <div class="card-body">
                                @include('pages.trabajador.docente.grados_titulos')
                                @include('pages.trabajador.docente.idiomas')
                            </div>
                        </div>

                        {{-- Sección III: Experiencia Profesional --}}
                        <div class="card mb-4 border-warning border-2 ficha-seccion" id="seccion-experiencia">
                            <div class="card-header">
                                <h5 class="card-title mb-0">
                                    <i class="pli-suitcase me-2"></i> Sección III: Experiencia Profesional
                                </h5>
                            </div>
                            <div class="card-body">
                                @include('pages.trabajador.docente.experiencias_docente')
                                @include('pages.trabajador.docente.experiencias_no_docente')
                            </div>
                        </div>

                        {{-- Sección IV: Actividades Académicas y Científicas --}}
                        <div class="card mb-4 border-danger border-2 ficha-seccion" id="seccion-actividades">
                            <div class="card-header">
                                <h5 class="card-title mb-0">
                                    <i class="pli-lab me-2"></i> Sección IV: Actividades Académicas y Científicas
                                </h5>
                            </div>
                            <div class="card-body">
                                @include('pages.trabajador.docente.publicaciones')
                                @include('pages.trabajador.docente.desarrollos_profesionales')
                                @include('pages.trabajador.docente.afiliaciones')
                            </div>
                        </div>

                        {{-- Sección V: Reconocimientos y Responsabilidades --}}
                        <div class="card mb-4 border-primary border-2 ficha-seccion" id="seccion-reconocimientos">
                            <div class="card-header">
                                <h5 class="card-title mb-0">
                                    <i class="pli-trophy me-2"></i> Sección V: Reconocimientos y Responsabilidades
                                </h5>
                            </div>
                            <div class="card-body">
                                @include('pages.trabajador.docente.honores')
                                @include('pages.trabajador.docente.responsabilidades_sociales')
                            </div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="pli-disk me-2"></i>Guardar Ficha
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

{{-- Custom CSS --}}
@section('css')
    <style>
        .bg-purple {
            background-color: #6f42c1 !important;
        }
        .date-input {
            cursor: pointer;
        }
        .is-invalid {
            border-color: #dc3545;
        }
        .invalid-feedback {
            display: block;
            color: #dc3545;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }
        .ficha-seccion {
            scroll-margin-top: 1rem;
        }
        .ficha-secciones-nav {
            top: 0.75rem;
            z-index: 1020;
        }
        .ficha-secciones-nav__list {
            -webkit-overflow-scrolling: touch;
        }
        .ficha-secciones-nav .nav-link {
            font-size: 0.875rem;
        }
        @media (min-width: 768px) {
            .ficha-secciones-nav .nav-link {
                width: 100%;
            }
        }
    </style>
@endsection

{{-- JavaScript --}}
@section('js')
<script>
    const { createApp } = Vue;
    
    createApp({
        data() {
            return {
                docente: {
                    fecha_nacimiento: '',
                    celular: '{{$docente->Celular}}',
                    telefono: '{{$docente->Telefono}}',
                    dedicacion: 'Tiempo completo',
                    categoria: 'Auxiliar',
                    nacionalidad: "{{$docente->nacionalidad ?? 'Peru'}}",
                    email: '{{$docente->Email}}',
                    dni: '{{$docente->Dni}}',
                    nombres: '{{$docente->Nombre}}',
                    apellido_materno: '{{$docente->ApellidoMaterno}}',
                    apellido_paterno: '{{$docente->ApellidoPaterno}}',
                    titulo_profesional: '',
                    bachiller: '',
                    fecha_ingreso_unasam: '',
                    num_resolucion_ingreso: '',
                    docencia_postgrado_maestria: false,
                    docencia_postgrado_doctorado: false,
                    docencia_pregrado: false,
                    fecha_resolucion_ingreso: '',
                    tiene_cargo_administrativo: false,
                    tiene_proyecto: false,
                    departamento_academico: '{{$docente->DepartamentoAcademico}}',
                    trabajador: '{{$docente->Trabajador}}'
                },
                grados: [],
                idiomas: [],
                experienciasDocente: [],
                experienciasNoDocente: [],
                afiliaciones: [],
                honores: [],
                responsabilidadesSociales: [],
                publicaciones: [],
                desarrollosProfesionales: [],
                nivel: ''
            }
        },
        mounted() {
            // Initialize date pickers with simple date inputs
            const dateInputs = document.querySelectorAll('.date-input');
            dateInputs.forEach(input => {
                input.type = 'date';
            });
        },
        methods: {
            async guardarFicha() {
                try {
                    const formData = {
                        docente: this.docente,
                        grados: this.grados,
                        idiomas: this.idiomas,
                        experienciasDocente: this.experienciasDocente,
                        experienciasNoDocente: this.experienciasNoDocente,
                        afiliaciones: this.afiliaciones,
                        honores: this.honores,
                        responsabilidadesSociales: this.responsabilidadesSociales,
                        publicaciones: this.publicaciones,
                        desarrollosProfesionales: this.desarrollosProfesionales
                    };

                    const response = await axios.post('{{route('trabajador.docente.store', $docente)}}', formData, {
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="token"]').getAttribute('value'),
                            'Content-Type': 'application/json'
                        }
                    });

                    Swal.fire({
                        title: '¡Completado!',
                        text: 'Ficha guardada correctamente',
                        icon: 'success',
                        confirmButtonText: 'Aceptar'
                    });
                } catch (error) {
                    console.error('Error:', error);
                    Swal.fire({
                        title: 'Error',
                        text: 'Hubo un problema al guardar la ficha',
                        icon: 'error',
                        confirmButtonText: 'Aceptar'
                    });
                }
            },
            addIdioma() {
                this.idiomas.push({
                    idioma: '',
                    nivel: '',
                    lugar: ''
                });
            },
            addExperienciaDocente() {
                this.experienciasDocente.push({
                    institucion: '',
                    categoria: '',
                    regimen: '',
                    cursos: '',
                    inicio: '',
                    fin: ''
                });
            },
            addExperienciaNoDocente() {
                this.experienciasNoDocente.push({
                    cargo: '',
                    institucion: '',
                    inicio: '',
                    fin: ''
                });
            },
            addAfiliacion() {
                this.afiliaciones.push({
                    denominacion: '',
                    institucion: '',
                    inicio: '',
                    fin: ''
                });
            },
            addHonor() {
                this.honores.push({
                    denominacion: '',
                    institucion: '',
                    fecha: ''
                });
            },
            addResponsabilidadSocial() {
                this.responsabilidadesSociales.push({
                    denominacion: '',
                    institucion: '',
                    inicio: '',
                    fin: ''
                });
            },
            addPublicacion() {
                this.publicaciones.push({
                    denominacion: '',
                    institucion: '',
                    inicio: '',
                    fin: ''
                });
            },
            addDesarrolloProfesional() {
                this.desarrollosProfesionales.push({
                    denominacion: '',
                    institucion: '',
                    inicio: '',
                    fin: ''
                });
            },
            addGrado() {
                this.grados.push({
                    nivel: 'Maestría',
                    denominacion: '',
                    universidad: '',
                    ano: ''
                });
            },
            removeItem(array, index) {
                array.splice(index, 1);
            }
        }
    }).mount('#app');
</script>
@endsection