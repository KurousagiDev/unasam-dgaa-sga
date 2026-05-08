@extends('layouts.nifty3.app')
{{-- TEMPORAL_MATRICULA_ESPECIAL: vista temporal dedicada --}}
@section('pagetitle', 'Matrícula especial - ' . $alumno->NombreCompleto)

@section('title')
    <div class="d-md-flex">
        <div class="me-auto">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="#">Alumno</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('alumno.show', $alumno) }}">{{ $alumno->NombreCompleto }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><a href="{{ route('alumno.matricula_especial.create', $alumno) }}">Matrícula especial</a></li>
                </ol>
            </nav>
            <h1 class="page-title mb-0 mt-2">Matrícula especial <small>{{$alumno->codigo}} • {{$alumno->NombreCompleto}} • {{$alumno->Curricula}} </small></h1>
            <p class="lead">Seleccione uno de los cursos habilitados para este proceso temporal.</p>
        </div>
    </div>
@endsection

@section('content')
    <div class="row" id="app">
        <input type="hidden" id="ruta_obten_cursos"
               value="{{ route('api.alumno.matricula_especial.create', [$alumno, 'semestre' => $semestre]) }}">
        <input type="hidden" id="ruta_api_matricula_store"
               value="{{ route('api.alumno.matricula_especial.store', [$alumno, 'semestre' => $semestre]) }}">

        <div class="col-12">
            <div class="card" disabled>
                <div class="card-body">
                    <h5 class="card-title">Cursos habilitados</h5>
                    <div class="row g-3">
                        <div class="col-12 d-flex flex-wrap justify-content-center justify-content-sm-start align-items-center gap-3">
                            <div class="flex-grow-1 text-xxl-end">
                                <h3 class="fw-bold"><span class="fw-lighter"> Matriculado en </span>@{{ creditosMatriculados }} <span class="fw-lighter">crédito(s)</span></h3>
                                <h5><span class="fw-bold">@{{ horasMatriculadas }}</span><span class="fw-lighter"> horas</span></h5>
                            </div>
                        </div>
                        <div class="col-12 table-responsive" v-show="!cargando">
                            <table id="matricula" class="table table-sm table-hover">
                                <thead>
                                    <tr>
                                        <th>Estado</th>
                                        <th width="45%">Curso</th>
                                        <th>Vez</th>
                                        <th>Grupos</th>
                                        <th>Control</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-for="curso in cursos">
                                        @include('app.alumno.matricula.create.table_cursos_disponibles_nifty_especial')
                                    </template>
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
        document.getElementById("sidebar_button").style.display = "inline-flex";
    </script>

    <script src='{{ asset('js/plugins/lodash.js') }}'></script>
    <script>
        const { createApp } = Vue

        createApp({
            data() {
                return {
                    cargando: false,
                    loading: false,
                    cursos: [],
                    promedios: {
                        creditos_posibles: 0
                    }
                }
            },
            mounted() {
                this.obtenerCursos();
            },
            methods: {
                obtenerCursos() {
                    this.cargando = true;
                    axios.get(document.getElementById("ruta_obten_cursos").value).then(({ data }) => {
                        this.cursos = data.cursos;
                        this.promedios = data.promedios;
                        this.$nextTick(() => {
                            const tooltipTriggerList = [...document.querySelectorAll('[data-bs-toggle="tooltip"]')];
                            tooltipTriggerList.map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));
                        });
                        this.cargando = false;
                    }).catch(({ response }) => {
                        Swal.fire('No permitido', response.data.mensaje || response.data.message, 'error');
                        this.cargando = false;
                    });
                },
                agregaMatricula(curso) {
                    this.loading = true;
                    axios.post(document.getElementById('ruta_api_matricula_store').value, {
                        curso: curso.curso.codigo,
                        escuela: curso.curso.escuela_id,
                        seccion: curso.rendimiento.seccion,
                        curricula: curso.curso.curricula,
                        veces: curso.veces,
                        mostrar: true,
                        sin_restricciones_horario: false,
                        sin_restricciones_capacidad: false
                    }).then(({ data }) => {
                        this.loading = false;
                        curso.matriculado = true;
                        curso.rendimiento = data.rendimiento;
                        curso.modificable = data.rendimiento.modificable;
                        Swal.fire('Completado', 'Agregado', 'success');
                    }).catch(({ response }) => {
                        this.loading = false;
                        Swal.fire('Error', response.data.message || 'No se pudo agregar', 'error');
                    });
                },
                quitarMatricula(curso) {
                    this.loading = true;
                    axios.delete('./matricula/' + curso.rendimiento.id).then(() => {
                        this.loading = false;
                        curso.matriculado = 0;
                    }).catch(({ response }) => {
                        this.loading = false;
                        Swal.fire('Error', response.data.message || 'No se pudo eliminar', 'error');
                    });
                }
            },
            computed: {
                creditosMatriculados() {
                    return _.sumBy(this.cursos, function(curso) {
                        if (curso.matriculado == 1) {
                            return parseInt(curso.curso.numero_creditos);
                        }
                        return 0;
                    });
                },
                horasMatriculadas() {
                    return _.sumBy(this.cursos, function(curso) {
                        if (curso.matriculado == 1) {
                            return parseInt(curso.curso.horas_teoria) + parseInt(curso.curso.horas_practica);
                        }
                        return 0;
                    });
                }
            }
        }).mount("#content")
    </script>
