@extends('layouts.nifty3.app')
@section('pagetitle', 'Convalidación - ' . $alumno->NombreCompleto)

@section('title')
    <div class="d-md-flex">
        <div class="me-auto">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('alumno.show', $alumno) }}">{{ $alumno->NombreCompleto }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Convalidación</li>
                </ol>
            </nav>
            <h1 class="page-title mb-0 mt-2">Convalidación <small>{{ $alumno->codigo }} &bull; {{ $alumno->NombreCompleto }}</small></h1>
            <p class="lead">Previsión de cursos convalidados al cambiar de currícula.</p>
        </div>
    </div>
@endsection

@section('content')
    <div class="row g-3" id="app">
        {{-- Selector de currícula --}}
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Seleccionar currícula destino</h5>
                    <div class="row g-3 align-items-end">
                        <div class="col-12 col-md-4">
                            <label class="form-label">Currícula actual del alumno</label>
                            <input type="text" class="form-control" value="{{ $alumno->Curricula }}" disabled>
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label fw-bold">Currícula destino</label>
                            <select v-model="curriculaSeleccionada" class="form-select" @change="cargarPrevision" :disabled="cargando">
                                @foreach ($curriculas as $curricula)
                                    <option value="{{ $curricula->Curricula }}">
                                        {{ $curricula->Curricula }}{{ $curricula->Vigente ? ' (Vigente)' : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-4 d-flex gap-2 flex-wrap">
                            <a href="{{ route('alumno.rci.show', $alumno) }}" target="_blank"
                               class="btn btn-outline-info flex-grow-1">
                                <i class="pli-diploma-2 me-1"></i>
                                Ver RCI
                            </a>
                            <button class="btn btn-primary flex-grow-1"
                                    :disabled="cargando || ejecutando || curriculaSeleccionada === curriculaActual"
                                    @click="cambiarCurricula">
                                <span v-if="ejecutando" class="spinner-border spinner-border-sm me-1"></span>
                                <i v-else class="pli-arrow-squiggly me-1"></i>
                                Cambiar currícula y convalidar
                            </button>
                            <button class="btn btn-outline-secondary flex-grow-1"
                                    :disabled="cargando || ejecutando"
                                    @click="ejecutarConvalidacion">
                                <span v-if="ejecutando" class="spinner-border spinner-border-sm me-1"></span>
                                <i v-else class="pli-refresh me-1"></i>
                                Ejecutar convalidaciones a currícula actual
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tabla de previsión --}}
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title d-flex align-items-center gap-2">
                        Previsión de convalidación
                        <span v-if="cargando" class="spinner-border spinner-border-sm text-secondary"></span>
                    </h5>
                    <p class="text-muted mb-3">
                        Cursos que serían convalidados al pasar de
                        <strong>{{ $alumno->Curricula }}</strong> a
                        <strong>@{{ curriculaSeleccionada }}</strong>.
                    </p>

                    <div class="row g-3 mb-3">
                        <div class="col-12 col-md-4">
                            <label class="form-label">Filtrar duplicados</label>
                            <select v-model="filtroDuplicados" class="form-select">
                                <option value="todos">Todos</option>
                                <option value="solo_duplicados">Solo duplicados</option>
                                <option value="solo_no_duplicados">Solo no duplicados</option>
                            </select>
                        </div>
                    </div>

                    <div v-if="!cargando && prevision.length === 0" class="alert alert-warning mb-0">
                        No se encontraron cursos con equivalencia para la currícula seleccionada.
                    </div>

                    <div v-if="previsionFiltrada.length > 0" class="table-responsive">
                        <table class="table table-sm table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Curso destino</th>
                                    <th>Curso origen</th>
                                    <th>Semestre origen</th>
                                    <th class="text-center">Promedio</th>
                                    <th class="text-center">Tipo equivalencia</th>
                                    <th class="text-center">Duplicado</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(fila, index) in previsionFiltrada">
                                    <td class="text-center">
                                        @{{ index + 1 }}
                                    </td>
                                    <td>
                                       <span class="fw-bold">@{{ fila.curso_nombre || '—' }}</span> <br>
                                        <code>@{{ fila.curso || '—' }} • @{{ fila.curricula || '—' }}</code>
                                    </td>
                                    <td>
                                        <span class="fw-bold">@{{ fila.curso_nombre1 || '—' }}</span> <br>
                                        <code>@{{ fila.curso_origen1 || '—' }} • @{{ fila.curricula_origen1 || '—' }}</code>
                                        <span v-if="fila.curso_origen2" class="text-muted ms-1">
                                            / <span class="fw-bold">@{{ fila.curso_nombre2 || '—' }}</span> <br>
                                            <code>@{{ fila.curso_origen2 || '—' }} • @{{ fila.curricula_origen2 || '—' }}</code>
                                        </span>
                                    </td>
                                    <td>
                                        @{{ fila.semestre_origen1 || '—' }}
                                        <span v-if="fila.semestre_origen2" class="text-muted ms-1">/ @{{ fila.semestre_origen2 }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span :class="fila.promedio >= 11 ? 'text-success fw-bold' : 'text-danger fw-bold'">
                                            @{{ fila.promedio ?? '—' }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span v-if="fila.tipoequivalencia" class="badge bg-secondary">@{{ fila.tipoequivalencia }}</span>
                                        <span v-else class="text-muted">—</span>
                                    </td>
                                    <td class="text-center">
                                        <span v-if="fila.duplicado" class="badge bg-danger">Sí</span>
                                        <span v-else class="text-muted">No</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <p class="text-muted mt-2 mb-0">
                            Total mostrado: <strong>@{{ previsionFiltrada.length }}</strong> de <strong>@{{ prevision.length }}</strong>
                        </p>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection

@section('js')
    <script>
        document.getElementById("root").classList.add('class', 'sb--pinned');
        document.getElementById("sidebar_button").style.display = "inline-flex";
    </script>

    <script>
        const { createApp } = Vue;

        createApp({
            data() {
                return {
                    curriculaActual: '{{ $alumno->Curricula }}',
                    curriculaSeleccionada: '{{ $alumno->Curricula }}',
                    prevision: [],
                    filtroDuplicados: 'todos',
                    cargando: false,
                    ejecutando: false,
                    rutaPrevision: '{{ route('alumno.convalidar.prevision', $alumno) }}',
                    rutaCambiarCurricula: '{{ route('alumno.convalidar.cambiar_curricula', $alumno) }}',
                    rutaEjecutar: '{{ route('alumno.convalidar.ejecutar', $alumno) }}',
                    csrfToken: '{{ csrf_token() }}',
                };
            },
            mounted() {
                
                $("#root").removeClass("sb--pinned");
                this.cargarPrevision();
            },
            methods: {
                cargarPrevision() {
                    this.cargando = true;
                    this.prevision = [];
                    axios.get(this.rutaPrevision, {
                        params: { curricula: this.curriculaSeleccionada }
                    }).then(({ data }) => {
                        this.prevision = data;
                    }).catch(({ response }) => {
                        Swal.fire('Error', response?.data?.message || 'No se pudo cargar la previsión.', 'error');
                    }).finally(() => {
                        this.cargando = false;
                    });
                },
                cambiarCurricula() {
                    Swal.fire({
                        title: '¿Cambiar currícula?',
                        html: `Se cambiará la currícula del alumno de <strong>${this.curriculaActual}</strong> a <strong>${this.curriculaSeleccionada}</strong> y se ejecutarán las convalidaciones.`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Sí, cambiar',
                        cancelButtonText: 'Cancelar',
                    }).then((result) => {
                        if (!result.isConfirmed) return;
                        this.ejecutando = true;
                        axios.post(this.rutaCambiarCurricula, {
                            curricula: this.curriculaSeleccionada,
                            _token: this.csrfToken,
                        }).then(({ data }) => {
                            this.curriculaActual = this.curriculaSeleccionada;
                            Swal.fire('Completado', data.message, 'success');
                            this.cargarPrevision();
                        }).catch(({ response }) => {
                            Swal.fire('Error', response?.data?.message || 'No se pudo cambiar la currícula.', 'error');
                        }).finally(() => {
                            this.ejecutando = false;
                        });
                    });
                },
                ejecutarConvalidacion() {
                    Swal.fire({
                        title: '¿Ejecutar convalidaciones?',
                        html: `Se ejecutarán las convalidaciones sobre la currícula actual <strong>${this.curriculaActual}</strong> del alumno.`,
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: 'Sí, ejecutar',
                        cancelButtonText: 'Cancelar',
                    }).then((result) => {
                        if (!result.isConfirmed) return;
                        this.ejecutando = true;
                        axios.post(this.rutaEjecutar, {
                            _token: this.csrfToken,
                        }).then(({ data }) => {
                            Swal.fire('Completado', data.message, 'success');
                        }).catch(({ response }) => {
                            Swal.fire('Error', response?.data?.message || 'No se pudo ejecutar las convalidaciones.', 'error');
                        }).finally(() => {
                            this.ejecutando = false;
                        });
                    });
                },
            },
            computed: {
                previsionFiltrada() {
                    if (this.filtroDuplicados === 'solo_duplicados') {
                        const cursosSemestresDuplicados = new Set(
                            this.prevision
                                .filter((fila) => !!fila.duplicado)
                                .map((fila) => `${fila.curso || ''}|${fila.semestre || ''}`)
                                .filter((clave) => clave !== '|')
                        );

                        return this.prevision.filter((fila) => {
                            const claveFila = `${fila.curso || ''}|${fila.semestre || ''}`;
                            return !!fila.duplicado || cursosSemestresDuplicados.has(claveFila);
                        });
                    }
                    if (this.filtroDuplicados === 'solo_no_duplicados') {
                        return this.prevision.filter((fila) => !fila.duplicado);
                    }
                    return this.prevision;
                },
            },
        }).mount('#app');
    </script>
@endsection
