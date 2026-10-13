@extends('layouts.nifty3.app')
@section('pagetitle', 'Fórmulas vencidas por escuela')

@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Inicio</a></li>
            <li class="breadcrumb-item"><a href="{{ route('escuelas.accesos.index') }}">Escuelas</a></li>
            <li class="breadcrumb-item active" aria-current="page">Fórmulas vencidas</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Fórmulas vencidas por escuela</h1>
    <p class="lead mb-0">
        Consolidado de fórmulas hoja vencidas y reprogramadas (habilitadas) — semestre {{ $semestre }}
    </p>
@endsection

@section('content')
    <div class="row g-3" id="app">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row g-2 align-items-end mb-3">
                        <div class="col-md-3">
                            <label for="semestre" class="form-label">Semestre</label>
                            <input type="text" class="form-control" id="semestre" v-model="semestre">
                        </div>
                        <div class="col-md-2">
                            <a :href="'{{ route('escuelas.formulas_vencidas.index') }}?semestre=' + encodeURIComponent(semestre)"
                               class="btn btn-secondary w-100">
                                Filtrar
                            </a>
                        </div>
                        <div class="col-md-7">
                            <div class="d-flex flex-wrap gap-3 justify-content-md-end small text-muted">
                                <span>Escuelas: <strong class="text-body" v-text="totales.escuelas"></strong></span>
                                <span>Con vencidas: <strong class="text-body" v-text="totales.con_vencidas"></strong></span>
                                <span>Vencidas: <strong class="text-danger" v-text="totales.vencidas"></strong></span>
                                <span>Reprogramadas: <strong class="text-success" v-text="totales.reprogramadas"></strong></span>
                            </div>
                        </div>
                    </div>

                    <div class="row g-2 align-items-end mb-3">
                        <div class="col-md-8">
                            <label for="busqueda" class="form-label">Buscar escuela</label>
                            <input type="search" class="form-control" id="busqueda"
                                   v-model.trim="busqueda" placeholder="Nombre o código…">
                        </div>
                        <div class="col-md-4 text-md-end">
                            <span class="text-muted small"
                                  v-text="filasFiltradas.length + ' de ' + filas.length"></span>
                        </div>
                    </div>

                    <div v-if="!filas.length" class="alert alert-info mb-0">
                        No hay escuelas asociadas a su usuario.
                    </div>

                    <div v-else-if="!filasFiltradas.length" class="alert alert-warning mb-0">
                        Ninguna escuela coincide con la búsqueda.
                    </div>

                    <div class="table-responsive" v-else>
                        <table class="table table-bordered table-sm table-hover align-middle">
                            <thead class="table-light">
                            <tr>
                                <th>Escuela</th>
                                <th class="text-center" style="width: 8rem">Código</th>
                                <th class="text-center" style="width: 10rem">Fórmulas vencidas</th>
                                <th class="text-center" style="width: 10rem">Reprogramadas</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr v-for="fila in filasFiltradas" :key="fila.id">
                                <td>
                                    <a :href="fila.url" class="fw-semibold text-decoration-none"
                                       v-text="fila.nombre"></a>
                                </td>
                                <td class="text-center text-muted small" v-text="fila.escuela_id"></td>
                                <td class="text-center">
                                    <span class="badge"
                                          :class="fila.vencidas > 0 ? 'bg-danger' : 'bg-secondary'"
                                          v-text="fila.vencidas"></span>
                                </td>
                                <td class="text-center">
                                    <span class="badge"
                                          :class="fila.reprogramadas > 0 ? 'bg-success' : 'bg-secondary'"
                                          v-text="fila.reprogramadas"></span>
                                </td>
                            </tr>
                            </tbody>
                            <tfoot class="table-light">
                            <tr>
                                <th colspan="2" class="text-end">Totales</th>
                                <th class="text-center" v-text="totales.vencidas"></th>
                                <th class="text-center" v-text="totales.reprogramadas"></th>
                            </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        Vue.createApp({
            data: function () {
                return {
                    semestre: {!! json_encode($semestre) !!},
                    busqueda: '',
                    filas: {!! json_encode(array_values($filas)) !!},
                    totales: {!! json_encode($totales) !!}
                };
            },
            computed: {
                filasFiltradas: function () {
                    var q = (this.busqueda || '').toLowerCase();
                    if (!q) {
                        return this.filas;
                    }
                    return this.filas.filter(function (fila) {
                        return (String(fila.nombre || '') + ' ' + String(fila.escuela_id || ''))
                            .toLowerCase()
                            .indexOf(q) !== -1;
                    });
                }
            }
        }).mount('#app');
    </script>
@endsection
