@extends('layouts.nifty3.app')
@section('pagetitle', 'Busqueda transferencia Barranca')

@section('title')
    <div class="d-md-flex">
        <div class="me-auto">
            <h1 class="page-title mb-0 mt-2">Transferencia Barranca</h1>
            <p class="lead">Busca al alumno en Barranca y luego ejecuta la transferencia hacia Produccion.</p>
        </div>
    </div>
@endsection

@section('content')
    <div class="row g-3" id="app">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Busqueda de alumno en Barranca</h5>
                    <div class="row g-3 align-items-end">
                        <div class="col-12 col-md-4">
                            <label class="form-label fw-bold">Codigo alumno Barranca</label>
                            <input v-model="alumnoBarranca" type="text" class="form-control" :disabled="cargando || ejecutando">
                        </div>
                        <div class="col-12 col-md-8 d-flex gap-2">
                            <button class="btn btn-outline-primary" :disabled="cargando || ejecutando || !alumnoBarranca" @click="cargarPrevision">
                                <span v-if="cargando" class="spinner-border spinner-border-sm me-1"></span>
                                Previsualizar
                            </button>
                            <button class="btn btn-success" :disabled="ejecutando || !prevision.encontrado_barranca" @click="ejecutarTransferencia">
                                <span v-if="ejecutando" class="spinner-border spinner-border-sm me-1"></span>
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
                    <h5 class="card-title">Resultado de prevision</h5>
                    <div v-if="!prevision.encontrado_barranca" class="alert alert-warning mb-0">
                        No se encontro al alumno en Barranca.
                    </div>
                    <div v-else>
                        <div class="row g-3 mb-3">
                            <div class="col-12 col-md-3">
                                <div class="alert alert-light border mb-0">
                                    <strong>Alumno Produccion</strong><br>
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
                    alumnoBarranca: '',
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
                    },
                    rutaPrevision: '{{ route('alumno.transferencia_barranca.buscar.prevision') }}',
                    rutaEjecutar: '{{ route('alumno.transferencia_barranca.buscar.ejecutar') }}',
                    csrfToken: '{{ csrf_token() }}',
                };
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
