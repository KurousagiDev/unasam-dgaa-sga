@extends('layouts.nifty3.app')
@section('pagetitle', 'Editar ficha docente')

@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Inicio</a></li>
            <li class="breadcrumb-item"><a href="{{ route('trabajador.docente.index', $trabajador) }}">Fichas</a></li>
            <li class="breadcrumb-item active" aria-current="page">Editar ficha docente</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Editar ficha del docente</h1>
    <p class="lead">
        Actualice su información académica y profesional — semestre {{ $docente->semestre }}
    </p>
@endsection

@section('content')
    <div class="row g-3" id="app">
        <div class="col-12">
            <form @submit.prevent="guardarFicha()">
                {{ csrf_field() }}
                <input type="hidden" v-model="docente.departamento_academico">
                <input type="hidden" v-model="docente.trabajador">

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
                            <a href="{{ route('trabajador.docente.index', $trabajador) }}" class="btn btn-outline-secondary btn-lg">
                                Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="pli-disk me-2"></i>Actualizar Ficha
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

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

@section('js')
<script>
    const { createApp } = Vue;

    function toDateInput(value) {
        if (!value) return '';
        const str = String(value);
        return str.length >= 10 ? str.substring(0, 10) : str;
    }

    createApp({
        data() {
            return {
                docente: {
                    fecha_nacimiento: toDateInput({!! json_encode($docente->fecha_nacimiento) !!}),
                    celular: {!! json_encode($docente->celular) !!},
                    telefono: {!! json_encode($docente->telefono) !!},
                    dedicacion: {!! json_encode($docente->dedicacion ?: 'Tiempo completo') !!},
                    categoria: {!! json_encode($docente->categoria ?: 'Auxiliar') !!},
                    nacionalidad: {!! json_encode($docente->nacionalidad ?: 'Perú') !!},
                    email: {!! json_encode($docente->email) !!},
                    dni: {!! json_encode($docente->dni) !!},
                    nombres: {!! json_encode($docente->nombres) !!},
                    apellido_materno: {!! json_encode($docente->apellido_materno) !!},
                    apellido_paterno: {!! json_encode($docente->apellido_paterno) !!},
                    titulo_profesional: {!! json_encode($docente->titulo_profesional) !!},
                    bachiller: {!! json_encode($docente->bachiller) !!},
                    universidad_titulo: {!! json_encode($docente->universidad_titulo) !!},
                    fecha_ingreso_unasam: toDateInput({!! json_encode($docente->fecha_ingreso_unasam) !!}),
                    num_resolucion_ingreso: {!! json_encode($docente->num_resolucion_ingreso) !!},
                    docencia_postgrado_maestria: {{ $docente->docencia_postgrado_maestria ? 'true' : 'false' }},
                    docencia_postgrado_doctorado: {{ $docente->docencia_postgrado_doctorado ? 'true' : 'false' }},
                    docencia_pregrado: {{ $docente->docencia_pregrado ? 'true' : 'false' }},
                    fecha_resolucion_ingreso: toDateInput({!! json_encode($docente->fecha_resolucion_ingreso) !!}),
                    tiene_cargo_administrativo: {{ $docente->tiene_cargo_administrativo ? 'true' : 'false' }},
                    tiene_proyecto: {{ $docente->tiene_proyecto ? 'true' : 'false' }},
                    estado_civil: {!! json_encode($docente->estado_civil) !!},
                    departamento_academico: {!! json_encode($docente->departamento_academico) !!},
                    trabajador: {!! json_encode($docente->trabajador) !!}
                },
                grados: {!! json_encode(collect($docente->grados)->map(function ($grado) {
                    return [
                        'nivel' => $grado->nivel ?: '',
                        'denominacion' => isset($grado->denominacion) ? $grado->denominacion : (isset($grado->titulo) ? $grado->titulo : ''),
                        'universidad' => isset($grado->universidad) ? $grado->universidad : (isset($grado->universidad_titulo) ? $grado->universidad_titulo : ''),
                        'ano' => isset($grado->ano) ? $grado->ano : (isset($grado->anio_graduacion) ? $grado->anio_graduacion : '')
                    ];
                })->values()->all()) !!},
                idiomas: {!! json_encode(collect($docente->idiomas)->map(function ($item) {
                    return [
                        'idioma' => $item->idioma,
                        'nivel' => $item->nivel,
                        'lugar' => $item->lugar
                    ];
                })->values()->all()) !!},
                experienciasDocente: {!! json_encode(collect($docente->experienciasDocente)->map(function ($item) {
                    return [
                        'institucion' => $item->institucion,
                        'categoria' => $item->categoria,
                        'regimen' => $item->regimen,
                        'cursos' => $item->cursos,
                        'inicio' => $item->inicio ? substr((string) $item->inicio, 0, 10) : '',
                        'fin' => $item->fin ? substr((string) $item->fin, 0, 10) : ''
                    ];
                })->values()->all()) !!},
                experienciasNoDocente: {!! json_encode(collect($docente->experienciasNoDocente)->map(function ($item) {
                    return [
                        'cargo' => $item->cargo,
                        'institucion' => $item->institucion,
                        'inicio' => $item->inicio ? substr((string) $item->inicio, 0, 10) : '',
                        'fin' => $item->fin ? substr((string) $item->fin, 0, 10) : ''
                    ];
                })->values()->all()) !!},
                afiliaciones: {!! json_encode(collect($docente->afiliaciones)->map(function ($item) {
                    return [
                        'denominacion' => $item->denominacion,
                        'institucion' => $item->institucion,
                        'inicio' => $item->inicio ? substr((string) $item->inicio, 0, 10) : '',
                        'fin' => $item->fin ? substr((string) $item->fin, 0, 10) : ''
                    ];
                })->values()->all()) !!},
                honores: {!! json_encode(collect($docente->honores)->map(function ($item) {
                    return [
                        'denominacion' => $item->denominacion,
                        'institucion' => $item->institucion,
                        'fecha' => $item->fecha ? substr((string) $item->fecha, 0, 10) : ''
                    ];
                })->values()->all()) !!},
                responsabilidadesSociales: {!! json_encode(collect($docente->responsabilidadesSociales)->map(function ($item) {
                    return [
                        'denominacion' => $item->denominacion,
                        'institucion' => $item->institucion,
                        'inicio' => $item->inicio ? substr((string) $item->inicio, 0, 10) : '',
                        'fin' => $item->fin ? substr((string) $item->fin, 0, 10) : ''
                    ];
                })->values()->all()) !!},
                publicaciones: {!! json_encode(collect($docente->publicaciones)->map(function ($item) {
                    return [
                        'denominacion' => $item->denominacion,
                        'institucion' => $item->institucion,
                        'inicio' => $item->inicio ? substr((string) $item->inicio, 0, 10) : '',
                        'fin' => $item->fin ? substr((string) $item->fin, 0, 10) : ''
                    ];
                })->values()->all()) !!},
                desarrollosProfesionales: {!! json_encode(collect($docente->desarrollosProfesionales)->map(function ($item) {
                    return [
                        'denominacion' => $item->denominacion,
                        'institucion' => $item->institucion,
                        'inicio' => $item->inicio ? substr((string) $item->inicio, 0, 10) : '',
                        'fin' => $item->fin ? substr((string) $item->fin, 0, 10) : ''
                    ];
                })->values()->all()) !!},
                nivel: ''
            }
        },
        mounted() {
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

                    await axios.put('{{ route('trabajador.docente.update', [$trabajador, $docente]) }}', formData, {
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="token"]').getAttribute('value'),
                            'Content-Type': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    Swal.fire({
                        title: '¡Completado!',
                        text: 'Ficha actualizada correctamente',
                        icon: 'success',
                        confirmButtonText: 'Aceptar'
                    }).then(() => {
                        window.location.href = '{{ route('trabajador.docente.index', $trabajador) }}';
                    });
                } catch (error) {
                    console.error('Error:', error);
                    const message = (error.response && error.response.data && error.response.data.message)
                        ? error.response.data.message
                        : 'Hubo un problema al actualizar la ficha';
                    Swal.fire({
                        title: 'Error',
                        text: message,
                        icon: 'error',
                        confirmButtonText: 'Aceptar'
                    });
                }
            },
            addIdioma() {
                this.idiomas.push({ idioma: '', nivel: '', lugar: '' });
            },
            addExperienciaDocente() {
                this.experienciasDocente.push({
                    institucion: '', categoria: '', regimen: '', cursos: '', inicio: '', fin: ''
                });
            },
            addExperienciaNoDocente() {
                this.experienciasNoDocente.push({ cargo: '', institucion: '', inicio: '', fin: '' });
            },
            addAfiliacion() {
                this.afiliaciones.push({ denominacion: '', institucion: '', inicio: '', fin: '' });
            },
            addHonor() {
                this.honores.push({ denominacion: '', institucion: '', fecha: '' });
            },
            addResponsabilidadSocial() {
                this.responsabilidadesSociales.push({ denominacion: '', institucion: '', inicio: '', fin: '' });
            },
            addPublicacion() {
                this.publicaciones.push({ denominacion: '', institucion: '', inicio: '', fin: '' });
            },
            addDesarrolloProfesional() {
                this.desarrollosProfesionales.push({ denominacion: '', institucion: '', inicio: '', fin: '' });
            },
            addGrado() {
                this.grados.push({ nivel: 'Maestría', denominacion: '', universidad: '', ano: '' });
            },
            removeItem(array, index) {
                array.splice(index, 1);
            }
        }
    }).mount('#app');
</script>
@endsection
