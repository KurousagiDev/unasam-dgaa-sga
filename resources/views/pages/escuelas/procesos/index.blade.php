@extends('layouts.nifty3.app')
@section('pagetitle', 'Procesos por escuela - ' . $semestre)

@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="#">Escuelas</a></li>
            <li class="breadcrumb-item active" aria-current="page">Procesos por escuela</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Procesos por escuela</h1>
    <p class="lead">
        Matriz de procesos habilitados por escuela y semestre. Un proceso está activo cuando existe registro con permitido = 1.
    </p>
@endsection

@section('content')
    <div class="row g-3" id="app">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Asignación de procesos</h5>

                    <form class="row g-3 align-items-center mb-4" id="form_semestre" method="GET"
                          action="{{ route('escuelas.procesos.index') }}">
                        <div class="col-12 col-sm-4 col-md-3">
                            <div class="form-floating">
                                <select class="form-select" id="semestres" aria-label="Semestre" name="semestre"
                                        onchange="document.getElementById('form_semestre').submit();">
                                    @foreach ($semestres as $s)
                                        <option value="{{ $s->Semestre }}"
                                            {{ $s->Semestre === $semestre ? 'selected' : '' }}>
                                            {{ $s->nombre_completo }}
                                        </option>
                                    @endforeach
                                </select>
                                <label for="semestres">Semestre</label>
                            </div>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-sm align-middle" style="font-size: 12px">
                            <thead>
                                <tr>
                                    <th rowspan="2" class="align-middle" style="min-width: 180px">Escuela</th>
                                    @foreach ($procesos as $proceso)
                                        <th class="text-center" style="min-width: 110px">
                                            <div class="fw-semibold">{{ $proceso->id }}. {{ $proceso->nombre }}</div>
                                        </th>
                                    @endforeach
                                </tr>
                                <tr>
                                    @foreach ($procesos as $proceso)
                                        <th class="text-center p-1">
                                            <button type="button"
                                                    class="btn btn-xs btn-outline-success btn-sm py-0 px-1"
                                                    :disabled="guardando"
                                                    @click="toggleBloque({{ $proceso->id }}, 1, '{{$proceso->id . '. ' . $proceso->nombre}}')">
                                                Todos
                                            </button>
                                            <button type="button"
                                                    class="btn btn-xs btn-outline-danger btn-sm py-0 px-1"
                                                    :disabled="guardando"
                                                    @click="toggleBloque({{ $proceso->id }}, 0, '{{$proceso->id . '. ' . $proceso->nombre}}')">
                                                Ninguno
                                            </button>
                                        </th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($escuelas as $escuela)
                                    <tr>
                                        <td>
                                            <span class="fw-semibold">{{ $escuela->nombre }}</span>
                                            <br>
                                            <small class="text-muted">{{ $escuela->abreviatura }}</small>
                                        </td>
                                        @foreach ($procesos as $proceso)
                                            <td class="text-center p-1">
                                                <button type="button"
                                                        class="btn btn-sm w-100 py-1"
                                                        :class="estaActivo({{ $escuela->id }}, {{ $proceso->id }}) ? 'btn-success' : 'btn-light border'"
                                                        :disabled="guardando"
                                                        @click="toggle({{ $escuela->id }}, {{ $proceso->id }})"
                                                        title="Clic para cambiar">
                                                    <span v-if="estaActivo({{ $escuela->id }}, {{ $proceso->id }})">Activo</span>
                                                    <span v-else>Inactivo</span>
                                                </button>
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                                @if($escuelas->isEmpty())
                                    <tr>
                                        <td colspan="{{ $procesos->count() + 1 }}" class="text-center text-muted">
                                            No hay escuelas para el semestre seleccionado.
                                        </td>
                                    </tr>
                                @endif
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
                        semestre: {!! json_encode($semestre) !!},
                        asignaciones: {!! json_encode($asignaciones) !!},
                        escuelaIds: {!! json_encode(array_values($escuelas->pluck('id')->all())) !!},
                        guardando: false,
                        rutas: {
                            toggle: {!! json_encode(url('/api/escuelas/procesos')) !!},
                            toggleBloque: {!! json_encode(route('api.escuelas.procesos.toggle_bloque')) !!}
                        }
                    };
                },
                methods: {
                    estaActivo: function(escuelaId, procesoId) {
                        return !!(this.asignaciones[escuelaId] && this.asignaciones[escuelaId][procesoId]);
                    },
                    setActivo: function(escuelaId, procesoId, valor) {
                        var asignaciones = this.asignaciones;
                        if (!asignaciones[escuelaId]) {
                            asignaciones[escuelaId] = {};
                        }
                        asignaciones[escuelaId][procesoId] = valor;
                        this.asignaciones = JSON.parse(JSON.stringify(asignaciones));
                    },
                    toggle: function(escuelaId, procesoId) {
                        var vm = this;
                        var nuevoValor = !vm.estaActivo(escuelaId, procesoId);
                        vm.guardando = true;

                        axios.patch(vm.rutas.toggle + '/' + escuelaId + '/toggle', {
                            semestre: vm.semestre,
                            proceso_id: procesoId,
                            permitido: nuevoValor ? 1 : 0
                        }).then(function(response) {
                            vm.setActivo(escuelaId, procesoId, response.data.permitido);
                            vm.guardando = false;
                        }).catch(function() {
                            if (typeof swal !== 'undefined') {
                                swal('Error', 'No se pudo actualizar el proceso', 'error');
                            }
                            vm.guardando = false;
                        });
                    },
                    toggleBloque: function(procesoId, permitido, nombreProceso) {
                        var vm = this;
                        var mensaje = '¿' + (permitido ? 'Activar' : 'Desactivar') + ' el proceso "' + nombreProceso + '" en todas las escuelas visibles?';

                        if (!confirm(mensaje)) {
                            return;
                        }

                        vm.guardando = true;

                        axios.patch(vm.rutas.toggleBloque, {
                            semestre: vm.semestre,
                            proceso_id: procesoId,
                            permitido: permitido
                        }).then(function(response) {
                            vm.escuelaIds.forEach(function(escuelaId) {
                                vm.setActivo(escuelaId, procesoId, response.data.permitido);
                            });
                            vm.guardando = false;
                        }).catch(function() {
                            if (typeof swal !== 'undefined') {
                                swal('Error', 'No se pudo actualizar el proceso en bloque', 'error');
                            }
                            vm.guardando = false;
                        });
                    }
                }
            }).mount('#app');
        })();
    </script>
@endsection
