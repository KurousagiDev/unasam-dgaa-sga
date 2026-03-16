@extends('layouts.nifty3.app')

@section('pagetitle', 'Programación de horarios - ' . $escuela->nombre)

@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent p-0">
            <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none">Inicio</a></li>
            <li class="breadcrumb-item"><a href="{{ url('/escuela') }}" class="text-decoration-none">{{ $escuela->nombre }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">Programación de horarios</li>
        </ol>
    </nav>
    <h1 class="page-title mb-1 mt-3 display-6 fw-bold">Programación de horarios</h1>
    <p class="lead">{{ $escuela->nombre }} — Semestre {{ $semestre }}</p>
@endsection

@section('content')
    <div class="row" id="app">
        <div class="col-12">
            <input type="hidden" id="semestres" value="{{ $semestres }}">
            <input type="hidden" id="semestre_hidden" value="{{ $semestre }}">
            <div class="card border">
                <div class="card-header">
                    <h5 class="card-title mb-0">Proceso de elaboración de los horarios — {{ $escuela->nombre }}</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="semestre" class="form-label fw-bold">Semestre</label>
                            <select v-model="semestre" id="semestre" class="form-select">
                                <option :value="s.Semestre" v-for="s in semestres" :key="s.Semestre">@{{ s.Semestre }}</option>
                            </select>
                        </div>
                    </div>
                    @unless(user()->esConsultas())
                        <div class="row mb-3">
                            <h5 class="fw-bold">Programación de horarios</h5>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <h6 class="fw-bold">Programar los horarios</h6>
                                <p class="text-muted small mb-0">
                                    Para comenzar con el proceso de programación de horarios, haga click en el siguiente botón.
                                    En este módulo podrá comenzar a seleccionar sus cursos y ambientes, y realizar su programación de horarios.
                                </p>
                            </div>
                            @if(user()->administrador())
                                <div class="col-md-6">
                                    <h6 class="fw-bold">Generar digitalmente los horarios</h6>
                                    <p class="text-muted small mb-0">
                                        O puede generar digitalmente sus horarios, el sistema buscará la mejor distribución respetando las reglas de la directiva de implementación del semestre.
                                        Este horario opcional <strong>es una propuesta</strong> que usted podrá modificar o aceptar según sea su preferencia.
                                    </p>
                                </div>
                            @endif
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6 text-center">
                                <a :href="'/escuela/{{ $escuela->id }}/horario/' + semestre + '/edit'" target="_blank" class="btn btn-primary">
                                    Programar horarios
                                </a>
                            </div>
                            @if(user()->administrador())
                                <div class="col-md-6 text-center">
                                    <a href="{{ url('/escuela/' . $escuela->id . '/generador') }}" target="_blank" class="btn btn-outline-primary">
                                        Generar horarios digitalmente
                                    </a>
                                </div>
                            @endif
                        </div>
                        <hr>
                        <div class="row mb-3">
                            <div class="col-12">
                                <h5 class="fw-bold">Validación de horarios</h5>
                                <p class="text-muted small mb-2">
                                    Una vez haya completado con la programación de horarios, debe validar las inconsistencias, cruces de horarios y distribución semanal de los horarios de su escuela.
                                    Para realizar este proceso, haga click en el botón Validar Horarios a continuación.
                                </p>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-4 offset-md-1 text-center">
                                <a :href="'/escuela/{{ $escuela->id }}/validacion_horario'" target="_blank" class="btn btn-primary w-100">
                                    Validar horarios
                                </a>
                            </div>
                        </div>
                        <hr>
                    @endunless
                    @if(user()->administrador())
                        <div class="row mb-3">
                            <div class="col-12">
                                <h5 class="fw-bold">Inconsistencias de horarios</h5>
                                <p class="text-muted small mb-2">Aquí puede ver las inconsistencias que se han presentado en la generación de sus horarios.</p>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-4 offset-md-1 text-center">
                                <a :href="'/escuela/{{ $escuela->id }}/horario/inconsistencias'" target="_blank" class="btn btn-outline-primary w-100">
                                    Ver inconsistencias
                                </a>
                            </div>
                        </div>
                        <hr>
                    @endif

                    <div class="row">
                        <div class="col-12">
                            <h5 class="fw-bold">Reportes de horarios</h5>
                            <h6 class="fw-normal mt-2">Por ciclo</h6>
                            <div class="row mb-2">
                                <div class="col-md-4">
                                    <label for="curricula" class="form-label">Currícula</label>
                                    <select name="curricula" id="curricula" v-model="curricula" class="form-select">
                                        @foreach($curriculas as $c)
                                            <option value="{{ $c }}">{{ $c }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-12">
                                    <nav>
                                        <ul class="pagination pagination-sm flex-wrap mb-0">
                                            @foreach ($ciclos as $ciclo)
                                                <li class="page-item">
                                                    <a class="page-link" :href="'/escuela/{{ $escuela->id }}/horario/' + semestre + '?curricula=' + curricula + '&ciclo={{ trim($ciclo->Ciclo) }}'" target="_blank">
                                                        {{ trim($ciclo->Ciclo) }}
                                                    </a>
                                                </li>
                                            @endforeach
                                            <li class="page-item">
                                                <a class="page-link" :href="'/escuela/{{ $escuela->id }}/horario/' + semestre + '?curricula=' + curricula + '&ciclo=All'" target="_blank">
                                                    Todos
                                                </a>
                                            </li>
                                        </ul>
                                    </nav>
                                </div>
                            </div>

                            <div id="seccion_semestres">
                                <h6 class="fw-normal mt-3">Por ambiente</h6>
                                <div class="row mb-2 align-items-end">
                                    <div class="col-md-4">
                                        <label for="ambiente" class="form-label">Ambiente</label>
                                        <select name="ambiente" id="ambiente" v-model="ambiente" class="form-select">
                                            <option :value="a.codigo" v-for="a in ambientes" :key="a.codigo">@{{ a.codigo }} — @{{ a.nombre }}</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <a :href="'/ambiente/' + ambiente + '/horario/' + semestre" target="_blank" class="btn btn-outline-primary">Consultar</a>
                                    </div>
                                </div>
                                <h6 class="fw-normal mt-3">Por docente</h6>
                                <div class="row mb-2 align-items-end">
                                    <div class="col-md-4">
                                        <label for="docente" class="form-label">Docente</label>
                                        <select name="docente" id="docente" v-model="docente" class="form-select">
                                            <option value="0" disabled>Seleccione un docente...</option>
                                            @foreach($docentes as $doc)
                                                <option value="{{ $doc->Trabajador }}">{{ encode($doc->NombreCompleto) }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <a :href="'/trabajador/' + docente + '/horario/' + semestre" target="_blank" class="btn btn-outline-primary">Consultar</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('sidebar')
    <aside class="sidebar">
        <div class="sidebar__inner scrollable-content">
            <div class="sidebar__wrap">
                <h5 class="d-flex align-items-center px-3">
                    Escuelas
                    <span class="badge bg-primary ms-2">{{ $escuelas->count() }}</span>
                </h5>
                <div class="list-group list-group-borderless">
                    @foreach($escuelas->sortBy('nombre') as $esc)
                        <a href="{{ route('escuela.horario.index', [$esc]) }}" class="list-group-item list-group-item-action d-flex align-items-start mb-2">
                            <div class="flex-shrink-0">
                                <div class="img-sm bg-primary ratio ratio-1x1 text-white rounded-circle m-1 p-3">
                                    <div class="d-flex align-items-center justify-content-center psi-building fs-5"></div>
                                </div>
                            </div>
                            <div class="flex-grow-1 min-w-0">
                                <div class="h6 d-block mb-0 text-decoration-none text-truncate">{{ $esc->nombre }}</div>
                                <small class="text-muted">{{ $esc->facultad->nombre ?? '' }}</small>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </aside>
@endsection

@section('js')

<script>
    document.getElementById("content_header").classList.add('class', 'rounded-0');
    document.getElementById("content_header").classList.remove('class', 'overlapping');
    document.getElementById("root").classList.add('class', 'sb--pinned');
    //document.getElementById("root").classList.add('class', 'sb--unite');
</script>
    <script>
        (function() {
            const token = document.head.querySelector('meta[name="csrf-token"]');
            if (token) axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content;
            axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

            Vue.createApp({
                data() {
                    return {
                        semestre: '{{ $semestre }}',
                        semestres: [],
                        curricula: '{{ $curriculas->first() ?? '' }}',
                        ambientes: [],
                        ambiente: '',
                        docente: 0
                    };
                },
                mounted() {
                    const semestresEl = document.getElementById('semestres');
                    if (semestresEl && semestresEl.value) {
                        try {
                            this.semestres = JSON.parse(semestresEl.value);
                            if (this.semestres.length && !this.semestre) this.semestre = this.semestres[0].Semestre;
                        } catch (e) {}
                    }
                    const semestreEl = document.getElementById('semestre_hidden');
                    if (semestreEl) this.semestre = semestreEl.value || this.semestre;

                    const vm = this;
                    axios.get('/api/escuela/{{ $escuela->id }}/ambientes', { params: { semestre: this.semestre } })
                        .then(function(response) {
                            vm.ambientes = response.data || [];
                            if (vm.ambientes.length) vm.ambiente = vm.ambientes[0].codigo;
                        })
                        .catch(function() { vm.ambientes = []; });
                }
            }).mount('#app');
        })();
    </script>
@endsection