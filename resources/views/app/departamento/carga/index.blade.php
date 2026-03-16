@extends('layouts.nifty3.app')

@section('pagetitle', 'Carga académica por departamento')

@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent p-0">
            <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none">Inicio</a></li>
            <li class="breadcrumb-item"><a href="{{ url('/departamento') }}" class="text-decoration-none">Departamento</a></li>
            <li class="breadcrumb-item active" aria-current="page">Carga académica</li>
        </ol>
    </nav>
    <h1 class="page-title mb-1 mt-3 display-6 fw-bold">Carga académica por departamento</h1>
    <p class="lead">Seleccione departamento académico y semestre para ver docentes con carga.</p>
@endsection

@section('content')
    <div class="row" id="app">
        <div class="col-md-4">
            <div class="row mb-3">
                <div class="card border">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Departamento Académico</h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-12">
                                <label for="semestre" class="form-label">Semestre</label>
                                <select class="form-select" id="semestre" name="semestre" v-model="semestre">
                                    <option value="0">Por favor seleccione el semestre...</option>
                                    @foreach($semestres as $semestre)
                                        <option value="{{ $semestre->Semestre }}">{{ $semestre->Semestre }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-12">
                                <label for="departamento" class="form-label">Departamento</label>
                                <select class="form-select" id="departamento" name="departamento" v-model="departamento">
                                    <option value="0">Por favor seleccione el departamento...</option>
                                    @foreach($departamentos as $departamento)
                                        <option value="{{ $departamento->id }}">{{ $departamento->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <div class="float-end">
                                    <button type="button" class="btn btn-primary btn-labeled"
                                            id="btn_seleccionar"
                                            :disabled="loading"
                                            @click="fetchDocentes">
                                        <i class="pli-hand" v-if="!loading"></i>
                                        <span v-if="loading" class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>
                                        Seleccionar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="card border" id="panel_general">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Resumen</h5>
                    </div>
                    <div class="card-body">
                        <div class="row" v-if="docentes.length > 0">
                            <div class="col-12">
                                <p class="mb-1"><b>Total de docentes: </b> @{{ docentes.length }}</p>
                                <p class="mb-1"><b>Docentes nombrados: </b> @{{ docentes_nombrados }}</p>
                                <p class="mb-1"><b>Docentes contratados: </b> @{{ docentes_contratados }}</p>
                            </div>
                        </div>
                        <div class="row" v-else>
                            <div class="col-12">
                                <div class="alert alert-info mb-0">
                                    Debe seleccionar un departamento académico y hacer clic en <strong>Seleccionar.</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-header">
                        <h5 class="card-title mb-0">Reportes Generales</h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-12">
                                <label for="filtro" class="form-label fw-bold">Filtro</label>
                                <select v-model="filtro" id="filtro" class="form-select">
                                    <option value="1">Sólo Nombrados</option>
                                    <option value="2">Sólo Contratados</option>
                                    <option value="3">Sólo Jefes de práctica</option>
                                    <option value="4">Todos</option>
                                </select>
                            </div>
                        </div>
                        <div class="row g-2 mb-2">
                            <div class="col-12 col-md-6">
                                <a target="_blank" :href="'/carga/'+departamento+'?semestre='+semestre+'&filtro='+filtro"
                                   class="btn btn-success w-100 btn-labeled">
                                    <i class="pli-folder-open"></i> Cargas
                                </a>
                            </div>
                            <div class="col-12 col-md-6">
                                <a target="_blank" :href="'/departamento/'+departamento+'/horario/'+semestre+'?filtro='+filtro"
                                   class="btn btn-danger w-100 btn-labeled">
                                    <i class="pli-calendar"></i> Horarios
                                </a>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <a target="_blank" :href="'/departamento/'+departamento+'/horario/'+semestre+'?con_carga=1&pdf=1&filtro='+filtro"
                                   class="btn btn-primary w-100 btn-labeled">
                                    <i class="pli-calendar"></i> Carga y horarios
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card border" id="panel_docentes">
                <div class="card-header">
                    <h5 class="card-title mb-0">Docentes con carga</h5>
                </div>
                <div class="card-body">
                    <div class="row" v-if="docentes.length > 0">
                        <div class="col-12">
                            <div class="table-responsive">
                                <table class="table table-sm table-hover align-middle">
                                    <thead>
                                        <tr>
                                            <th>N°</th>
                                            <th>Código</th>
                                            <th width="5%">Cond.</th>
                                            <th>Nombres y Apellidos</th>
                                            <th width="5%"></th>
                                            <th width="5%"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(docente, index) in docentes" :key="docente.codigo">
                                            <td>@{{ index + 1 }}</td>
                                            <td>@{{ docente.codigo }}</td>
                                            <td>
                                                <span class="badge"
                                                      data-bs-toggle="tooltip" data-bs-placement="right"
                                                      :data-bs-title="'Categoría: ' + docente.categoria + ', Dedicación: ' + docente.dedicacion"
                                                      :style="'font-size: 9px; background-color: ' + docente.color_condicion">
                                                    @{{ docente.condicion.substr(0,1) }}
                                                </span>
                                            </td>
                                            <td>@{{ docente.nombre }}</td>
                                            <td>
                                                <a :href="'/trabajador/' + docente.codigo + '/carga/'+ semestre" target="_blank"
                                                   class="btn btn-sm btn-icon btn-success"
                                                   data-bs-toggle="tooltip" data-bs-placement="top" title="Ver carga">
                                                    <i class="pli-folder-open"></i>
                                                </a>
                                            </td>
                                            <td>
                                                <a :href="'/trabajador/' + docente.codigo + '/horario/'+ semestre" target="_blank"
                                                   class="btn btn-sm btn-icon btn-danger"
                                                   data-bs-toggle="tooltip" data-bs-placement="top" title="Ver horario">
                                                    <i class="pli-calendar"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="row" v-else>
                        <div class="col-12">
                            <div class="alert alert-info mb-0">
                                Debe seleccionar un departamento académico y hacer clic en <strong>Seleccionar.</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('css')
    <style>
        #page-title, .breadcrumb { padding: 0; margin: 0; }
        .table td, .table th { vertical-align: middle !important; }
    </style>
    <link rel="stylesheet" href="{{ asset('css/plugins/select2.css') }}">
@endsection

@section('js')
    <script src="{{ asset('js/plugins/lodash.js') }}"></script>
    <script src="{{ asset('js/plugins/select2.js') }}"></script>
    <script>
        (function() {
            const token = document.head.querySelector('meta[name="csrf-token"]');
            if (token) axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content;
            axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

            Vue.createApp({
                data() {
                    return {
                        docentes: [],
                        departamento: 0,
                        semestre: '{{ config('settings.semestre') }}',
                        filtro: 1,
                        loading: false
                    };
                },
                mounted() {
                    const vm = this;
                    vm.$nextTick(function() {
                        const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
                        if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
                            [...tooltipTriggerList].map(el => new bootstrap.Tooltip(el));
                        }
                    });
                },
                methods: {
                    fetchDocentes() {
                        if (this.departamento === 0) return;
                        this.loading = true;
                        const vm = this;
                        axios.get('/api/departamento/' + this.departamento + '/carga', { params: { semestre: this.semestre } })
                            .then(function(response) {
                                vm.docentes = response.data || [];
                                vm.loading = false;
                                vm.$nextTick(function() {
                                    const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
                                    if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
                                        [...tooltipTriggerList].map(el => new bootstrap.Tooltip(el));
                                    }
                                });
                            })
                            .catch(function() {
                                vm.loading = false;
                                if (typeof Swal !== 'undefined') Swal.fire('Error', 'No se pudo cargar', 'error');
                                else alert('No se pudo cargar');
                            });
                    }
                },
                computed: {
                    docentes_nombrados() {
                        const n = _.countBy(this.docentes, d => d.condicion === 'NOMBRADO');
                        return n.true || 0;
                    },
                    docentes_contratados() {
                        const n = _.countBy(this.docentes, d => d.condicion === 'CONTRATADO');
                        return n.true || 0;
                    }
                }
            }).mount('#app');
        })();
    </script>
@endsection
