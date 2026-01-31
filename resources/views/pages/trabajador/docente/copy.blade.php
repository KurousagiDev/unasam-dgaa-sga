@extends('layouts.nifty3.app')
@section('pagetitle', 'Ficha docente')

{{-- Titulo --}}
@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{url('/')}}">Inicio</a></li>
            <li class="breadcrumb-item"><a href="#">Trabajador</a></li>
            <li class="breadcrumb-item active" aria-current="page">Copiar ficha docente</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Copiar ficha del docente</h1>
    <p class="lead">
        Complete su información académica y profesional basada en una ficha anterior
    </p>
@endsection

{{-- Content --}}
@section('content')
    <div class="row g-3" id="app">
        <div class="col-12">
            <form @submit.prevent="guardarFicha()">
                {{csrf_field()}}
                <input type="hidden" v-model="docente.departamento_academico" value="{{$trabajador->DepartamentoAcademico}}">
                <input type="hidden" v-model="docente.trabajador" value="{{$trabajador->Trabajador}}">

                {{-- Sección I: Información Personal --}}
                <div class="card mb-4 border-success border-2">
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
                <div class="card mb-4 border-info border-2">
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
                <div class="card mb-4 border-warning border-2">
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
                <div class="card mb-4 border-danger border-2">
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
                <div class="card mb-4 border-primary border-2">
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
                    fecha_nacimiento: {!! json_encode(isset($docente->fecha_nacimiento) ? $docente->fecha_nacimiento : '') !!},
                    celular: {!! json_encode(isset($docente->celular) ? $docente->celular : (isset($trabajador->Celular) ? $trabajador->Celular : '')) !!},
                    telefono: {!! json_encode(isset($docente->telefono) ? $docente->telefono : (isset($trabajador->Telefono) ? $trabajador->Telefono : '')) !!},
                    dedicacion: {!! json_encode(isset($docente->dedicacion) ? $docente->dedicacion : 'Tiempo completo') !!},
                    categoria: {!! json_encode(isset($docente->categoria) ? $docente->categoria : 'Auxiliar') !!},
                    nacionalidad: {!! json_encode(isset($docente->nacionalidad) ? $docente->nacionalidad : (isset($trabajador->nacionalidad) ? $trabajador->nacionalidad : 'Perú')) !!},
                    email: {!! json_encode(isset($docente->email) ? $docente->email : (isset($trabajador->Email) ? $trabajador->Email : '')) !!},
                    dni: {!! json_encode(isset($docente->dni) ? $docente->dni : (isset($trabajador->Dni) ? $trabajador->Dni : '')) !!},
                    nombres: {!! json_encode(isset($docente->nombres) ? $docente->nombres : (isset($trabajador->Nombre) ? $trabajador->Nombre : '')) !!},
                    apellido_materno: {!! json_encode(isset($docente->apellido_materno) ? $docente->apellido_materno : (isset($trabajador->ApellidoMaterno) ? $trabajador->ApellidoMaterno : '')) !!},
                    apellido_paterno: {!! json_encode(isset($docente->apellido_paterno) ? $docente->apellido_paterno : (isset($trabajador->ApellidoPaterno) ? $trabajador->ApellidoPaterno : '')) !!},
                    titulo_profesional: {!! json_encode(isset($docente->titulo_profesional) ? $docente->titulo_profesional : '') !!},
                    bachiller: {!! json_encode(isset($docente->bachiller) ? $docente->bachiller : '') !!},
                    universidad_titulo: {!! json_encode(isset($docente->universidad_titulo) ? $docente->universidad_titulo : '') !!},
                    fecha_ingreso_unasam: {!! json_encode(isset($docente->fecha_ingreso_unasam) ? $docente->fecha_ingreso_unasam : '') !!},
                    num_resolucion_ingreso: {!! json_encode(isset($docente->num_resolucion_ingreso) ? $docente->num_resolucion_ingreso : '') !!},
                    docencia_postgrado_maestria: {{isset($docente->docencia_postgrado_maestria) && $docente->docencia_postgrado_maestria ? 'true' : 'false'}},
                    docencia_postgrado_doctorado: {{isset($docente->docencia_postgrado_doctorado) && $docente->docencia_postgrado_doctorado ? 'true' : 'false'}},
                    docencia_pregrado: {{isset($docente->docencia_pregrado) && $docente->docencia_pregrado ? 'true' : 'false'}},
                    fecha_resolucion_ingreso: {!! json_encode(isset($docente->fecha_resolucion_ingreso) ? $docente->fecha_resolucion_ingreso : '') !!},
                    tiene_cargo_administrativo: {{isset($docente->tiene_cargo_administrativo) && $docente->tiene_cargo_administrativo ? 'true' : 'false'}},
                    tiene_proyecto: {{isset($docente->tiene_proyecto) && $docente->tiene_proyecto ? 'true' : 'false'}},
                    estado_civil: {!! json_encode(isset($docente->estado_civil) ? $docente->estado_civil : '') !!},
                    departamento_academico: {!! json_encode($trabajador->DepartamentoAcademico) !!},
                    trabajador: {!! json_encode($trabajador->Trabajador) !!}
                },
                grados: {!! json_encode(collect(isset($docente->grados) ? $docente->grados : [])->map(function($grado) {
                    return [
                        'nivel' => isset($grado->nivel) ? $grado->nivel : '',
                        'denominacion' => isset($grado->denominacion) ? $grado->denominacion : (isset($grado->titulo) ? $grado->titulo : ''),
                        'universidad' => isset($grado->universidad) ? $grado->universidad : (isset($grado->universidad_titulo) ? $grado->universidad_titulo : ''),
                        'ano' => isset($grado->ano) ? $grado->ano : (isset($grado->anio_graduacion) ? $grado->anio_graduacion : '')
                    ];
                })->toArray()) !!},
                idiomas: {!! json_encode(isset($docente->idiomas) ? $docente->idiomas : []) !!},
                experienciasDocente: {!! json_encode(isset($docente->experienciasDocente) ? $docente->experienciasDocente : []) !!},
                experienciasNoDocente: {!! json_encode(isset($docente->experienciasNoDocente) ? $docente->experienciasNoDocente : []) !!},
                afiliaciones: {!! json_encode(isset($docente->afiliaciones) ? $docente->afiliaciones : []) !!},
                honores: {!! json_encode(isset($docente->honores) ? $docente->honores : []) !!},
                responsabilidadesSociales: {!! json_encode(isset($docente->responsabilidadesSociales) ? $docente->responsabilidadesSociales : []) !!},
                publicaciones: {!! json_encode(isset($docente->publicaciones) ? $docente->publicaciones : []) !!},
                desarrollosProfesionales: {!! json_encode(isset($docente->desarrollosProfesionales) ? $docente->desarrollosProfesionales : []) !!},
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

                    const response = await axios.post('{{route('trabajador.docente.store', $trabajador)}}', formData, {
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
                    }).then(() => {
                        window.location.href = '{{route('trabajador.docente.index', $trabajador)}}';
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
