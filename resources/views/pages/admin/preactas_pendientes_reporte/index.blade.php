@extends('layouts.nifty3.app')
@section('pagetitle', 'Preactas no validadas por escuela')

@php
    $base = $totales['cursos_programados'] > 0 ? $totales['cursos_programados'] : 1;
    $pctTransferidas = round(100 * $totales['actas_transferidas'] / $base, 2);
    $pctFormulas = round(100 * $totales['formulas'] / $base, 2);
    $pctSilabos = round(100 * $totales['silabos'] / $base, 2);
@endphp

@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Inicio</a></li>
            <li class="breadcrumb-item"><a href="{{ route('escuelas.accesos.index') }}">Escuelas</a></li>
            <li class="breadcrumb-item active" aria-current="page">Preactas no validadas</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Preactas no validadas por escuela</h1>
    <p class="lead mb-0">
        Consolidado de cursos programados cuya preacta aún no está validada — semestre {{ $semestre }}
    </p>
@endsection

@section('css')
    <style>
        .kpi-indicador .kpi-valor {
            font-size: 1.75rem;
            font-weight: 700;
            line-height: 1.2;
        }
    </style>
@endsection

@section('content')
    <div class="row g-3">
        <div class="col-12">
            <div class="row g-3">
                <div class="col-6 col-xl">
                    <div class="card kpi-indicador h-100">
                        <div class="card-body">
                            <p class="text-muted small text-uppercase fw-semibold mb-1">Cursos programados</p>
                            <div class="kpi-valor">{{ $totales['cursos_programados'] }}</div>
                            <p class="text-muted small mb-0">Base del semestre</p>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-xl">
                    <div class="card kpi-indicador h-100">
                        <div class="card-body">
                            <p class="text-muted small text-uppercase fw-semibold mb-1">Preactas no validadas</p>
                            <div class="kpi-valor">{{ $totales['no_validadas'] }}</div>
                            <p class="text-muted small mb-2">{{ $totales['no_transferidas'] }} sin transferir · {{ $totales['transferidas_sin_validar'] }} transferidas</p>
                            <div class="progress" role="progressbar"
                                 aria-valuenow="{{ $totales['cursos_programados'] > 0 ? round(100 * $totales['no_validadas'] / $base, 2) : 0 }}"
                                 aria-valuemin="0" aria-valuemax="100">
                                <div class="progress-bar bg-warning"
                                     style="width: {{ $totales['cursos_programados'] > 0 ? round(100 * $totales['no_validadas'] / $base, 2) : 0 }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-xl">
                    <div class="card kpi-indicador h-100">
                        <div class="card-body">
                            <p class="text-muted small text-uppercase fw-semibold mb-1">Actas transferidas</p>
                            <div class="kpi-valor">{{ $totales['actas_transferidas'] }}</div>
                            <p class="text-muted small mb-2">{{ $pctTransferidas }}%</p>
                            <div class="progress" role="progressbar" aria-valuenow="{{ $pctTransferidas }}" aria-valuemin="0" aria-valuemax="100">
                                <div class="progress-bar bg-info" style="width: {{ $pctTransferidas }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-xl">
                    <div class="card kpi-indicador h-100">
                        <div class="card-body">
                            <p class="text-muted small text-uppercase fw-semibold mb-1">Fórmulas registradas</p>
                            <div class="kpi-valor">{{ $totales['formulas'] }}</div>
                            <p class="text-muted small mb-2">{{ $pctFormulas }}%</p>
                            <div class="progress" role="progressbar" aria-valuenow="{{ $pctFormulas }}" aria-valuemin="0" aria-valuemax="100">
                                <div class="progress-bar bg-primary" style="width: {{ $pctFormulas }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-xl">
                    <div class="card kpi-indicador h-100">
                        <div class="card-body">
                            <p class="text-muted small text-uppercase fw-semibold mb-1">Sílabos subidos</p>
                            <div class="kpi-valor">{{ $totales['silabos'] }}</div>
                            <p class="text-muted small mb-2">{{ $pctSilabos }}%</p>
                            <div class="progress" role="progressbar" aria-valuenow="{{ $pctSilabos }}" aria-valuemin="0" aria-valuemax="100">
                                <div class="progress-bar bg-warning" style="width: {{ $pctSilabos }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12" id="app">
            <div class="card">
                <div class="card-body">
                    <div class="row g-2 align-items-end mb-3">
                        <div class="col-md-3">
                            <label for="semestre" class="form-label">Semestre</label>
                            <select class="form-select" id="semestre" v-model="semestre">
                                @if (!$semestres->contains('Semestre', $semestre))
                                    <option value="{{ $semestre }}">{{ $semestre }}</option>
                                @endif
                                @foreach ($semestres as $item)
                                    <option value="{{ $item->Semestre }}">{{ $item->nombre_completo }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <a :href="'{{ route('escuelas.preactas_pendientes.index') }}?semestre=' + encodeURIComponent(semestre)"
                               class="btn btn-secondary w-100">
                                Filtrar
                            </a>
                        </div>
                        <div class="col-md-7">
                            <div class="d-flex flex-wrap gap-3 justify-content-md-end small text-muted">
                                <span>Escuelas: <strong class="text-body" v-text="totales.escuelas"></strong></span>
                                <span>Con pendientes: <strong class="text-body" v-text="totales.con_pendientes"></strong></span>
                                <span>No validadas: <strong class="text-warning" v-text="totales.no_validadas"></strong></span>
                                <span>Validadas: <strong class="text-success" v-text="totales.actas_validadas"></strong></span>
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
                                <th class="text-center" style="width: 8rem">Programados</th>
                                <th class="text-center" style="width: 9rem">No validadas</th>
                                <th class="text-center" style="width: 9rem">No transferidas</th>
                                <th class="text-center" style="width: 11rem">Transferidas sin validar</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr v-for="fila in filasFiltradas" :key="fila.id">
                                <td>
                                    <a :href="fila.url" class="fw-semibold text-decoration-none"
                                       v-text="fila.nombre"></a>
                                </td>
                                <td class="text-center text-muted small" v-text="fila.escuela_id"></td>
                                <td class="text-center" v-text="fila.programados"></td>
                                <td class="text-center">
                                    <span class="badge"
                                          :class="fila.no_validadas > 0 ? 'bg-warning text-dark' : 'bg-secondary'"
                                          v-text="fila.no_validadas"></span>
                                </td>
                                <td class="text-center">
                                    <span class="badge"
                                          :class="fila.no_transferidas > 0 ? 'bg-danger' : 'bg-secondary'"
                                          v-text="fila.no_transferidas"></span>
                                </td>
                                <td class="text-center">
                                    <span class="badge"
                                          :class="fila.transferidas_sin_validar > 0 ? 'bg-info' : 'bg-secondary'"
                                          v-text="fila.transferidas_sin_validar"></span>
                                </td>
                            </tr>
                            </tbody>
                            <tfoot class="table-light">
                            <tr>
                                <th colspan="2" class="text-end">Totales</th>
                                <th class="text-center">{{ $totales['cursos_programados'] }}</th>
                                <th class="text-center">{{ $totales['no_validadas'] }}</th>
                                <th class="text-center">{{ $totales['no_transferidas'] }}</th>
                                <th class="text-center">{{ $totales['transferidas_sin_validar'] }}</th>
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
