@extends('layouts.nifty3.app')
@section('pagetitle', 'Matrícula - ' . $alumno->NombreCompleto)

{{-- Cabecera --}}
@section('title')
    <div class="d-md-flex">
        <div class="me-auto">
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="#">Alumno</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('alumno.show', $alumno) }}">{{ $alumno->NombreCompleto }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><a href="{{ route('alumno.matricula.index', $alumno) }}">Matrícula</a></li>
                </ol>
            </nav>
            <!-- END : Breadcrumb -->
            <h1 class="page-title mb-0 mt-2">Matrícula <small>{{$alumno->codigo}} • {{$alumno->NombreCompleto}} • {{$alumno->Curricula}} </small></h1>
            <p class="lead">
                Registre sus cursos en el proceso de matrícula.
            </p>
        </div>
    </div>
@endsection


{{-- Contenido --}}
@section('content')
    <div class="row" id="app">
        <input type="hidden" id="ruta_actualizar_curriculas" value="{{ route('api.alumno.actualizar_curricula', [$alumno, 'semestre' => $semestre]) }}">
        <input type="hidden" id="ruta_forzar_regular" value="{{ route('api.alumno.forzar_regular', [$alumno]) }}">
        <input type="hidden" id="ruta_no_forzar_regular" value="{{ route('api.alumno.no_forzar_regular', [$alumno]) }}">
        <input type="hidden" id="ruta_obten_cursos"
               value="{{ route('api.alumno.matricula.create', [$alumno, 'semestre' => $semestre]) }}">
        <input type="hidden" id="ruta_api_matricula_store"
               value="{{ route('api.alumno.matricula.store', [$alumno, 'semestre' => $semestre]) }}">
        <div class="col-12">
            <div class="card" disabled>
                <div class="card-body">
                    <h5 class="card-title">Cursos</h5>
                    <div class="alert alert-light">
                        <p>
                            A continuación se muestran los cursos a los que puede matricularse. Recuerde que según el
                            <a href="/res/cronogramas/directiva_{{ $semestre }}.pdf" target="_blank">
                                PROTOCOLO DE LA GESTIÓN ACADÉMICA OPERATIVA PARA EL DESARROLLO DEL SEMESTRE ACADEMICO {{ $semestre }}
                            </a>
                            debe priorizar aquellos cursos que ha desaprobado antes y los de menor ciclo. No se permiten matrículas con cruces de horario por ningún
                            motivo, ni matrículas sobre la capacidad declarada de los grupos y secciones programadas, en caso el SGA detecte estas inconsistencias,
                            se
                            procederá al retiro automático de su matrícula, comenzando por los cursos de mayor ciclo o aquellos que causen más inconsistencias.
                        </p>
                        <p class="mb-0">
                            Si no puede ver un curso que quiere llevar, puede consultar los motivos haciendo click sobre el botón <span class="fw-bold">Ver
                                todos</span>
                            y buscar el curso al que desearía matricularse, el adelanto de cursos no está permitido.
                            Recuerde realizar y registrar el pago de su matrícula a través del módulo de
                            <a href="{{ route('alumno.recibos.create', [$alumno, 'semestre' => $semestre]) }}" target="_blank">registro de recibos.</a>
                            Finalmente, una vez validada su matrícula ningún cambio podrá realizarse sobre ella.
                        </p>
                    </div>
                    <div class="row g-3">
                        <div class="col-12 d-flex flex-wrap justify-content-center justify-content-sm-start align-items-center gap-3">

                            <div class="btn-group table-responsive">
                                @if (user()->can('matricular_sin_restricciones', $alumno))
                                    <button class="btn text-nowrap" @click="sin_restricciones_horario = !sin_restricciones_horario"
                                            :class="!sin_restricciones_horario ? 'btn-outline-light' : 'btn-info'"
                                            data-bs-original-title="No revisar cruces de horario" data-bs-toggle="tooltip">
                                        <i class="pli-calendar-clock d-block fs-3 mb-2"></i> No revisar cruces
                                    </button>
                                    <button class="btn text-nowrap" @click="sin_restricciones_capacidad = !sin_restricciones_capacidad"
                                            :class="!sin_restricciones_capacidad ? 'btn-outline-light' : 'btn-info'"
                                            data-bs-original-title="No revisar capacidad" data-bs-toggle="tooltip">
                                        <i class="pli-full-view d-block fs-3 mb-2"></i> No revisar cupos
                                    </button>
                                    <button class="btn text-nowrap" @click="matricula_excepcional = !matricula_excepcional"
                                            :class="!matricula_excepcional ? 'btn-outline-light' : 'btn-info'"
                                            data-bs-original-title="Matricula excepcional" data-bs-toggle="tooltip">
                                        <i class="pli-add d-block fs-3 mb-2"></i> Excepcional
                                    </button>
                                @endif
                                @if (user()->can('ver_todos_cursos_en_matricula', $alumno))
                                    <button class="btn text-nowrap" @click="mostrar_especiales = !mostrar_especiales"
                                            :class="!mostrar_especiales ? 'btn-outline-light' : 'btn-info'"
                                            data-bs-toggle="tooltip" data-bs-original-title="Mostrar todos los cursos">
                                        <i class="pli-numbering-list d-block fs-3 mb-2"></i> Ver todos
                                    </button>
                                @endif
                            </div>

                            @if (user()->can('matricular_sin_restricciones', $alumno))
                                <div class="btn-group table-responsive">
                                    <a class="btn btn-outline-light text-nowrap" href="{{ route('alumno.estado.edit', [$alumno->getId(), $estado_alumno->id]) }}"
                                       data-bs-original-title="Modificar el estado del alumno" data-bs-toggle="tooltip">
                                        <i class="pli-profile d-block fs-3 mb-2"></i> Modificar estado
                                    </a>
                                    @if (user()->can('ver_matriculas_eliminadas', $alumno))
                                        <a class="btn btn-outline-light text-nowrap" href="{{ route('alumno.matricula.eliminadas', $alumno) }}"
                                           data-bs-toggle="tooltip" data-bs-original-title="Ver matrículas eliminadas" target="_blank">
                                            <i class="pli-close d-block fs-3 mb-2"></i> Ver eliminadas
                                        </a>
                                    @endif
                                    <button class="btn text-nowrap" @click="convalidar" :disabled="convalidando"
                                        :class="!convalidando ? 'btn-outline-light' : 'btn-info'"
                                        data-bs-original-title="Actualizar currícula a la activa actualmente" data-bs-toggle="tooltip">
                                        <i class="pli-arrow-squiggly d-block fs-3 mb-2"></i>
                                        Actualizar currícula
                                    </button>
                                    @if($alumno->forzar_regular)
                                    <button class="btn text-nowrap" @click="no_forzar_regular" :disabled="forzando"
                                        :class="!forzando ? 'btn-outline-light' : 'btn-info'"
                                        data-bs-original-title="No forzar regular" data-bs-toggle="tooltip">
                                        <i class="pli-sea-dog d-block fs-3 mb-2"></i>
                                        Dejar de forzar regularidad
                                    </button>
                                    @else
                                    <button class="btn text-nowrap" @click="forzar_regular" :disabled="forzando"
                                        :class="!forzando ? 'btn-outline-light' : 'btn-info'"
                                        data-bs-original-title="Forzar regular" data-bs-toggle="tooltip">
                                        <i class="pli-starfish d-block fs-3 mb-2"></i>
                                        Forzar regularidad
                                    </button>
                                    @endif
                                </div>
                            @endif
                            <div class="flex-grow-1 text-xxl-end">
                                <h3 class="fw-bold"><span class="fw-lighter"> Matriculado en </span>@{{ creditosMatriculados }} <span
                                          class="fw-lighter">crédito(s)</span></h3>
                                <h5><span class="fw-bold">@{{ horasMatriculadas }}</span> 
                                    <span class="fw-lighter"> horas</span></h5>
                            </div>
                        </div>
                        <div class="col-12 table-responsive" v-show="!cargando">
                            <table id="matricula" class="table table-sm table-hover">
                                <thead>
                                    <tr>
                                        <th>Estado</th>
                                        <th width="40%">Curso</th>
                                        <th>Vez</th>
                                        <th>Grupos</th>
                                        <th>Control</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-for="curso in cursos">
                                        @include('app.alumno.matricula.create.table_cursos_disponibles_nifty')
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
        const {
            createApp
        } = Vue

        createApp({
            data() {
                return {
                    cargando: false,
                    convalidando: false,
                    forzando: false,
                    loading: false,
                    cursos: [],
                    mostrar_especiales: false,
                    sin_restricciones_horario: false,
                    sin_restricciones_capacidad: false,
                    matricula_excepcional: false,
                    convalidando: false,
                    promedios: {
                        ponderado_general: 0,
                        ponderado_anterior: 0,
                        aprobados_anterior: 0,
                        creditos_anterior: 0,
                        pago: 0,
                        semestre_anterior: 0,
                        condicion_academica: 'Irregular',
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
                    axios.get(document.getElementById("ruta_obten_cursos").value).then(({
                        data
                    }) => {
                        this.cursos = data.cursos;
                        this.promedios = data.promedios;
                        this.$nextTick(() => {
                            const tooltipTriggerList = [...document.querySelectorAll('[data-bs-toggle="tooltip"]')];
                            const tooltipList = tooltipTriggerList.map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));
                        });
                        this.cargando = false;
                    }).catch(({
                        response
                    }) => {
                        Swal.fire('No permitido', response.data.mensaje, 'error');
                        this.cargando = false;
                    });
                },
                agregaMatricula(curso) {
                    @if (!user()->administrador())
                        if (this.creditosMatriculados + parseInt(curso.curso.numero_creditos) > this.promedios.creditos_posibles) {
                            Swal.fire('Error', 'No puede matricularse a mas de ' + this.promedios.creditos_posibles + ' créditos', 'error');
                            return;
                        }
                    @endif

                    this.loading = true;
                    axios.post(document.getElementById('ruta_api_matricula_store').value, {
                        curso: curso.curso.codigo,
                        escuela: curso.curso.escuela_id,
                        seccion: curso.rendimiento.seccion,
                        curricula: curso.curso.curricula,
                        veces: curso.veces,
                        mostrar: curso.llevable,
                        sin_restricciones_horario: this.sin_restricciones_horario,
                        sin_restricciones_capacidad: this.sin_restricciones_capacidad
                    }).then(({
                        data
                    }) => {
                        this.loading = false;
                        curso.matriculado = true;
                        curso.rendimiento = data.rendimiento;
                        curso.modificable = data.rendimiento.modificable;
                        Swal.fire('Completado', 'Agregado', 'success');
                    }).catch(({
                        response
                    }) => {
                        this.loading = false;
                        Swal.fire('Error', response.data.message || 'No se pudo agregar', 'error');
                    });
                },
                quitarMatricula: function(curso) {
                    this.loading = true;
                    axios.delete('./' + curso.rendimiento.id).then(({
                        data
                    }) => {
                        this.loading = false;
                        curso.matriculado = 0;
                    }).catch(({
                        response
                    }) => {
                        this.loading = false;
                        Swal.fire('Error', response.data.message || 'No se pudo eliminar', 'error');
                    });
                },
                convalidar: function() {
                    this.cargando = true;
                    this.convalidando = true;

                    axios.post(document.getElementById('ruta_actualizar_curriculas').value).then(({
                        data
                    }) => {
                        this.obtenerCursos();
                        this.convalidando = false;
                        this.cargando = false;
                    }).catch(({
                        response
                    }) => {
                        this.cargando = false;
                        this.convalidando = false;
                        Swal.fire('No permitido', response.data.mensaje, 'error');
                    });
                },
                forzar_regular: function() {
                    this.cargando = true;
                    this.forzando = true;

                    axios.post(document.getElementById('ruta_forzar_regular').value).then(({
                        data
                    }) => {
                        this.obtenerCursos();
                        this.cargando = false;
                        this.forzando = false;
                        // Reload window
                        window.location.reload();
                    }).catch(({
                        response
                    }) => {
                        this.cargando = false;
                        this.forzando = false;
                        Swal.fire('No permitido', response.data.mensaje, 'error');
                    });
                },
                no_forzar_regular: function() {
                    this.cargando = true;
                    this.forzando = true;

                    axios.post(document.getElementById('ruta_no_forzar_regular').value).then(({
                        data
                    }) => {
                        this.obtenerCursos();
                        this.cargando = false;
                        this.forzando = false;
                        // Reload window
                        window.location.reload();

                    }).catch(({
                        response
                    }) => {
                        this.cargando = false;
                        this.forzando = false;
                        Swal.fire('No permitido', response.data.mensaje, 'error');
                    });
                }
            },
            computed: {
                cursosMatriculados() {
                    return _.countBy(this.cursos, function(curso) {
                        return curso.matriculado == 1;
                    }).true == 2;
                },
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
                },
                ciclo_maximo_romano() {
                    // return this.romanize(this.ciclo_maximo);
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

                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#nav-reports" type="button" role="tab" aria-controls="nav-reports"
                                aria-selected="false">
                            <i class="d-block pli-bar-chart-2 fs-3 mb-2"></i>
                            <span>Reportes</span>
                        </button>

                        <!--button class="nav-link" data-bs-toggle="tab" data-bs-target="#nav-settings" type="button" role="tab"
                                                                                                aria-controls="nav-settings"
                                                                                                aria-selected="false">
                                                                                            <i class="d-block pli-professor fs-3 mb-2"></i>
                                                                                            <span>Validación</span>
                                                                                        </!--button-->
                    </div>
                </nav>
            </div>
            <div class="tab-content sidebar__wrap" id="nav-tabContent">

                <!-- Chat tab Content -->
                <div id="nav-chat" class="tab-pane fade py-4 show active" role="tabpanel" aria-labelledby="nav-chat-tab">

                    <!-- Family list group -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card border-1 border-light mb-3 mb-xl-3 shadow-none">
                                <div class="card-body py-3 d-flex align-items-stretch">
                                    <div
                                         class="d-flex align-items-center justify-content-center flex-shrink-0 rounded-start text-{{ $resumen_academico->color }}">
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
                <!-- End - Chat tab content -->

                <!-- Reports tab content -->
                <div id="nav-reports" class="tab-pane fade py-4" role="tabpanel" aria-labelledby="nav-reports-tab">

                    <!-- Billing and Resports -->

                    <h5 class="px-3">Documentos</h5>
                    <div class="list-group list-group-borderless">
                        <a href="{{ route('alumno.rci.show', [$alumno]) }}" class="list-group-item list-group-item-action d-flex align-items-start mb-3">
                            <div class="flex-shrink-0">
                                <div class="img-sm bg-teal ratio ratio-1x1 text-white rounded-circle m-1 p-4">
                                    <div class="d-flex align-items-center justify-content-center psi-diploma-2 fs-2"></div>
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <div class="h6 d-block mb-2 text-decoration-none">RCI</div>
                                <div class="badge bg-light text-dark">Record Curricular Integral</div>
                            </div>
                        </a>
                        <a href="{{ route('alumno.matricula.show', [$alumno, $semestre]) }}"
                           class="list-group-item list-group-item-action d-flex align-items-start mb-3">
                            <div class="flex-shrink-0">
                                <div class="img-sm bg-blue ratio ratio-1x1 text-white rounded-circle m-1 p-4">
                                    <div class="d-flex align-items-center justify-content-center psi-id-card fs-2"></div>
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <div class="h6 d-block mb-2 text-decoration-none">Ficha de matrícula</div>
                                <div class="badge bg-light text-dark">Cursos matriculados</div>
                            </div>
                        </a>

                        <a href="{{ route('alumno.horario.show', [$alumno, $semestre]) }}"
                           class="list-group-item list-group-item-action d-flex align-items-start mb-3">
                            <div class="flex-shrink-0">
                                <div class="img-sm bg-purple ratio ratio-1x1 text-white rounded-circle m-1 p-4">
                                    <div class="d-flex align-items-center justify-content-center psi-calendar-3 fs-2"></div>
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <div class="h6 d-block mb-2 text-decoration-none">Horario personalizado</div>
                                <div class="badge bg-light text-dark">Ver cruces de horarios</div>
                            </div>
                        </a>

                        <a href="{{ route('alumno.consolidado_notas.show', [$alumno, $semestre]) }}"
                           class="list-group-item list-group-item-action d-flex align-items-start mb-3">
                            <div class="flex-shrink-0">
                                <div class="img-sm bg-danger ratio ratio-1x1 text-white rounded-circle m-1 p-4">
                                    <div class="d-flex align-items-center justify-content-center psi-open-book fs-2"></div>
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <div class="h6 d-block mb-2 text-decoration-none">Consolidado histórico</div>
                                <div class="badge bg-light text-dark">Historial de matrículas</div>
                            </div>
                        </a>
                        <a href="{{ route('alumno.cursos_faltantes.show', [$alumno, $semestre]) }}"
                           class="list-group-item list-group-item-action d-flex align-items-start mb-3">
                            <div class="flex-shrink-0">
                                <div class="img-sm bg-warning ratio ratio-1x1 text-white rounded-circle m-1 p-4">
                                    <div class="d-flex align-items-center justify-content-center psi-letter-sent fs-2"></div>
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <div class="h6 d-block mb-2 text-decoration-none">Cursos faltantes</div>
                                <div class="badge bg-light text-dark">Habilitados y no habilitados</div>
                            </div>
                        </a>
                    </div>
                </div>
                <!-- End - Reports tab content -->

                <!-- Settings content -->
                <div id="nav-settings" class="tab-pane fade py-4" role="tabpanel" aria-labelledby="nav-settings-tab">


                </div>
            </div>
        </div>
    </aside>
@endsection
