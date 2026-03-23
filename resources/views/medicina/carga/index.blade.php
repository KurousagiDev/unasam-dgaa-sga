@extends('layouts.nifty4.app')

@section('header')
    <div class="content__wrap py-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent p-0">
                <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none">Inicio</a></li>
                <li class="breadcrumb-item active" aria-current="page">Carga para cátedra compartida</li>
            </ol>
        </nav>
        <h1 class="page-title mb-1 mt-3 display-6 fw-bold">Carga para cátedra compartida</h1>
        <p class="lead">Seleccione departamento académico y semestre.</p>
    </div>
@endsection

@section('content')
    <div class="row" id="app">
        <div class="col-12">
            <div class="card border-secondary mb-2 border">
                <div class="card-header toolbar">
                    <div class="toolbar-start">
                        <h5 class="m-0">Filtros</h5>
                    </div>
                    <div class="toolbar-end">
                        <button type="button" class="btn btn-icon btn-secondary btn-xs" data-bs-toggle="collapse" data-bs-target="#medicina-carga-filtros" aria-expanded="true" aria-controls="medicina-carga-filtros">
                            <i class="psi-min"></i>
                        </button>
                    </div>
                </div>
                <div id="medicina-carga-filtros" class="collapse show">
                    <div class="card-body">
                    <form id="form-filtros" action="{{ route('medicina.carga.index') }}" method="GET" class="mb-2">
                        <div class="row g-2 align-items-end">
                            <div class="col-12 col-md-6 col-lg-3">
                                <label for="departamento" class="form-label">Departamento académico</label>
                                <select name="departamento" id="departamento" class="form-select" onchange="this.form.submit()">
                                    @foreach ($departamentos as $dep)
                                        <option value="{{ $dep->id }}" {{ (string) $dep->id === (string) $departamento ? 'selected' : '' }}>
                                            {{ $dep->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-md-6 col-lg-3">
                                <label for="semestre" class="form-label">Semestre</label>
                                <select name="semestre" id="semestre" class="form-select" onchange="this.form.submit()">
                                    @foreach ($semestres as $s)
                                        <option value="{{ $s->Semestre }}" {{ (string) $s->Semestre === (string) $semestre ? 'selected' : '' }}>
                                            {{ $s->nombre ?? $s->Semestre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-lg-6 text-end d-flex align-items-center justify-content-end gap-1 flex-wrap">
                                <a href="{{ route('medicina.carga.resumen.pdf', ['departamento' => $departamento, 'semestre' => $semestre]) }}" target="_blank" class="btn btn-outline-danger btn-sm" title="Resumen en PDF (todos los cursos)">
                                    <i class="pli-file"></i> Resumen PDF
                                </a>
                                <a href="{{ url('medicina/marcar-cursos') }}?departamento={{ $departamento }}&semestre={{ urlencode($semestre) }}"
                                   class="btn btn-outline-primary btn-sm">
                                    <i class="pli-add"></i> Marcar cursos de cátedra compartida
                                </a>
                            </div>
                        </div>
                    </form>

                    <div class="row g-3">
                        <div class="col-12 col-md-4">
                            <label for="filtro-escuela" class="form-label">Escuela</label>
                            <select id="filtro-escuela" class="form-select" v-model="filtroEscuela">
                                <option value="">Todas las escuelas</option>
                                <option v-for="opt in opcionesEscuelas" :key="opt.value" :value="opt.value">@{{ opt.label }}</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-4">
                            <label for="filtro-buscar" class="form-label">Buscar</label>
                            <input type="text" id="filtro-buscar" class="form-control" v-model="filtroBuscar"
                                   placeholder="Código, nombre...">
                        </div>
                    </div>

                    <div v-if="cursosFiltrados.length === 0" class="alert alert-info mb-0">
                        No hay cursos de cátedra compartida para el departamento y semestre seleccionados.
                    </div>

                    <div v-if="cursosFiltrados.length > 0" class="mt-2 text-muted small">
                        Mostrando @{{ cursosFiltrados.length }} de @{{ cursos.length }} cursos de cátedra compartida
                    </div>
                    </div>
                </div>
            </div>
        </div>
        <template v-if="cursosFiltrados.length > 0">
            <div class="col-12 mb-2" v-for="curso in cursosFiltrados" :key="curso.id || curso.Curso">
                <div class="card border">
                    <div class="card-header toolbar">
                        <div class="toolbar-start">
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <div class="rounded bg-primary text-white px-2 py-1 small fw-bold">@{{ curso.Curso }}</div>
                                <h5 class="m-0 fw-bold">@{{ curso.Nombre }}</h5>
                                <span class="text-muted small"><i class="pli-information"></i> @{{ curso.NumeroCreditos }} Créd.</span>
                                <span class="text-muted small"><i class="pli-book"></i> Ciclo @{{ curso.Ciclo }}</span>
                                <template v-if="(curso.secciones || []).length">
                                    <span class="rounded bg-success bg-opacity-25 text-success px-2 py-1 small fw-semibold border border-success border-opacity-50">
                                        @{{ (curso.secciones || []).length }} sección(es)
                                        <span class="text-body-secondary ms-1">·</span>
                                        <span v-for="(s, i) in (curso.secciones || [])" :key="s.id || i" class="ms-1">
                                            S@{{ s.codigo }}: @{{ (s.docentes || []).length }}<span v-if="i < (curso.secciones || []).length - 1">,</span>
                                        </span>
                                        doc.
                                    </span>
                                </template>
                            </div>
                        </div>
                        <div class="toolbar-end">
                            <button type="button" class="btn btn-secondary btn-xs" data-bs-toggle="collapse" :data-bs-target="'#curso-collapse-' + (curso.id || curso.Curso)" aria-expanded="true" :aria-controls="'curso-collapse-' + (curso.id || curso.Curso)">
                                <i class="psi-add"></i> Expandir
                            </button>
                        </div>
                    </div>
                    <div :id="'curso-collapse-' + (curso.id || curso.Curso)" class="collapse">
                    {{-- Tabs Sección / Horario --}}
                    <div class="card-body py-2">
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                            <h6 class="mb-0 text-uppercase text-muted small"><i class="pli-file"></i> Secciones (teoría)</h6>
                            <button type="button" class="btn btn-success btn-sm" @click="abrirModalNuevaSeccion(curso)" :disabled="guardandoSeccion !== null">
                                <i class="pli-add"></i> Nueva sección
                            </button>
                        </div>
                        <ul class="nav nav-tabs nav-tabs-card">
                            <li class="nav-item" v-for="(seccion, idx) in curso.secciones" :key="seccion.id">
                                <a class="nav-link" href="javascript:void(0)" :class="{ active: curso.seccion_activa === idx }" @click="curso.seccion_activa = idx">Sección @{{ seccion.codigo }}</a>
                            </li>
                            <li class="nav-item" v-if="curso.secciones.length === 0"><span class="nav-link text-muted small">Sin secciones</span></li>
                        </ul>
                    </div>

                    {{-- Contenido: Docentes teoría + Grupos práctica --}}
                    <div class="card-body">
                        <div class="row g-4">
                            <div class="col-12 col-lg-6">
                                <h6 class="text-uppercase text-muted small mb-2">Docentes de teoría (máx 4)</h6>
                                <template v-if="seccionActual(curso)">
                                    <p class="small text-muted mb-2">@{{ (seccionActual(curso).docentes || []).length }}/4</p>
                                    <div class="border rounded p-2 mb-2" v-for="(doc, di) in (seccionActual(curso).docentes || [])" :key="doc.id || doc.docente_id || di">
                                        <div class="d-flex align-items-center justify-content-between py-1">
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="rounded bg-dark text-white fw-bold px-2 py-1" style="min-width:2rem;text-align:center;">@{{ di + 1 }}</span>
                                                <div><span class="fw-semibold">@{{ doc.docente_nombre || 'Sin asignar' }}</span><br><span class="small" :class="doc.es_principal ? 'text-primary' : 'text-muted'">@{{ doc.es_principal ? 'TITULAR' : 'ASISTENTE' }}</span></div>
                                            </div>
                                            <div class="d-flex align-items-center gap-1">
                                                <button v-if="!doc.es_principal" type="button" class="btn btn-outline-primary btn-xs" title="Marcar como titular" :disabled="guardandoPrincipal === doc.id" @click="setPrincipal(doc, curso)">
                                                    <span v-if="guardandoPrincipal === doc.id">...</span>
                                                    <span v-else>Marcar como titular</span>
                                                </button>
                                                <button type="button" class="btn btn-link btn-sm p-0" title="Editar" @click="abrirModalEditarDocente(doc, curso)"><i class="pli-pencil"></i></button>
                                                <button v-if="!doc.es_principal" type="button" class="btn btn-link btn-sm text-danger p-0" title="Quitar" :disabled="guardandoEliminar === doc.id" @click="eliminarDocente(doc, curso)"><i class="pli-cross"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="border rounded p-2 mb-2 bg-light" v-if="!(seccionActual(curso).docentes || []).length">
                                        <span class="text-muted small">Sin docente asignado</span>
                                    </div>
                                    <button type="button" class="btn btn-outline-primary btn-sm w-100" @click="abrirModalAgregarDocente(curso)" :disabled="(seccionActual(curso).docentes || []).length >= 4 || guardandoDocente !== null"><i class="pli-add"></i> Agregar docente de teoría</button>
                                </template>
                                <template v-else>
                                    <p class="small text-muted mb-2">0/4</p>
                                    <button type="button" class="btn btn-outline-secondary btn-sm w-100" disabled><i class="pli-add"></i> Agregar docente de teoría</button>
                                </template>
                            </div>
                            <div class="col-12 col-lg-6">
                                <h6 class="text-uppercase text-muted small mb-2">Grupos de práctica (máx 4 docentes por grupo)</h6>
                                <template v-if="seccionActual(curso)">
                                    <div class="border rounded p-2 mb-2" v-for="grupo in (seccionActual(curso).grupos || [])" :key="grupo.id">
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <span class="badge bg-dark text-white me-1">G@{{ grupo.codigo }}</span>
                                            <div class="d-flex align-items-center gap-1">
                                                <button type="button" class="btn btn-link btn-sm p-0" title="Agregar docente" @click="abrirModalAgregarDocenteGrupo(grupo, curso)" :disabled="(grupo.docentes || []).length >= 4 || guardandoDocenteGrupo !== null"><i class="pli-add"></i></button>
                                                <button type="button" class="btn btn-link btn-sm text-danger p-0" title="Eliminar grupo" :disabled="guardandoEliminarGrupo === grupo.id" @click="eliminarGrupo(grupo, curso)"><i class="pli-trash"></i></button>
                                            </div>
                                        </div>
                                        <div class="small">
                                            <template v-if="(grupo.docentes || []).length">
                                                <div class="d-flex align-items-center justify-content-between py-1" v-for="(doc, di) in (grupo.docentes || [])" :key="doc.id || doc.docente_id || di">
                                                    <span><i class="pli-user"></i> @{{ doc.docente_nombre || 'Sin asignar' }}</span>
                                                    <div class="d-flex align-items-center gap-1">
                                                        <button type="button" class="btn btn-link btn-sm p-0" title="Editar" @click="abrirModalEditarDocenteGrupo(doc, grupo, curso)"><i class="pli-pencil"></i></button>
                                                        <button type="button" class="btn btn-link btn-sm text-danger p-0" title="Quitar" :disabled="guardandoEliminarDocenteGrupo === doc.id" @click="eliminarDocenteGrupo(doc, grupo, curso)"><i class="pli-cross"></i></button>
                                                    </div>
                                                </div>
                                            </template>
                                            <div v-else class="text-muted">Sin docentes asignados</div>
                                        </div>
                                    </div>
                                    <button type="button" class="btn btn-outline-primary btn-sm w-100" @click="abrirModalNuevoGrupo(curso)" :disabled="guardandoGrupo !== null"><i class="pli-add"></i> Agregar grupo</button>
                                </template>
                                <template v-else>
                                    <p class="small text-muted">Seleccione una sección.</p>
                                </template>
                            </div>
                        </div>
                    </div>
                    </div>
                </div>
            </div>
        </template>

        {{-- Modal Nueva sección --}}
        <div class="modal fade" id="modalNuevaSeccion" tabindex="-1" aria-labelledby="modalNuevaSeccionLabel" aria-hidden="true" data-bs-backdrop="static">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalNuevaSeccionLabel">Nueva sección</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body">
                        <p class="text-muted small mb-3" v-if="cursoParaSeccion">@{{ cursoParaSeccion ? (cursoParaSeccion.Curso + ' - ' + cursoParaSeccion.Nombre) : '' }}</p>
                        <div class="mb-3">
                            <label for="modalSeccionCodigo" class="form-label">Código de la sección <span class="text-danger">*</span></label>
                            <input type="number" id="modalSeccionCodigo" class="form-control" v-model.number="modalSeccion.codigo" placeholder="Ej. 1, 2, 3" min="1" step="1">
                        </div>
                        <div class="mb-3">
                            <label for="modalSeccionDocente" class="form-label">Docente (teoría) <span class="text-danger">*</span></label>
                            <select id="modalSeccionDocente" class="form-select" v-model="modalSeccion.docente_id" required>
                                <option value="">Seleccione un docente</option>
                                <option v-for="d in docentes" :key="idDocente(d)" :value="idDocente(d)">@{{ d.NombreCompleto || d.Nombre || idDocente(d) }}</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn btn-primary" @click="enviarNuevaSeccion" :disabled="!codigoSeccionValido || !docenteSeccionValido || guardandoSeccion">
                            <span v-if="guardandoSeccion">Guardando...</span>
                            <span v-else>Crear sección</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Modal Agregar docente de teoría --}}
        <div class="modal fade" id="modalAgregarDocente" tabindex="-1" aria-labelledby="modalAgregarDocenteLabel" aria-hidden="true" data-bs-backdrop="static">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalAgregarDocenteLabel">Agregar docente de teoría</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body">
                        <p class="text-muted small mb-3" v-if="cursoParaDocente">Sección S@{{ seccionParaDocente ? seccionParaDocente.codigo : '' }} — @{{ cursoParaDocente.Curso }} @{{ cursoParaDocente.Nombre }}</p>
                        <div class="mb-3">
                            <label for="modalDocenteId" class="form-label">Docente <span class="text-danger">*</span></label>
                            <select id="modalDocenteId" class="form-select" v-model="modalDocenteId">
                                <option value="">Seleccione un docente</option>
                                <option v-for="d in docentesDisponiblesParaSeccion" :key="idDocente(d)" :value="idDocente(d)">@{{ d.NombreCompleto || d.Nombre || idDocente(d) }}</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn btn-primary" @click="enviarAgregarDocente" :disabled="!modalDocenteId || guardandoDocente">
                            <span v-if="guardandoDocente">Guardando...</span>
                            <span v-else>Agregar</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Modal Editar docente de teoría --}}
        <div class="modal fade" id="modalEditarDocente" tabindex="-1" aria-labelledby="modalEditarDocenteLabel" aria-hidden="true" data-bs-backdrop="static">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalEditarDocenteLabel">Editar docente de teoría</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body">
                        <p class="text-muted small mb-3" v-if="cursoParaEditarDocente">Sección S@{{ seccionParaEditarDocente ? seccionParaEditarDocente.codigo : '' }} — @{{ cursoParaEditarDocente.Curso }} @{{ cursoParaEditarDocente.Nombre }}</p>
                        <div class="mb-3">
                            <label for="modalEditarDocenteId" class="form-label">Docente <span class="text-danger">*</span></label>
                            <select id="modalEditarDocenteId" class="form-select" v-model="modalEditarDocenteId">
                                <option value="">Seleccione un docente</option>
                                <option v-for="d in docentesDisponiblesParaEditar" :key="idDocente(d)" :value="idDocente(d)">@{{ d.NombreCompleto || d.Nombre || idDocente(d) }}</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn btn-primary" @click="enviarEditarDocente" :disabled="!modalEditarDocenteId || guardandoEditar">
                            <span v-if="guardandoEditar">Guardando...</span>
                            <span v-else>Guardar</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Modal Nuevo grupo --}}
        <div class="modal fade" id="modalNuevoGrupo" tabindex="-1" aria-labelledby="modalNuevoGrupoLabel" aria-hidden="true" data-bs-backdrop="static">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalNuevoGrupoLabel">Nuevo grupo</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body">
                        <p class="text-muted small mb-3" v-if="cursoParaGrupo">Sección S@{{ seccionParaGrupo ? seccionParaGrupo.codigo : '' }} — @{{ cursoParaGrupo.Curso }} @{{ cursoParaGrupo.Nombre }}</p>
                        <div class="mb-3">
                            <label for="modalGrupoCodigo" class="form-label">Código del grupo <span class="text-danger">*</span></label>
                            <input type="number" id="modalGrupoCodigo" class="form-control" v-model.number="modalGrupo.codigo" placeholder="Ej. 1, 2, 3" min="1" step="1">
                        </div>
                        <div class="mb-3">
                            <label for="modalGrupoDocente" class="form-label">Docente <span class="text-danger">*</span></label>
                            <select id="modalGrupoDocente" class="form-select" v-model="modalGrupo.docente_id" required>
                                <option value="">Seleccione un docente</option>
                                <option v-for="d in docentes" :key="idDocente(d)" :value="idDocente(d)">@{{ d.NombreCompleto || d.Nombre || idDocente(d) }}</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn btn-primary" @click="enviarNuevoGrupo" :disabled="!codigoGrupoValido || !docenteGrupoValido || guardandoGrupo">
                            <span v-if="guardandoGrupo">Guardando...</span>
                            <span v-else>Crear grupo</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Modal Agregar docente a grupo --}}
        <div class="modal fade" id="modalAgregarDocenteGrupo" tabindex="-1" aria-labelledby="modalAgregarDocenteGrupoLabel" aria-hidden="true" data-bs-backdrop="static">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalAgregarDocenteGrupoLabel">Agregar docente al grupo</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body">
                        <p class="text-muted small mb-3" v-if="cursoParaDocenteGrupo">Grupo G@{{ grupoParaDocente ? grupoParaDocente.codigo : '' }} — @{{ cursoParaDocenteGrupo.Curso }} @{{ cursoParaDocenteGrupo.Nombre }}</p>
                        <div class="mb-3">
                            <label for="modalDocenteGrupoId" class="form-label">Docente <span class="text-danger">*</span></label>
                            <select id="modalDocenteGrupoId" class="form-select" v-model="modalDocenteGrupoId">
                                <option value="">Seleccione un docente</option>
                                <option v-for="d in docentesDisponiblesParaGrupo" :key="idDocente(d)" :value="idDocente(d)">@{{ d.NombreCompleto || d.Nombre || idDocente(d) }}</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn btn-primary" @click="enviarAgregarDocenteGrupo" :disabled="!modalDocenteGrupoId || guardandoDocenteGrupo">
                            <span v-if="guardandoDocenteGrupo">Guardando...</span>
                            <span v-else>Agregar</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Modal Editar docente de grupo --}}
        <div class="modal fade" id="modalEditarDocenteGrupo" tabindex="-1" aria-labelledby="modalEditarDocenteGrupoLabel" aria-hidden="true" data-bs-backdrop="static">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalEditarDocenteGrupoLabel">Editar docente del grupo</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body">
                        <p class="text-muted small mb-3" v-if="cursoParaEditarDocenteGrupo">Grupo G@{{ grupoParaEditarDocente ? grupoParaEditarDocente.codigo : '' }} — @{{ cursoParaEditarDocenteGrupo.Curso }} @{{ cursoParaEditarDocenteGrupo.Nombre }}</p>
                        <div class="mb-3">
                            <label for="modalEditarDocenteGrupoId" class="form-label">Docente <span class="text-danger">*</span></label>
                            <select id="modalEditarDocenteGrupoId" class="form-select" v-model="modalEditarDocenteGrupoId">
                                <option value="">Seleccione un docente</option>
                                <option v-for="d in docentesDisponiblesParaEditarGrupo" :key="idDocente(d)" :value="idDocente(d)">@{{ d.NombreCompleto || d.Nombre || idDocente(d) }}</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn btn-primary" @click="enviarEditarDocenteGrupo" :disabled="!modalEditarDocenteGrupoId || guardandoEditarDocenteGrupo">
                            <span v-if="guardandoEditarDocenteGrupo">Guardando...</span>
                            <span v-else>Guardar</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        const {
            createApp
        } = Vue;

        createApp({
            data() {
                return {
                    cursos: {!! json_encode($cursos) !!},
                    docentes: {!! json_encode($docentes) !!},
                    filtroEscuela: '',
                    filtroBuscar: '',
                    guardandoSeccion: null,
                    guardandoDocente: null,
                    guardandoPrincipal: null,
                    guardandoEditar: false,
                    guardandoEliminar: null,
                    cursoParaSeccion: null,
                    cursoParaDocente: null,
                    cursoParaEditarDocente: null,
                    docParaEditar: null,
                    modalSeccion: { codigo: null, docente_id: '' },
                    modalDocenteId: '',
                    modalEditarDocenteId: '',
                    urlStoreSeccion: '{{ route("medicina.carga.secciones.store") }}',
                    urlStoreSeccionDocente: '{{ route("medicina.carga.secciones.docentes.store") }}',
                    urlBaseDocentes: '{{ url("medicina/carga/secciones/docentes") }}',
                    urlStoreGrupo: '{{ route("medicina.carga.grupos.store") }}',
                    urlStoreGrupoDocente: '{{ route("medicina.carga.grupos.docentes.store") }}',
                    urlBaseGruposDocentes: '{{ url("medicina/carga/grupos/docentes") }}',
                    urlBaseGrupos: '{{ url("medicina/carga/grupos") }}',
                    csrfToken: '{{ csrf_token() }}',
                    guardandoGrupo: null,
                    guardandoDocenteGrupo: null,
                    guardandoEditarDocenteGrupo: false,
                    guardandoEliminarDocenteGrupo: null,
                    guardandoEliminarGrupo: null,
                    cursoParaGrupo: null,
                    cursoParaDocenteGrupo: null,
                    cursoParaEditarDocenteGrupo: null,
                    grupoParaDocente: null,
                    grupoParaEditarDocente: null,
                    docParaEditarGrupo: null,
                    modalGrupo: { codigo: null, docente_id: '' },
                    modalDocenteGrupoId: '',
                    modalEditarDocenteGrupoId: ''
                };
            },
            methods: {
                seccionActual(curso) {
                    if (!curso.secciones || curso.secciones.length === 0) return null;
                    var idx = curso.seccion_activa;
                    if (idx >= curso.secciones.length) idx = 0;
                    return curso.secciones[idx] || null;
                },
                contarDocentes(curso) {
                    var s = this.seccionActual(curso);
                    return s && (s.docentes || []).length ? (s.docentes || []).length : 0;
                },
                abrirModalAgregarDocente(curso) {
                    this.cursoParaDocente = curso;
                    this.modalDocenteId = '';
                    var self = this;
                    this.$nextTick(function() {
                        var modalEl = document.getElementById('modalAgregarDocente');
                        if (modalEl && typeof bootstrap !== 'undefined') {
                            var modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                            modal.show();
                        }
                    });
                },
                enviarAgregarDocente() {
                    var curso = this.cursoParaDocente;
                    var seccion = this.seccionParaDocente;
                    if (!curso || !seccion) return;
                    var docenteId = String(this.modalDocenteId || '').trim();
                    if (!docenteId) return;
                    this.guardandoDocente = true;
                    var self = this;
                    fetch(this.urlStoreSeccionDocente, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': this.csrfToken
                        },
                        body: JSON.stringify({
                            cursos_multiples_semestre_seccion_id: seccion.id,
                            docente_id: docenteId
                        })
                    })
                    .then(function(r) { return r.json().then(function(data) { return { ok: r.ok, status: r.status, data: data }; }); })
                    .then(function(result) {
                        self.guardandoDocente = null;
                        if (result.ok) {
                            seccion.docentes = seccion.docentes || [];
                            seccion.docentes.push(result.data);
                            var modalEl = document.getElementById('modalAgregarDocente');
                            if (modalEl && typeof bootstrap !== 'undefined') {
                                var modal = bootstrap.Modal.getInstance(modalEl);
                                if (modal) modal.hide();
                            }
                            self.modalDocenteId = '';
                            self.cursoParaDocente = null;
                        } else {
                            alert(result.data.message || 'Error al agregar docente.');
                        }
                    })
                    .catch(function() {
                        self.guardandoDocente = null;
                        alert('Error de conexión.');
                    });
                },
                abrirModalNuevaSeccion(curso) {
                    this.cursoParaSeccion = curso;
                    this.modalSeccion = { codigo: null, docente_id: '' };
                    var self = this;
                    this.$nextTick(function() {
                        var modalEl = document.getElementById('modalNuevaSeccion');
                        if (modalEl && typeof bootstrap !== 'undefined') {
                            var modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                            modal.show();
                        }
                    });
                },
                idDocente(d) {
                    if (!d) return '';
                    var id = d.id !== undefined ? d.id : d.Id;
                    return id !== undefined && id !== null ? String(id) : '';
                },
                enviarNuevaSeccion() {
                    var curso = this.cursoParaSeccion;
                    if (!curso) return;
                    var codigo = parseInt(this.modalSeccion.codigo, 10);
                    var docenteId = this.modalSeccion.docente_id;
                    if (docenteId === undefined || docenteId === null) docenteId = '';
                    docenteId = String(docenteId).trim();
                    if (isNaN(codigo) || codigo < 1 || !docenteId) return;
                    this.guardandoSeccion = curso.id || curso.Curso;
                    var self = this;
                    fetch(this.urlStoreSeccion, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': this.csrfToken
                        },
                        body: JSON.stringify({
                            cursos_multiples_semestre_id: curso.cursos_multiples_semestre_id,
                            codigo: codigo,
                            docente_id: docenteId
                        })
                    })
                    .then(function(r) { return r.json().then(function(data) { return { ok: r.ok, status: r.status, data: data }; }); })
                    .then(function(result) {
                        self.guardandoSeccion = null;
                        if (result.ok) {
                            curso.secciones = curso.secciones || [];
                            curso.secciones.push(result.data);
                            curso.seccion_activa = curso.secciones.length - 1;
                            var modalEl = document.getElementById('modalNuevaSeccion');
                            if (modalEl && typeof bootstrap !== 'undefined') {
                                var modal = bootstrap.Modal.getInstance(modalEl);
                                if (modal) modal.hide();
                            }
                            self.modalSeccion = { codigo: '', docente_id: '' };
                            self.cursoParaSeccion = null;
                        } else {
                            alert(result.data.message || 'Error al crear la sección.');
                        }
                    })
                    .catch(function() {
                        self.guardandoSeccion = null;
                        alert('Error de conexión.');
                    });
                },
                setPrincipal(doc, curso) {
                    if (!doc.id) return;
                    var seccion = this.seccionActual(curso);
                    if (!seccion) return;
                    this.guardandoPrincipal = doc.id;
                    var self = this;
                    var url = this.urlBaseDocentes + '/' + doc.id + '/principal';
                    fetch(url, {
                        method: 'PATCH',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': this.csrfToken
                        }
                    })
                    .then(function(r) { return r.json().then(function(data) { return { ok: r.ok, data: data }; }); })
                    .then(function(result) {
                        self.guardandoPrincipal = null;
                        if (result.ok) {
                            var list = seccion.docentes || [];
                            for (var i = 0; i < list.length; i++) {
                                list[i].es_principal = (list[i].id === doc.id);
                            }
                        } else {
                            alert(result.data.message || 'Error al marcar como titular.');
                        }
                    })
                    .catch(function() {
                        self.guardandoPrincipal = null;
                        alert('Error de conexión.');
                    });
                },
                eliminarDocente(doc, curso) {
                    if (!doc.id) return;
                    if (!confirm('¿Quitar a este docente de la sección?')) return;
                    var seccion = this.seccionActual(curso);
                    if (!seccion) return;
                    this.guardandoEliminar = doc.id;
                    var self = this;
                    var url = this.urlBaseDocentes + '/' + doc.id;
                    fetch(url, {
                        method: 'DELETE',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': this.csrfToken
                        }
                    })
                    .then(function(r) { return r.json().then(function(data) { return { ok: r.ok, data: data }; }); })
                    .then(function(result) {
                        self.guardandoEliminar = null;
                        if (result.ok) {
                            seccion.docentes = (seccion.docentes || []).filter(function(d) { return d.id !== doc.id; });
                        } else {
                            alert(result.data.message || 'Error al quitar docente.');
                        }
                    })
                    .catch(function() {
                        self.guardandoEliminar = null;
                        alert('Error de conexión.');
                    });
                },
                abrirModalEditarDocente(doc, curso) {
                    this.cursoParaEditarDocente = curso;
                    this.docParaEditar = doc;
                    this.modalEditarDocenteId = doc.docente_id != null ? String(doc.docente_id) : '';
                    var self = this;
                    this.$nextTick(function() {
                        var modalEl = document.getElementById('modalEditarDocente');
                        if (modalEl && typeof bootstrap !== 'undefined') {
                            var modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                            modal.show();
                        }
                    });
                },
                enviarEditarDocente() {
                    var doc = this.docParaEditar;
                    var curso = this.cursoParaEditarDocente;
                    var seccion = this.seccionParaEditarDocente;
                    if (!doc || !doc.id || !curso || !seccion) return;
                    var docenteId = String(this.modalEditarDocenteId || '').trim();
                    if (!docenteId) return;
                    this.guardandoEditar = true;
                    var self = this;
                    var url = this.urlBaseDocentes + '/' + doc.id;
                    fetch(url, {
                        method: 'PATCH',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': this.csrfToken
                        },
                        body: JSON.stringify({ docente_id: docenteId })
                    })
                    .then(function(r) { return r.json().then(function(data) { return { ok: r.ok, data: data }; }); })
                    .then(function(result) {
                        self.guardandoEditar = false;
                        if (result.ok) {
                            doc.docente_id = result.data.docente_id;
                            doc.docente_nombre = result.data.docente_nombre;
                            var modalEl = document.getElementById('modalEditarDocente');
                            if (modalEl && typeof bootstrap !== 'undefined') {
                                var modal = bootstrap.Modal.getInstance(modalEl);
                                if (modal) modal.hide();
                            }
                            self.cursoParaEditarDocente = null;
                            self.docParaEditar = null;
                            self.modalEditarDocenteId = '';
                        } else {
                            alert(result.data.message || 'Error al actualizar docente.');
                        }
                    })
                    .catch(function() {
                        self.guardandoEditar = false;
                        alert('Error de conexión.');
                    });
                },
                abrirModalNuevoGrupo(curso) {
                    this.cursoParaGrupo = curso;
                    this.modalGrupo = { codigo: null, docente_id: '' };
                    var self = this;
                    this.$nextTick(function() {
                        var modalEl = document.getElementById('modalNuevoGrupo');
                        if (modalEl && typeof bootstrap !== 'undefined') {
                            var modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                            modal.show();
                        }
                    });
                },
                enviarNuevoGrupo() {
                    var curso = this.cursoParaGrupo;
                    var seccion = this.seccionActual(curso);
                    if (!curso || !seccion) return;
                    var codigo = parseInt(this.modalGrupo.codigo, 10);
                    var docenteId = String(this.modalGrupo.docente_id || '').trim();
                    if (isNaN(codigo) || codigo < 1 || !docenteId) return;
                    this.guardandoGrupo = true;
                    var self = this;
                    fetch(this.urlStoreGrupo, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': this.csrfToken },
                        body: JSON.stringify({
                            cursos_multiples_semestre_seccion_id: seccion.id,
                            codigo: codigo,
                            docente_id: docenteId
                        })
                    })
                    .then(function(r) { return r.json().then(function(data) { return { ok: r.ok, data: data }; }); })
                    .then(function(result) {
                        self.guardandoGrupo = null;
                        if (result.ok) {
                            seccion.grupos = seccion.grupos || [];
                            seccion.grupos.push(result.data);
                            var modalEl = document.getElementById('modalNuevoGrupo');
                            if (modalEl && typeof bootstrap !== 'undefined') {
                                var modal = bootstrap.Modal.getInstance(modalEl);
                                if (modal) modal.hide();
                            }
                            self.modalGrupo = { codigo: null, docente_id: '' };
                            self.cursoParaGrupo = null;
                        } else {
                            alert(result.data.message || 'Error al crear el grupo.');
                        }
                    })
                    .catch(function() { self.guardandoGrupo = null; alert('Error de conexión.'); });
                },
                abrirModalAgregarDocenteGrupo(grupo, curso) {
                    this.cursoParaDocenteGrupo = curso;
                    this.grupoParaDocente = grupo;
                    this.modalDocenteGrupoId = '';
                    var self = this;
                    this.$nextTick(function() {
                        var modalEl = document.getElementById('modalAgregarDocenteGrupo');
                        if (modalEl && typeof bootstrap !== 'undefined') {
                            var modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                            modal.show();
                        }
                    });
                },
                enviarAgregarDocenteGrupo() {
                    var grupo = this.grupoParaDocente;
                    var curso = this.cursoParaDocenteGrupo;
                    if (!grupo || !curso) return;
                    var docenteId = String(this.modalDocenteGrupoId || '').trim();
                    if (!docenteId) return;
                    this.guardandoDocenteGrupo = true;
                    var self = this;
                    fetch(this.urlStoreGrupoDocente, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': this.csrfToken },
                        body: JSON.stringify({ cursos_multiples_semestre_grupo_id: grupo.id, docente_id: docenteId })
                    })
                    .then(function(r) { return r.json().then(function(data) { return { ok: r.ok, data: data }; }); })
                    .then(function(result) {
                        self.guardandoDocenteGrupo = null;
                        if (result.ok) {
                            grupo.docentes = grupo.docentes || [];
                            grupo.docentes.push(result.data);
                            var modalEl = document.getElementById('modalAgregarDocenteGrupo');
                            if (modalEl && typeof bootstrap !== 'undefined') {
                                var modal = bootstrap.Modal.getInstance(modalEl);
                                if (modal) modal.hide();
                            }
                            self.modalDocenteGrupoId = '';
                            self.grupoParaDocente = null;
                            self.cursoParaDocenteGrupo = null;
                        } else {
                            alert(result.data.message || 'Error al agregar docente.');
                        }
                    })
                    .catch(function() { self.guardandoDocenteGrupo = null; alert('Error de conexión.'); });
                },
                abrirModalEditarDocenteGrupo(doc, grupo, curso) {
                    this.cursoParaEditarDocenteGrupo = curso;
                    this.grupoParaEditarDocente = grupo;
                    this.docParaEditarGrupo = doc;
                    this.modalEditarDocenteGrupoId = doc.docente_id != null ? String(doc.docente_id) : '';
                    var self = this;
                    this.$nextTick(function() {
                        var modalEl = document.getElementById('modalEditarDocenteGrupo');
                        if (modalEl && typeof bootstrap !== 'undefined') {
                            var modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                            modal.show();
                        }
                    });
                },
                enviarEditarDocenteGrupo() {
                    var doc = this.docParaEditarGrupo;
                    var grupo = this.grupoParaEditarDocente;
                    var curso = this.cursoParaEditarDocenteGrupo;
                    if (!doc || !doc.id || !grupo || !curso) return;
                    var docenteId = String(this.modalEditarDocenteGrupoId || '').trim();
                    if (!docenteId) return;
                    this.guardandoEditarDocenteGrupo = true;
                    var self = this;
                    var url = this.urlBaseGruposDocentes + '/' + doc.id;
                    fetch(url, {
                        method: 'PATCH',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': this.csrfToken },
                        body: JSON.stringify({ docente_id: docenteId })
                    })
                    .then(function(r) { return r.json().then(function(data) { return { ok: r.ok, data: data }; }); })
                    .then(function(result) {
                        self.guardandoEditarDocenteGrupo = false;
                        if (result.ok) {
                            doc.docente_id = result.data.docente_id;
                            doc.docente_nombre = result.data.docente_nombre;
                            var modalEl = document.getElementById('modalEditarDocenteGrupo');
                            if (modalEl && typeof bootstrap !== 'undefined') {
                                var modal = bootstrap.Modal.getInstance(modalEl);
                                if (modal) modal.hide();
                            }
                            self.cursoParaEditarDocenteGrupo = null;
                            self.grupoParaEditarDocente = null;
                            self.docParaEditarGrupo = null;
                            self.modalEditarDocenteGrupoId = '';
                        } else {
                            alert(result.data.message || 'Error al actualizar docente.');
                        }
                    })
                    .catch(function() { self.guardandoEditarDocenteGrupo = false; alert('Error de conexión.'); });
                },
                eliminarDocenteGrupo(doc, grupo, curso) {
                    if (!doc.id) return;
                    if (!confirm('¿Quitar a este docente del grupo?')) return;
                    this.guardandoEliminarDocenteGrupo = doc.id;
                    var self = this;
                    var url = this.urlBaseGruposDocentes + '/' + doc.id;
                    fetch(url, {
                        method: 'DELETE',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': this.csrfToken }
                    })
                    .then(function(r) { return r.json().then(function(data) { return { ok: r.ok, data: data }; }); })
                    .then(function(result) {
                        self.guardandoEliminarDocenteGrupo = null;
                        if (result.ok) {
                            grupo.docentes = (grupo.docentes || []).filter(function(d) { return d.id !== doc.id; });
                        } else {
                            alert(result.data.message || 'Error al quitar docente.');
                        }
                    })
                    .catch(function() { self.guardandoEliminarDocenteGrupo = null; alert('Error de conexión.'); });
                },
                eliminarGrupo(grupo, curso) {
                    if (!grupo.id) return;
                    if (!confirm('¿Eliminar este grupo y todas sus asignaciones?')) return;
                    var seccion = this.seccionActual(curso);
                    if (!seccion) return;
                    this.guardandoEliminarGrupo = grupo.id;
                    var self = this;
                    var url = this.urlBaseGrupos + '/' + grupo.id;
                    fetch(url, {
                        method: 'DELETE',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': this.csrfToken }
                    })
                    .then(function(r) { return r.json().then(function(data) { return { ok: r.ok, data: data }; }); })
                    .then(function(result) {
                        self.guardandoEliminarGrupo = null;
                        if (result.ok) {
                            seccion.grupos = (seccion.grupos || []).filter(function(g) { return g.id !== grupo.id; });
                        } else {
                            alert(result.data.message || 'Error al eliminar grupo.');
                        }
                    })
                    .catch(function() { self.guardandoEliminarGrupo = null; alert('Error de conexión.'); });
                }
            },
            computed: {
                codigoGrupoValido() {
                    var c = this.modalGrupo.codigo;
                    if (c === null || c === '' || c === undefined) return false;
                    var n = parseInt(c, 10);
                    return !isNaN(n) && n >= 1;
                },
                docenteGrupoValido() {
                    var d = this.modalGrupo.docente_id;
                    if (d === undefined || d === null) return false;
                    return String(d).trim() !== '';
                },
                seccionParaGrupo() {
                    return this.cursoParaGrupo ? this.seccionActual(this.cursoParaGrupo) : null;
                },
                docentesDisponiblesParaGrupo() {
                    var grupo = this.grupoParaDocente;
                    if (!grupo || !this.docentes.length) return this.docentes;
                    var idsAsignados = {};
                    var list = (grupo.docentes || []);
                    for (var i = 0; i < list.length; i++) {
                        if (list[i].docente_id != null) idsAsignados[String(list[i].docente_id)] = true;
                    }
                    return this.docentes.filter(function(d) {
                        var id = this.idDocente(d);
                        return id && !idsAsignados[id];
                    }.bind(this));
                },
                docentesDisponiblesParaEditarGrupo() {
                    var grupo = this.grupoParaEditarDocente;
                    var doc = this.docParaEditarGrupo;
                    if (!this.docentes.length) return this.docentes;
                    var idsAsignados = {};
                    var list = (grupo && grupo.docentes) ? grupo.docentes : [];
                    for (var i = 0; i < list.length; i++) {
                        if (list[i].docente_id != null && list[i].id !== (doc && doc.id)) {
                            idsAsignados[String(list[i].docente_id)] = true;
                        }
                    }
                    return this.docentes.filter(function(d) {
                        var id = this.idDocente(d);
                        return id && !idsAsignados[id];
                    }.bind(this));
                },
                seccionParaEditarDocente() {
                    return this.cursoParaEditarDocente ? this.seccionActual(this.cursoParaEditarDocente) : null;
                },
                docentesDisponiblesParaEditar() {
                    var seccion = this.seccionParaEditarDocente;
                    var doc = this.docParaEditar;
                    if (!this.docentes.length) return this.docentes;
                    var idsAsignados = {};
                    var list = (seccion && seccion.docentes) ? seccion.docentes : [];
                    for (var i = 0; i < list.length; i++) {
                        if (list[i].docente_id != null && list[i].id !== (doc && doc.id)) {
                            idsAsignados[String(list[i].docente_id)] = true;
                        }
                    }
                    return this.docentes.filter(function(d) {
                        var id = this.idDocente(d);
                        return id && !idsAsignados[id];
                    }.bind(this));
                },
                codigoSeccionValido() {
                    var c = this.modalSeccion.codigo;
                    if (c === null || c === '' || c === undefined) return false;
                    var n = parseInt(c, 10);
                    return !isNaN(n) && n >= 1;
                },
                docenteSeccionValido() {
                    var d = this.modalSeccion.docente_id;
                    if (d === undefined || d === null) return false;
                    return String(d).trim() !== '';
                },
                seccionParaDocente() {
                    return this.cursoParaDocente ? this.seccionActual(this.cursoParaDocente) : null;
                },
                docentesDisponiblesParaSeccion() {
                    var seccion = this.seccionParaDocente;
                    if (!seccion || !this.docentes.length) return this.docentes;
                    var idsAsignados = {};
                    var list = (seccion.docentes || []);
                    for (var i = 0; i < list.length; i++) {
                        if (list[i].docente_id != null) idsAsignados[String(list[i].docente_id)] = true;
                    }
                    return this.docentes.filter(function(d) {
                        var id = this.idDocente(d);
                        return id && !idsAsignados[id];
                    }.bind(this));
                },
                opcionesEscuelas() {
                    var seen = {};
                    var list = [];
                    for (var i = 0; i < this.cursos.length; i++) {
                        var c = this.cursos[i];
                        var v = c.Escuela != null ? String(c.Escuela) : '';
                        if (v && !seen[v]) {
                            seen[v] = true;
                            list.push({
                                value: v,
                                label: c.nombre_escuela || c.Escuela || '—'
                            });
                        }
                    }
                    return list.sort(function(a, b) {
                        return (a.label || '').localeCompare(b.label || '');
                    });
                },
                cursosFiltrados() {
                    var list = this.cursos.slice();
                    if (this.filtroEscuela) {
                        list = list.filter(function(c) {
                            return String(c.Escuela) === this.filtroEscuela;
                        }.bind(this));
                    }
                    if (this.filtroBuscar.trim()) {
                        var term = this.filtroBuscar.trim().toLowerCase();
                        list = list.filter(function(c) {
                            var nombre = (c.Nombre || '').toString().toLowerCase();
                            var codigo = (c.Curso || '').toString().toLowerCase();
                            return nombre.indexOf(term) !== -1 || codigo.indexOf(term) !== -1;
                        });
                    }
                    return list;
                }
            }
        }).mount('#app');
    </script>
@endsection
