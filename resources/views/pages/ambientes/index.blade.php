@extends('layouts.nifty3.app')
@section('pagetitle', 'Ambientes')

@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="#">Maestros</a></li>
            <li class="breadcrumb-item active" aria-current="page">Ambientes</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Ambientes</h1>
    <p class="lead">Catálogo de ambientes físicos.</p>
@endsection

@section('content')
    <div class="row g-3" id="app">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="card-title mb-0">Listado de ambientes</h5>
                        <div>
                            <a href="{{ route('ambientes.asignacion.index') }}" class="btn btn-outline-primary btn-sm">Asignación</a>
                            <a href="{{ route('ambientes.reporte.index') }}" class="btn btn-outline-secondary btn-sm">Reporte PDF</a>
                            <a href="{{ route('ambientes.create') }}" class="btn btn-primary btn-sm">Nuevo ambiente</a>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-12 col-md-6 col-lg-4">
                            <input type="search" class="form-control" v-model="filtro"
                                   placeholder="Buscar por código, descripción, tipo, lugar...">
                        </div>
                        <div class="col-12 col-md-auto d-flex align-items-center">
                            <small class="text-muted" v-if="filtro">
                                <span v-text="ambientesFiltrados.length"></span> de <span v-text="ambientes.length"></span> ambientes
                            </small>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-sm align-middle">
                            <thead>
                                <tr>
                                    <th>Sede</th>
                                    <th>Código</th>
                                    <th>Descripción</th>
                                    <th class="text-center">Capacidad</th>
                                    <th>Tipo</th>
                                    <th>Lugar</th>
                                    <th>Pabellón</th>
                                    <th class="text-center">Activo</th>
                                    <th class="text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="item in ambientesFiltrados" :key="item.sede + '-' + item.ambiente">
                                    <td v-text="item.sede"></td>
                                    <td class="fw-semibold" v-text="item.ambiente"></td>
                                    <td v-text="item.descripcion"></td>
                                    <td class="text-center" v-text="item.capacidad"></td>
                                    <td v-text="item.tipo"></td>
                                    <td v-text="item.lugar"></td>
                                    <td v-text="item.pabellon"></td>
                                    <td class="text-center">
                                        <span class="badge" :class="item.activo ? 'bg-success' : 'bg-secondary'"
                                              v-text="item.activo ? 'Sí' : 'No'"></span>
                                    </td>
                                    <td class="text-center text-nowrap">
                                        <a :href="item.editUrl" class="btn btn-sm btn-outline-primary">Editar</a>
                                        <button type="button" class="btn btn-sm btn-outline-danger"
                                                @click="eliminar(item)">Eliminar</button>
                                    </td>
                                </tr>
                                <tr v-if="ambientes.length === 0">
                                    <td colspan="9" class="text-center text-muted">No hay ambientes registrados.</td>
                                </tr>
                                <tr v-else-if="ambientesFiltrados.length === 0">
                                    <td colspan="9" class="text-center text-muted">No hay resultados para la búsqueda.</td>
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
            var token = document.head.querySelector('meta[name="token"]');
            if (token) {
                axios.defaults.headers.common['X-CSRF-TOKEN'] = token.getAttribute('value');
            }
            axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

            Vue.createApp({
                data: function() {
                    return {
                        filtro: '',
                        ambientes: {!! json_encode($ambientesJson) !!}
                    };
                },
                computed: {
                    ambientesFiltrados: function() {
                        var termino = this.filtro.trim().toLowerCase();
                        if (!termino) {
                            return this.ambientes;
                        }
                        return this.ambientes.filter(function(item) {
                            return [
                                item.sede,
                                item.ambiente,
                                item.descripcion,
                                item.tipo,
                                item.lugar,
                                item.pabellon,
                                String(item.capacidad)
                            ].join(' ').toLowerCase().indexOf(termino) !== -1;
                        });
                    }
                },
                methods: {
                    eliminar: function(item) {
                        if (!confirm('¿Eliminar el ambiente ' + item.ambiente + '?')) {
                            return;
                        }
                        var vm = this;
                        axios.delete('/api/ambientes/' + encodeURIComponent(item.sede) + '/' + encodeURIComponent(item.ambiente))
                            .then(function() {
                                vm.ambientes = vm.ambientes.filter(function(a) {
                                    return !(a.sede === item.sede && a.ambiente === item.ambiente);
                                });
                            })
                            .catch(function() {
                                if (typeof Swal !== 'undefined') {
                                    Swal.fire('Error', 'No se pudo eliminar el ambiente', 'error');
                                }
                            });
                    }
                }
            }).mount('#app');
        })();
    </script>
@endsection
