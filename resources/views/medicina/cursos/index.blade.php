@extends('layouts.nifty4.app')

@section('header')
    <div class="content__wrap py-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent p-0">
                <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none">Inicio</a></li>
                <li class="breadcrumb-item active" aria-current="page">Cursos con múltiples docentes</li>
            </ol>
        </nav>
        <h1 class="page-title mb-1 mt-3 display-6 fw-bold">Cursos con múltiples docentes</h1>
        <p class="lead">Listado de cursos con múltiples docentes por departamento académico y semestre.</p>
    </div>
@endsection

@section('content')
    <div class="row" id="app">
        <div class="col-12">
            <div class="card border mb-3">
                <div class="card-body">
                    <form id="form-filtros" action="{{ url('medicina/marcar-cursos') }}" method="GET" class="mb-2">
                        <div class="row g-3 align-items-end">
                            <div class="col-12 col-md-6 col-lg-3">
                                <label for="departamento" class="form-label">Departamento académico</label>
                                <select name="departamento" id="departamento" class="form-select" onchange="this.form.submit()">
                                    @foreach($departamentos as $dep)
                                        <option value="{{ $dep->id }}" {{ (string)$dep->id === (string)$departamento ? 'selected' : '' }}>
                                            {{ $dep->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-md-6 col-lg-3">
                                <label for="semestre" class="form-label">Semestre</label>
                                <select name="semestre" id="semestre" class="form-select" onchange="this.form.submit()">
                                    @foreach($semestres as $s)
                                        <option value="{{ $s->Semestre }}" {{ (string)$s->Semestre === (string)$semestre ? 'selected' : '' }}>
                                            {{ $s->nombre ?? $s->Semestre }}
                                        </option>
                                    @endforeach
                                </select>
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
                        
                        <div class="col-12 col-md-4 d-flex align-items-end">
                            <div class="form-check">
                                <input type="checkbox" id="solo-seleccionados" class="form-check-input" v-model="soloSeleccionados">
                                <label for="solo-seleccionados" class="form-check-label">Solo ver cursos seleccionados</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12">
            

            <div v-if="escuelasParaMostrar.length === 0" class="alert alert-info mb-0">
                No hay cursos que coincidan con el criterio de búsqueda.
            </div>

            <template v-else>
                <div v-for="escuela in escuelasParaMostrar" :key="escuela.value" class="card mb-4 border">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">@{{ escuela.label }}</h5>
                        <span class="badge bg-secondary">@{{ escuela.cursos.length }} curso(s)</span>
                    </div>
                    <div class="card-body p-0">
                        <div v-if="escuela.cursos.length === 0" class="p-3 alert alert-light mb-0">
                            No hay cursos que coincidan con la búsqueda en esta escuela.
                        </div>
                        <div v-else class="p-3">
                            <div class="row g-3 align-items-stretch">
                                <div v-for="grupo in escuela.ciclos" :key="grupo.ciclo" class="col-12 col-md-6 col-lg-4 d-flex flex-column">
                                    <section class="d-flex flex-column flex-grow-1 min-h-0 border rounded p-2" style="height: 320px;">
                                        <h6 class="text-muted text-uppercase fw-semibold mb-2 pb-1 border-bottom flex-shrink-0">@{{ grupo.label }}</h6>
                                        <div class="flex-grow-1 min-h-0 overflow-auto">
                                        <ul class="list-group list-group-flush">
                                            <li v-for="(curso, index) in grupo.cursos" :key="idCurso(curso) || curso.Curso || index"
                                                class="list-group-item d-flex justify-content-between align-items-center gap-2 py-1 px-2"
                                                :class="estaSeleccionado(idCurso(curso)) ? 'list-group-item-success' : ''">
                                                <div class="flex-grow-1 min-w-0">
                                                    <span class="fw-semibold text-body-emphasis">@{{ curso.Nombre }}</span>
                                                    <br>
                                                    <span class="text-body text-primary">@{{ curso.Curso }}</span>
                                                    <div class="small text-muted mt-1">
                                                        @{{ curso.NumeroCreditos }} créditos
                                                        <span v-if="curso.Curricula"> · @{{ curso.Curricula }}</span>
                                                    </div>
                                                </div>
                                                <button type="button"
                                                        class="btn btn-sm flex-shrink-0"
                                                        :class="estaSeleccionado(idCurso(curso)) ? 'btn-success' : 'btn-outline-secondary'"
                                                        :disabled="togglingId === idCurso(curso)"
                                                        @click="toggleSeleccion(curso)">
                                                    <span v-if="togglingId === idCurso(curso)" class="spinner-border spinner-border-sm" role="status"></span>
                                                    <template v-else>
                                                        <i class="pli-check" v-if="estaSeleccionado(idCurso(curso))"></i>
                                                        <i class="pli-add" v-else></i>
                                                        @{{ estaSeleccionado(idCurso(curso)) ? ' Quitar' : ' Marcar' }}
                                                    </template>
                                                </button>
                                            </li>
                                        </ul>
                                        </div>
                                    </section>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="text-muted small">
                    Mostrando @{{ totalCursosVisibles }} curso(s) en @{{ escuelasParaMostrar.length }} escuela(s)
                </div>
            </template>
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
                    cursoIdsSeleccionados: {!! json_encode($curso_ids_seleccionados) !!},
                    semestre: {!! json_encode($semestre) !!},
                    filtroEscuela: '',
                    filtroBuscar: '',
                    soloSeleccionados: false,
                    togglingId: null
                };
            },
            methods: {
                idCurso(curso) {
                    const id = curso != null ? (curso.id ?? curso.ID) : null;
                    return id != null ? Number(id) : null;
                },
                estaSeleccionado(cursoId) {
                    if (cursoId == null) return false;
                    return this.cursoIdsSeleccionados.indexOf(Number(cursoId)) !== -1;
                },
                toggleSeleccion(curso) {
                    const id = this.idCurso(curso);
                    if (id == null) return;
                    this.togglingId = id;
                    const url = '{{ url("medicina/marcar-cursos/toggle") }}';
                    axios.post(url, {
                        curso_id: id,
                        semestre: this.semestre,
                        _token: document.querySelector('meta[name="csrf-token"]').content
                    }).then(res => {
                        const numId = Number(id);
                        if (res.data.selected) {
                            if (this.cursoIdsSeleccionados.indexOf(numId) === -1) {
                                this.cursoIdsSeleccionados.push(numId);
                            }
                        } else {
                            this.cursoIdsSeleccionados = this.cursoIdsSeleccionados.filter(x => x !== numId);
                        }
                    }).catch(() => {})
                    .finally(() => {
                        this.togglingId = null;
                    });
                }
            },
            computed: {
                opcionesEscuelas() {
                    const seen = new Set();
                    const list = [];
                    for (const c of this.cursos) {
                        const v = c.Escuela != null ? String(c.Escuela) : '';
                        if (v && !seen.has(v)) {
                            seen.add(v);
                            list.push({ value: v, label: c.nombre_escuela || c.Escuela || '—' });
                        }
                    }
                    return list.sort((a, b) => (a.label || '').localeCompare(b.label || ''));
                },
                escuelasParaMostrar() {
                    const opciones = this.opcionesEscuelas;
                    const escuelasAMostrar = this.filtroEscuela
                        ? opciones.filter(o => o.value === this.filtroEscuela)
                        : opciones;
                    const term = this.filtroBuscar.trim().toLowerCase();
                    return escuelasAMostrar.map(opt => {
                        let cursos = this.cursos.filter(c => String(c.Escuela) === opt.value);
                        if (this.soloSeleccionados) {
                            cursos = cursos.filter(c => this.estaSeleccionado(this.idCurso(c)));
                        }
                        if (term) {
                            cursos = cursos.filter(c => {
                                const nombre = (c.Nombre || '').toString().toLowerCase();
                                const codigo = (c.Curso || '').toString().toLowerCase();
                                return nombre.includes(term) || codigo.includes(term);
                            });
                        }
                        cursos = cursos.slice().sort((a, b) => {
                            const aSel = this.estaSeleccionado(this.idCurso(a));
                            const bSel = this.estaSeleccionado(this.idCurso(b));
                            if (aSel !== bSel) return aSel ? -1 : 1;
                            return 0;
                        });
                        const porCiclo = {};
                        for (const c of cursos) {
                            const k = c.Ciclo != null ? String(c.Ciclo).trim() : '';
                            const key = k || '—';
                            if (!porCiclo[key]) porCiclo[key] = [];
                            porCiclo[key].push(c);
                        }
                        const ciclos = Object.entries(porCiclo)
                            .map(([valor, lista]) => ({
                                ciclo: valor,
                                label: valor === '—' ? 'Sin ciclo' : `Ciclo ${valor}`,
                                cursos: lista
                            }))
                            .sort((a, b) => (a.ciclo === '—' ? 1 : b.ciclo === '—' ? -1 : String(a.ciclo).localeCompare(b.ciclo, undefined, { numeric: true })));
                        return { value: opt.value, label: opt.label, cursos, ciclos };
                    }).filter(e => e.cursos.length > 0);
                },
                totalCursosVisibles() {
                    return this.escuelasParaMostrar.reduce((n, e) => n + e.cursos.length, 0);
                }
            }
        }).mount('#app');
    </script>
@endsection
