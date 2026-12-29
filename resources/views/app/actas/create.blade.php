@extends('layouts.nifty3.app')
@section('pagetitle', 'Actas')

@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Inicio</a></li>
            <li class="breadcrumb-item">Actas</li>
            <li class="breadcrumb-item active" aria-current="page">Listado</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Transferencia de actas para validación y llenado de sustitutorios y aplazados</h1>
    <p class="lead mb-0">Índice de actas disponibles · Semestre {{ $semestre }}</p>
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('css/plugins/datatables.css') }}">
    <style>
        #table_actas th {
            text-align: center;
            vertical-align: middle;
        }
    </style>
@endsection

@section('content')
    <div class="card" id="app">
        <div class="card-header">
            <h5 class="card-title mb-0">
                Índice de actas disponibles
                <span class="text-muted fw-normal">· Semestre: @{{ semestre }}</span>
            </h5>
        </div>
        <div class="card-body">
            <div class="row g-3 align-items-end">
                <form action="" class="col-12 col-lg-8">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-6 col-8">
                            <input type="hidden" v-model="semestre" value="{{ $semestre }}">
                            <label for="semestre" class="form-label">Semestre</label>
                            <select name="semestre" id="semestre" v-model="semestre" class="form-select">
                                @foreach($semestres as $item)
                                    <option value="{{ $item->Semestre }}">{{ $item->Semestre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 col-4">
                            <button class="btn btn-outline-primary" type="submit">
                                Seleccionar
                            </button>
                        </div>
                    </div>
                </form>
                @if(user()->administrador())
                <div class="col-12 col-lg-4">
                    <form method="POST" action="{{ route('actas.store') }}">
                        {{ csrf_field() }}
                        <input type="hidden" name="semestre" value="{{ $semestre }}">
                        <button class="btn btn-info" type="submit">
                            Aperturar aprobación de actas para docentes
                        </button>
                    </form>
                </div>
                @endif
            </div>

            <hr>

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <h5 class="mb-0">Lista de cursos programados en el semestre</h5>
                <div class="btn-group" role="group" aria-label="Filtro de validación">
                    <button type="button" class="btn btn-sm"
                            :class="filtro === 'todos' ? 'btn-primary' : 'btn-outline-primary'"
                            v-on:click="aplicarFiltro('todos')">
                        Ver todo (@{{ totales.todos }})
                    </button>
                    <button type="button" class="btn btn-sm"
                            :class="filtro === 'validados' ? 'btn-success' : 'btn-outline-success'"
                            v-on:click="aplicarFiltro('validados')">
                        Solo validados (@{{ totales.validados }})
                    </button>
                    <button type="button" class="btn btn-sm"
                            :class="filtro === 'pendientes' ? 'btn-warning' : 'btn-outline-warning'"
                            v-on:click="aplicarFiltro('pendientes')">
                        Pendientes de validación (@{{ totales.pendientes }})
                    </button>
                </div>
            </div>

            @if(user()->administrador())
                <div class="table-responsive">
                    <table class="table table-bordered table-hover table-sm align-middle" id="table_actas"
                           style="font-size: 12px" data-page-length="25">
                        <thead class="table-light">
                        <tr>
                            <th>Codigo</th>
                            <th>Escuela</th>
                            <th>Curricula</th>
                            <th>Curso</th>
                            <th>Ciclo</th>
                            <th>Mat</th>
                            <th>Tipo</th>
                            <th>Nombre</th>
                            <th>Dep.</th>
                            <th>Docente</th>
                            <th>Acta transferida</th>
                            <th>Validado</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr v-for="curso in cursos" :key="curso.CursoProgramado">
                            <td>
                                <a :href="'/nota/'+curso.CursoProgramado+'/edit'"
                                   target="_blank">@{{ curso.CursoProgramado }}</a>
                            </td>
                            <td>@{{ curso.nombre_escuela }}</td>
                            <td>@{{ curso.curricula }}</td>
                            <td>@{{ curso.curso }}</td>
                            <td>@{{ curso.ciclo }}</td>
                            <td>@{{ curso.Matriculado }}</td>
                            <td>@{{ curso.tipo }}</td>
                            <td>
                                <a :href="'/trabajador/'+curso.TrabajadorTeoria+'/nota'"
                                   target="_blank">@{{ curso.nombre }}</a>
                            </td>
                            <td>@{{ curso.departamento_academico }}</td>
                            <td>
                                <a :href="'/trabajador/'+curso.TrabajadorTeoria+'/nota'"
                                   target="_blank">@{{ curso.docente }}</a>
                            </td>
                            <td>
                                <span class="badge bg-success" v-if="curso.acta">Transferido</span>
                                <span class="badge bg-danger" v-else>No transferido</span>
                            </td>
                            <td>
                                <div v-if="curso.acta">
                                    <span class="badge bg-success" v-if="curso.acta.aprobado">Validado</span>
                                    <span class="badge bg-danger" v-else>No validado</span>
                                </div>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered table-hover table-sm align-middle" id="table_actas"
                           style="font-size: 12px" data-page-length="25">
                        <thead class="table-light">
                        <tr>
                            <th>Escuela</th>
                            <th>Curricula</th>
                            <th>Curso</th>
                            <th>Ciclo</th>
                            <th>Mat</th>
                            <th>Tipo</th>
                            <th>Nombre</th>
                            <th>Dep.</th>
                            <th>Docente</th>
                            <th>Acta transferida</th>
                            <th>Validado</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr v-for="curso in cursos" :key="curso.CursoProgramado">
                            <td>@{{ curso.nombre_escuela }}</td>
                            <td>@{{ curso.curricula }}</td>
                            <td>@{{ curso.curso }}</td>
                            <td>@{{ curso.ciclo }}</td>
                            <td>@{{ curso.Matriculado }}</td>
                            <td>@{{ curso.tipo }}</td>
                            <td>
                                <a v-if="curso.acta && curso.acta.codigo" class="btn-link"
                                   :href="'/res/actas/'+curso.acta.codigo+'.pdf'"
                                   target="_blank">@{{ curso.nombre }}</a>
                                <span v-else>@{{ curso.nombre }}</span>
                            </td>
                            <td>@{{ curso.departamento_academico }}</td>
                            <td>@{{ curso.docente }}</td>
                            <td>
                                <span class="badge bg-success" v-if="curso.acta">Transferido</span>
                                <span class="badge bg-danger" v-else>No transferido</span>
                            </td>
                            <td>
                                <div v-if="curso.acta">
                                    <span class="badge bg-success" v-if="curso.acta.aprobado">Validado</span>
                                    <span class="badge bg-danger" v-else>No validado</span>
                                </div>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection

@section('js')
    <!-- DATATABLES -->
    <link
        href="https://cdn.datatables.net/v/bs5/jq-3.7.0/jszip-3.10.1/dt-1.13.6/b-2.4.1/b-colvis-2.4.1/b-html5-2.4.1/datatables.min.css"
        rel="stylesheet">
    <script
        src="https://cdn.datatables.net/v/bs5/jq-3.7.0/jszip-3.10.1/dt-1.13.6/b-2.4.1/b-colvis-2.4.1/b-html5-2.4.1/datatables.min.js">
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <script>
        function iniciarTablaActas() {
            if (window.tablaActas) {
                window.tablaActas.destroy();
                window.tablaActas = null;
            }
            window.tablaActas = new DataTable('#table_actas', {
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json',
                },
                buttons: [
                    'copy', 'excelHtml5', 'pdf'
                ],
                dom: 'lBfrtip',
            });
        }

        Vue.createApp({
            data: function () {
                return {
                    cursos: [],
                    semestre: '{{ $semestre }}',
                    filtro: 'pendientes',
                    totales: {
                        todos: 0,
                        validados: 0,
                        pendientes: 0
                    }
                };
            },
            mounted: function () {
                this.fetchCursos();
            },
            methods: {
                aplicarFiltro: function (filtro) {
                    if (this.filtro === filtro) {
                        return;
                    }
                    this.filtro = filtro;
                    this.fetchCursos();
                },
                fetchCursos: function () {
                    var vm = this;
                    axios.get('/actas', {
                        params: {
                            semestre: this.semestre,
                            filtro: this.filtro
                        }
                    }).then(function (response) {
                        if (window.tablaActas) {
                            window.tablaActas.destroy();
                            window.tablaActas = null;
                        }
                        vm.cursos = response.data.cursos;
                        vm.totales = response.data.totales || vm.totales;
                        vm.$nextTick(function () {
                            iniciarTablaActas();
                        });
                    }).catch(function (error) {
                        var mensaje = 'No se pudo cargar el listado de actas';
                        if (error.response && error.response.data) {
                            mensaje = error.response.data.msg || error.response.data.message || mensaje;
                        }
                        Swal.fire('Error', mensaje, 'error');
                    });
                }
            }
        }).mount('#app');
    </script>
@endsection
