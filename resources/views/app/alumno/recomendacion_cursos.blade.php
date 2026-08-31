@extends('layouts.nifty3.app')
@section('pagetitle', 'Recomendación de cursos - ' . $alumno->NombreCompleto)

{{-- Cabecera --}}
@section('title')
    <div class="d-md-flex">
        <div class="me-auto">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="#">Alumno</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('alumno.show', $alumno) }}">{{ $alumno->NombreCompleto }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Recomendación de cursos</li>
                </ol>
            </nav>
            <h1 class="page-title mb-0 mt-2">Recomendación de cursos
                <small>{{ $alumno->codigo }} • {{ $alumno->NombreCompleto }} • {{ $alumno->Curricula }}</small>
            </h1>
            <p class="lead mb-0">
                Priorización sugerida de cursos disponibles para matrícula (valores provisionales).
            </p>
        </div>
        <div class="d-inline-flex align-items-end gap-2 mt-3 mt-md-0">
            <a href="{{ route('alumno.resumen_academico', $alumno) }}" class="btn btn-light text-nowrap">Resumen académico</a>
            <a href="{{ route('alumno.matricula.index', $alumno) }}" class="btn btn-primary text-nowrap">Ir a matrícula</a>
        </div>
    </div>
@endsection

{{-- Contenido --}}
@section('content')
    <div class="row" id="app">
        <input type="hidden" id="ruta_obten_cursos"
               value="{{ route('api.alumno.matricula.create', [$alumno, 'semestre' => $semestre]) }}">

        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Cursos sugeridos</h5>
                    <div class="alert alert-light">
                        <p class="mb-0">
                            La <span class="fw-bold">prioridad</span> sube cuando el curso es de menor ciclo y cuando es obligatorio (<span class="fw-bold">tipo O</span>).
                            La <span class="fw-bold">recomendación</span> se toma de un conjunto fijo de mensajes según esas reglas.
                        </p>
                    </div>

                    <div class="row g-3">
                        <div class="col-12 d-flex flex-wrap align-items-center gap-3">
                            <button class="btn text-nowrap"
                                    @click="mostrar_especiales = !mostrar_especiales"
                                    :class="!mostrar_especiales ? 'btn-outline-light' : 'btn-info'">
                                <i class="pli-numbering-list d-block fs-3 mb-2"></i> Ver todos
                            </button>
                            <div class="flex-grow-1 text-xxl-end">
                                <h5 class="mb-0"><span class="fw-lighter">Cursos listados:</span> <span class="fw-bold">@{{ cursosVisibles.length }}</span></h5>
                            </div>
                        </div>

                        <div class="col-12 table-responsive" v-show="!cargando">
                            <table class="table table-sm table-hover">
                                <thead>
                                    <tr>
                                        <th>Estado</th>
                                        <th width="40%">Curso</th>
                                        <th>Vez</th>
                                        <th>Prioridad</th>
                                        <th>Recomendación</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="curso in cursosOrdenados"
                                        :key="curso.curso.id"
                                        :class="{ 'table-light': curso.matriculado }"
                                        v-show="((curso.llevable || curso.matriculado) && !mostrar_especiales) || mostrar_especiales">
                                        <td>
                                            <span class="badge bg-success" v-if="curso.matriculado"><i class="psi-quill-3"></i> Matriculado</span>
                                            <span class="badge bg-secondary" v-else-if="curso.llevable">Disponible</span>
                                            <span class="badge bg-light text-dark" v-else>No disponible</span>
                                        </td>
                                        <td class="text-nowrap">
                                            <div class="d-flex">
                                                <div class="flex-grow-1">
                                                    <div class="fw-bold">@{{ curso.curso.nombre }}</div>
                                                </div>
                                                <div class="flex-shrink-0 d-flex align-items-center">
                                                    <div class="badge bg-info">
                                                        @{{ curso.curso.ciclo.romano }} -
                                                        @{{ curso.curso.numero_creditos }} -
                                                        @{{ curso.curso.tipo }}
                                                    </div>
                                                </div>
                                            </div>
                                            <small class="text-muted">@{{ curso.curso.curricula }} @{{ curso.curso.codigo }}</small>
                                        </td>
                                        <td class="text-center">@{{ curso.veces }}</td>
                                        <td>
                                            <span class="badge" :class="prioridadBadge(curso)">
                                                @{{ prioridadEtiqueta(curso) }}
                                            </span>
                                            <small class="text-muted d-block">Puntaje @{{ prioridadScore(curso) }}</small>
                                        </td>
                                        <td>
                                            <span class="fst-italic">@{{ recomendacion(curso) }}</span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="col-12 text-center" v-show="cargando">
                            <div class="spinner-grow" style="width: 6rem; height: 6rem;" role="status">
                                <span class="visually-hidden">Cargando...</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        document.getElementById("root").classList.add('class', 'sb--pinned');
    </script>
    <script src='{{ asset('js/plugins/lodash.js') }}'></script>
    <script>
        const { createApp } = Vue;

        createApp({
            data() {
                return {
                    cargando: false,
                    cursos: [],
                    mostrar_especiales: false,
                    // Set predefinido de recomendaciones (hardcoded)
                    recomendaciones: {
                        riesgo_academico:
                            'Conviene llevarlo cuanto antes: ya se ha cursado varias veces y recuperarlo ayuda a salir del riesgo académico.',
                        desaprobado_obligatorio:
                            'Debería matricularlo primero: es obligatorio y lo desaprobó antes; dejarlo pendiente atrasa el avance de la malla.',
                        desaprobado:
                            'Se recomienda recuperarlo este semestre, antes de sumar cursos nuevos de ciclos superiores.',
                        obligatorio_ciclo_bajo:
                            'Priorícelo en su carga: es obligatorio y de un ciclo temprano; matricularlo primero ordena mejor el avance.',
                        ciclo_inicial:
                            'Conviene llevarlo ahora: corresponde a un ciclo bajo pendiente y completarlo evita trabas más adelante.',
                        obligatorio:
                            'Inclúyalo en la carga preferente: al ser obligatorio sostiene el avance regular de la malla.',
                        electivo:
                            'Puede llevarlo para completar créditos cuando ya tenga cubiertos los obligatorios y los de menor ciclo.',
                        ciclo_avanzado:
                            'Puede matricularlo si ya aseguró lo pendiente de ciclos anteriores y aún tiene cupo de créditos.',
                        ciclo_intermedio:
                            'Conviene llevarlo después de los cursos de menor ciclo y los obligatorios más urgentes.',
                        general:
                            'Puede matricularlo según su malla y el cupo de créditos, priorizando siempre lo de menor ciclo.',
                    },
                };
            },
            mounted() {
                this.obtenerCursos();
            },
            methods: {
                obtenerCursos() {
                    this.cargando = true;
                    axios.get(document.getElementById('ruta_obten_cursos').value).then(({ data }) => {
                        this.cursos = data.cursos;
                        this.cargando = false;
                    }).catch(({ response }) => {
                        Swal.fire('No permitido', (response && response.data && response.data.mensaje) || 'No se pudo cargar', 'error');
                        this.cargando = false;
                    });
                },
                // A menor ciclo → mayor prioridad; tipo O → prioridad sube
                prioridadScore(curso) {
                    const ciclo = parseInt(curso.curso.ciclo.valor, 10) || 12;
                    let score = (13 - ciclo) * 10; // ciclo 1 ≈ 120, ciclo 10 ≈ 30
                    if (curso.curso.tipo === 'O') {
                        score += 25;
                    }
                    return score;
                },
                prioridadEtiqueta(curso) {
                    const score = this.prioridadScore(curso);
                    if (score >= 120) return 'Muy alta';
                    if (score >= 95) return 'Alta';
                    if (score >= 70) return 'Media';
                    if (score >= 45) return 'Baja';
                    return 'Muy baja';
                },
                prioridadBadge(curso) {
                    const score = this.prioridadScore(curso);
                    if (score >= 120) return 'bg-danger';
                    if (score >= 95) return 'bg-warning text-dark';
                    if (score >= 70) return 'bg-info';
                    if (score >= 45) return 'bg-secondary';
                    return 'bg-light text-dark';
                },
                recomendacion(curso) {
                    const ciclo = parseInt(curso.curso.ciclo.valor, 10) || 12;
                    const tipo = curso.curso.tipo;
                    const veces = parseInt(curso.veces, 10) || 1;
                    const r = this.recomendaciones;

                    if (veces >= 3) {
                        return r.riesgo_academico;
                    }
                    if (veces >= 2 && tipo === 'O') {
                        return r.desaprobado_obligatorio;
                    }
                    if (veces >= 2) {
                        return r.desaprobado;
                    }
                    if (tipo === 'O' && ciclo <= 3) {
                        return r.obligatorio_ciclo_bajo;
                    }
                    if (ciclo <= 2) {
                        return r.ciclo_inicial;
                    }
                    if (tipo === 'O') {
                        return r.obligatorio;
                    }
                    if (tipo === 'E') {
                        return r.electivo;
                    }
                    if (ciclo >= 7) {
                        return r.ciclo_avanzado;
                    }
                    if (ciclo >= 5) {
                        return r.ciclo_intermedio;
                    }
                    return r.general;
                },
            },
            computed: {
                cursosOrdenados() {
                    return _.orderBy(this.cursos, [(c) => this.prioridadScore(c)], ['desc']);
                },
                cursosVisibles() {
                    return this.cursosOrdenados.filter((curso) => {
                        return ((curso.llevable || curso.matriculado) && !this.mostrar_especiales) || this.mostrar_especiales;
                    });
                },
            },
        }).mount('#app');
    </script>
@endsection
