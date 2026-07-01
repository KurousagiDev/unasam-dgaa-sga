@extends('layouts.nifty3.app')
@section('pagetitle', 'Transferencia Barranca - ' . $alumno->NombreCompleto)

@section('title')
    <div class="d-md-flex">
        <div class="me-auto">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('alumno.show', $alumno) }}">{{ $alumno->NombreCompleto }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Transferencia Barranca</li>
                </ol>
            </nav>
            <h1 class="page-title mb-0 mt-2">Transferencia Barranca <small>{{ $alumno->codigo }} &bull; {{ $alumno->NombreCompleto }}</small></h1>
            <p class="lead">Previsión y transferencia de Alumno, Curricula, Curso y Rendimiento desde Barranca.</p>
        </div>
    </div>
@endsection

@section('content')
    <div class="row g-3" id="app">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Alumno origen en Barranca</h5>
                    <div class="row g-3 align-items-end">
                        <div class="col-12 col-md-4">
                            <label class="form-label">Alumno en Produccion</label>
                            <input type="text" class="form-control" value="{{ $alumno->alumno }}" disabled>
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label fw-bold">Codigo alumno en Barranca</label>
                            <input v-model="alumnoBarranca" type="text" class="form-control" :disabled="cargando || ejecutando">
                        </div>
                        <div class="col-12 col-md-4 d-flex gap-2">
                            <button class="btn btn-outline-primary flex-grow-1" :disabled="cargando || ejecutando" @click="cargarPrevision">
                                <span v-if="cargando" class="spinner-border spinner-border-sm me-1"></span>
                                <i v-else class="pli-search-people me-1"></i>
                                Previsualizar
                            </button>
                            <button class="btn btn-success flex-grow-1" :disabled="ejecutando || !prevision.encontrado_barranca" @click="ejecutarTransferencia">
                                <span v-if="ejecutando" class="spinner-border spinner-border-sm me-1"></span>
                                <i v-else class="pli-repeat-2 me-1"></i>
                                Ejecutar transferencia
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title d-flex align-items-center gap-2">
                        Resultado de prevision
                        <span v-if="cargando" class="spinner-border spinner-border-sm text-secondary"></span>
                    </h5>

                    <div v-if="!prevision.encontrado_barranca" class="alert alert-warning mb-0">
                        No se encontro el alumno en Barranca.
                    </div>

                    <div v-else>
                        <div class="row g-3 mb-3">
                            <div class="col-12 col-md-3">
                                <div class="alert alert-light border mb-0">
                                    <strong>Alumno en Produccion</strong><br>
                                    <span v-if="prevision.alumno_produccion_existe" class="text-success">Existe</span>
                                    <span v-else class="text-danger">Se insertara</span>
                                </div>
                            </div>
                            <div class="col-12 col-md-3">
                                <div class="alert alert-light border mb-0">
                                    <strong>Curriculas</strong><br>
                                    @{{ prevision.resumen.curriculas_a_insertar }} por insertar
                                </div>
                            </div>
                            <div class="col-12 col-md-3">
                                <div class="alert alert-light border mb-0">
                                    <strong>Cursos</strong><br>
                                    @{{ prevision.resumen.cursos_a_insertar }} por insertar
                                </div>
                            </div>
                            <div class="col-12 col-md-3">
                                <div class="alert alert-light border mb-0">
                                    <strong>Rendimientos</strong><br>
                                    @{{ prevision.resumen.rendimientos_a_insertar }} nuevos / @{{ prevision.resumen.rendimientos_existentes }} existentes
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive" v-if="prevision.detalles && prevision.detalles.length > 0">
                            <table class="table table-sm table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Semestre</th>
                                        <th>Curso</th>
                                        <th>Curricula</th>
                                        <th class="text-center">Promedio</th>
                                        <th class="text-center">Curso</th>
                                        <th class="text-center">Curricula</th>
                                        <th class="text-center">Rendimiento</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="detalle in prevision.detalles">
                                        <td>@{{ detalle.semestre || '-' }}</td>
                                        <td><code>@{{ detalle.curso || '-' }}</code></td>
                                        <td><code>@{{ detalle.curricula || '-' }}</code></td>
                                        <td class="text-center">@{{ detalle.promedio ?? '-' }}</td>
                                        <td class="text-center">
                                            <span v-if="detalle.requiere_curso" class="badge bg-warning text-dark">Crear</span>
                                            <span v-else class="badge bg-secondary">Existe</span>
                                        </td>
                                        <td class="text-center">
                                            <span v-if="detalle.requiere_curricula" class="badge bg-warning text-dark">Crear</span>
                                            <span v-else class="badge bg-secondary">Existe</span>
                                        </td>
                                        <td class="text-center">
                                            <span v-if="detalle.rendimiento_ya_existe" class="badge bg-secondary">Existente</span>
                                            <span v-else class="badge bg-success">Insertar</span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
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
                    alumnoBarranca: '{{ $alumno->alumno }}',
                    cargando: false,
                    ejecutando: false,
                    prevision: {
                        encontrado_barranca: false,
                        alumno_produccion_existe: false,
                        resumen: {
                            curriculas_a_insertar: 0,
                            cursos_a_insertar: 0,
                            rendimientos_a_insertar: 0,
                            rendimientos_existentes: 0,
                        },
                        detalles: [],
                    },
                    rutaPrevision: '{{ route('alumno.transferencia_barranca.prevision', $alumno) }}',
                    rutaEjecutar: '{{ route('alumno.transferencia_barranca.ejecutar', $alumno) }}',
                    csrfToken: '{{ csrf_token() }}',
                };
            },
            mounted() {
                this.cargarPrevision();
            },
            methods: {
                cargarPrevision() {
                    this.cargando = true;
                    axios.get(this.rutaPrevision, {
                        params: { alumno_barranca: this.alumnoBarranca }
                    }).then(({ data }) => {
                        this.prevision = data;
                    }).catch(({ response }) => {
                        Swal.fire('Error', response?.data?.message || 'No se pudo cargar la prevision.', 'error');
                    }).finally(() => {
                        this.cargando = false;
                    });
                },
                ejecutarTransferencia() {
                    Swal.fire({
                        title: '¿Ejecutar transferencia?',
                        html: `Se transferira la informacion del alumno <strong>${this.alumnoBarranca}</strong> desde Barranca hacia Produccion.`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Si, ejecutar',
                        cancelButtonText: 'Cancelar',
                    }).then((result) => {
                        if (!result.isConfirmed) return;
                        this.ejecutando = true;
                        axios.post(this.rutaEjecutar, {
                            alumno_barranca: this.alumnoBarranca,
                            _token: this.csrfToken,
                        }).then(({ data }) => {
                            const r = data.resultado || {};
                            Swal.fire('Completado', `Transferencia realizada. Rendimientos insertados: ${r.rendimientos_insertados || 0}.`, 'success');
                            this.cargarPrevision();
                        }).catch(({ response }) => {
                            Swal.fire('Error', response?.data?.message || 'No se pudo ejecutar la transferencia.', 'error');
                        }).finally(() => {
                            this.ejecutando = false;
                        });
                    });
                },
            },
        }).mount('#app');
    </script>
@endsection
