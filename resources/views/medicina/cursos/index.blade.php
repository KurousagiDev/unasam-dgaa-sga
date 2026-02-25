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
            <div class="card mb-4 border">
                <div class="card-body">
                    <form id="form-filtros" action="{{ url('medicina/marcar-cursos') }}" method="GET" class="mb-4">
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

                    <div class="row mb-3 g-3">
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
                        No hay cursos que coincidan con el criterio de búsqueda.
                    </div>

                    <div v-else class="table-responsive">
                        <table class="table table-striped table-sm">
                            <thead>
                                <tr>
                                    <th style="width: 38%">Curso</th>
                                    <th style="width: 22%">Escuela</th>
                                    <th style="width: 8%">Ciclo</th>
                                    <th style="width: 8%">Créditos</th>
                                    <th style="width: 15%">Currícula</th>
                                    <th style="width: 12%" class="text-end">Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(curso, index) in cursosFiltrados" :key="idCurso(curso) || curso.Curso || index"
                                :class="estaSeleccionado(idCurso(curso)) ? 'table-success' : ''">
                                    <td>
                                        <span class="fw-semibold text-primary">@{{ curso.Curso }}</span>
                                        <br>
                                        <span class="text-lead">@{{ curso.Nombre }}</span>
                                    </td>
                                    <td class="text-body">@{{ curso.nombre_escuela || curso.Escuela }}</td>
                                    <td>@{{ curso.Ciclo }}</td>
                                    <td>@{{ curso.NumeroCreditos }}</td>
                                    <td>@{{ curso.Curricula }}</td>
                                    <td class="text-end align-middle">
                                        <button type="button"
                                                class="btn btn-sm"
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
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div v-if="cursosFiltrados.length > 0" class="mt-2 text-muted small">
                        Mostrando @{{ cursosFiltrados.length }} de @{{ cursos.length }} cursos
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
                    cursoIdsSeleccionados: {!! json_encode($curso_ids_seleccionados) !!},
                    semestre: {!! json_encode($semestre) !!},
                    filtroEscuela: '',
                    filtroBuscar: '',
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
                cursosFiltrados() {
                    let list = this.cursos.slice();
                    if (this.filtroEscuela) {
                        list = list.filter(c => String(c.Escuela) === this.filtroEscuela);
                    }
                    if (this.filtroBuscar.trim()) {
                        const term = this.filtroBuscar.trim().toLowerCase();
                        list = list.filter(c => {
                            const nombre = (c.Nombre || '').toString().toLowerCase();
                            const codigo = (c.Curso || '').toString().toLowerCase();
                            return nombre.includes(term) || codigo.includes(term);
                        });
                    }
                    list.sort((a, b) => {
                        const aSel = this.estaSeleccionado(this.idCurso(a));
                        const bSel = this.estaSeleccionado(this.idCurso(b));
                        if (aSel !== bSel) return aSel ? -1 : 1;
                        return 0;
                    });
                    return list;
                }
            }
        }).mount('#app');
    </script>
@endsection
