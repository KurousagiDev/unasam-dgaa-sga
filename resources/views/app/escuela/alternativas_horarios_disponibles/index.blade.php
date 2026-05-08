@extends('layouts.nifty3.app')
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent p-0">
            <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none">Inicio</a></li>
            <li class="breadcrumb-item"><a href="{{ url('/escuela') }}" class="text-decoration-none">{{ $escuela->nombre }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">Alternativas de horarios disponibles de cursos</li>
        </ol>
    </nav>
    <h1 class="page-title mb-1 mt-3 display-6 fw-bold">Alternativas de horarios disponibles de cursos</h1>
    <p class="lead">{{ $escuela->nombre }}</p>
@endsection

@section('content')
    <div class="row" id="app">
        <div class="col-12">
            <div class="card border">
                <div class="card-header">
                    <h5 class="card-title mb-0">Lista de cursos</h5>
                </div>
                <div class="card-body">
                    <input type="hidden" id="ruta_api_modulo" value="{{ route('api.escuela.alternativas_horarios.show', [$escuela->id, $curricula]) }}">

                    <div class="row g-2 align-items-end mb-3">
                        <div class="col-md-4">
                            <label for="escuela_id" class="form-label fw-normal">Escuela</label>
                            <select class="form-select" id="escuela_id" v-model="escuela_id">
                                @foreach ($escuelas as $itemEscuela)
                                    <option value="{{ $itemEscuela->id }}">{{ $itemEscuela->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="curricula_id" class="form-label fw-normal">Currícula</label>
                            <select class="form-select" id="curricula_id" v-model="curricula_id">
                                @foreach ($curriculas as $itemCurricula)
                                    <option value="{{ $itemCurricula->Curricula }}">
                                        {{ $itemCurricula->Curricula }}{{ $itemCurricula->Vigente ? ' - Vigente' : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="semestre_id" class="form-label fw-normal">Semestre</label>
                            <select class="form-select" id="semestre_id" v-model="semestre_id">
                                @foreach ($semestres as $itemSemestre)
                                    <option value="{{ $itemSemestre->Semestre }}">{{ $itemSemestre->Semestre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <a :href="'/escuela/' + escuela_id + '/alternativas_horarios?curricula=' + curricula_id + '&semestre=' + semestre_id"
                               class="btn btn-secondary w-100">
                                Seleccionar
                            </a>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-sm table-bordered table-striped align-middle">
                            <thead>
                                <tr>
                                    <th class="text-center">N</th>
                                    <th>Código</th>
                                    <th>Curso</th>
                                    <th class="text-center">Ciclo</th>
                                    <th class="text-center">Créd.</th>
                                    <th class="text-center">Tipo</th>
                                    <th>Departamento</th>
                                    <th class="text-center">Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-if="!cursos.length">
                                    <td colspan="8" class="text-center text-muted">No hay cursos para los filtros seleccionados.</td>
                                </tr>
                                <tr v-for="curso in cursos" :key="curso.curso">
                                    <td class="text-center">@{{ curso.n }}</td>
                                    <td>@{{ curso.codigo || curso.curso }}</td>
                                    <td>@{{ curso.nombre }}</td>
                                    <td class="text-center">@{{ curso.ciclo }}</td>
                                    <td class="text-center">@{{ curso.numero_creditos }}</td>
                                    <td class="text-center">@{{ curso.tipo }}</td>
                                    <td>@{{ curso.departamento }}</td>
                                    <td class="text-center">
                                        <a class="btn btn-sm btn-primary"
                                           :href="'/escuela/' + escuela_id + '/alternativas_horarios/' + curso.curso + '?curricula=' + curricula_id + '&semestre=' + semestre_id"
                                           target="_blank">
                                            Ver PDF
                                        </a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        (function() {
            const token = document.head.querySelector('meta[name="csrf-token"]');
            if (token) axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content;
            axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

            Vue.createApp({
                data() {
                    return {
                        escuela_id: '{{ $escuela->id }}',
                        curricula_id: '{{ $curricula }}',
                        semestre_id: '{{ $semestre }}',
                        ruta_api: '',
                        cursos: []
                    };
                },
                mounted() {
                    this.ruta_api = document.getElementById('ruta_api_modulo').value;
                    this.obtenerCursos();
                },
                methods: {
                    obtenerCursos() {
                        const vm = this;
                        axios.get(this.ruta_api + '?semestre=' + this.semestre_id)
                            .then(function(response) {
                                vm.cursos = response.data.cursos || [];
                            })
                            .catch(function() {
                                vm.cursos = [];
                            });
                    }
                }
            }).mount('#app');
        })();
    </script>
@endsection