@endsection

@section('sidebar')
    <aside class="sidebar">
        <div class="sidebar__inner scrollable-content">
            <div class="sidebar__wrap">
                <nav>
                    <div class="nav nav-callout nav-fill flex-nowrap" id="nav-tab" role="tablist">
                        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#nav-chat" type="button" role="tab" aria-controls="nav-chat"
                                aria-selected="true">
                            <i class="d-block pli-information fs-3 mb-2"></i>
                            <span>Resumen</span>
                        </button>
                    </div>
                </nav>
            </div>
            <div class="tab-content sidebar__wrap" id="nav-tabContent">
                <div id="nav-chat" class="tab-pane fade py-4 show active" role="tabpanel" aria-labelledby="nav-chat-tab">
                    <div class="row">
                        <div class="col-12">
                            <div class="card border-1 border-light mb-3 mb-xl-3 shadow-none">
                                <div class="card-body py-3 d-flex align-items-stretch">
                                    <div class="d-flex align-items-center justify-content-center flex-shrink-0 rounded-start text-{{ $resumen_academico->color }}">
                                        <i class="pli-text-highlight-color fs-1"></i>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h5 class="h2 mb-0">{{ $resumen_academico->condicion_academica }}</h5>
                                        <p class="mb-0">Condición académica</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="card border-1 border-light mb-3 mb-xl-3 shadow-none">
                                <div class="card-body py-3 d-flex align-items-stretch">
                                    <div class="d-flex align-items-center justify-content-center flex-shrink-0 rounded-start text-pink">
                                        <i class="pli-upward fs-1"></i>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h5 class="h2 mb-0">{{ $resumen_academico->creditos_posibles }}</h5>
                                        <p class="mb-0">Créditos máximos posibles</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="card border-1 border-light mb-3 mb-xl-3 shadow-none">
                                <div class="card-body py-3 d-flex align-items-stretch">
                                    <div class="d-flex align-items-center justify-content-center flex-shrink-0 rounded-start text-info">
                                        <i class="pli-numbering-list fs-1"></i>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h5 class="h2 mb-0">
                                            {{ $ciclo_maximo ? $ciclo_maximo->nombre : '?' }}
                                        </h5>
                                        <p class="mb-0">Ciclo máximo posible</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="card border-1 border-light mb-3 mb-xl-3 shadow-none">
                                <div class="card-body py-3 d-flex align-items-stretch">
                                    <div class="d-flex align-items-center justify-content-center flex-shrink-0 rounded-start text-purple">
                                        <i class="pli-spell-check-abc fs-1"></i>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h5 class="h2 mb-0">{{ $resumen_academico->semestre_anterior }}</h5>
                                        <p class="mb-0">Último semestre regular</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="card border-1 border-light mb-3 mb-xl-3">
                                <div class="card-body py-3 d-flex align-items-stretch">
                                    <div class="d-flex align-items-center justify-content-center flex-shrink-0 rounded-start text-warning">
                                        <i class="pli-chimney fs-1"></i>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h5 class="h2 mb-0">{{ $resumen_academico->aprobados_anterior }} de {{ $resumen_academico->creditos_anterior }}</h5>
                                        <p class="mb-0">Créditos aprobados</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="card border-1 border-light mb-3 mb-xl-3">
                                <div class="card-body py-3 d-flex align-items-stretch">
                                    <div class="d-flex align-items-center justify-content-center flex-shrink-0 rounded-start text-blue">
                                        <i class="pli-calculator-2 fs-1"></i>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h5 class="h2 mb-0">{{ $resumen_academico->ponderado_anterior }}</h5>
                                        <p class="mb-0">Promedio ponderado</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </aside>
@endsection
