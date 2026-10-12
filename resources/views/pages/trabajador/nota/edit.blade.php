@extends('layouts.nifty3.app')
@section('pagetitle', 'Ingreso de notas')

@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Inicio</a></li>
            <li class="breadcrumb-item">
                <a href="{{ route('trabajador.show', $trabajador) }}">{{ encode($trabajador->NombreCompleto) }}</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('trabajador.nota.index', $trabajador) }}">Notas</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">
                {{ encode(isset($curso->nombre_curso) ? $curso->nombre_curso : ($curso->datoscurso ? $curso->datoscurso->Nombre : 'Editar')) }}
                @if(!empty($curso->seccion))
                    — Sec. {{ $curso->seccion }}
                @endif
            </li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Ingreso de notas</h1>
    <p class="lead mb-0">
        {{ isset($curso->nombre_escuela) ? $curso->nombre_escuela : '' }}
    </p>
@endsection

@section('content')
    <div class="row g-3" id="app">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    @if(user()->administrador())
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" id="modificableAdmin" v-model="modificable_admin">
                            <label class="form-check-label" for="modificableAdmin">Todo modificable</label>
                        </div>
                    @endif
                    <form action="{{ route('trabajador.nota.update', [$trabajador, $curso->CursoProgramado]) }}"
                          method="POST"
                          id="form_notas"
                          @submit.prevent="saveNotas">
                        {{ method_field('PUT') }}
                        <input type="hidden" id="variables" value="{{ $variables }}">
                        <input type="hidden" id="notas" value="{{ $notas }}">

                        <div class="table-responsive">
                            <table class="table table-bordered table-sm align-middle mb-3" id="table_notas_edit">
                                <thead class="table-light">
                                <tr>
                                    <th rowspan="2">Código</th>
                                    <th rowspan="2">Alumno</th>
                                    <template v-for="(variable, vIdx) in variables" :key="'vh-' + vIdx">
                                        <th v-if="variable.detalles && variable.detalles.length > 0"
                                            :colspan="variable.detalles.length"
                                            class="text-center small"
                                            v-text="variable.descripcion"></th>
                                        <th rowspan="2" class="text-center">
                                            <span v-text="variable.variable"></span>
                                        </th>
                                    </template>
                                    <th rowspan="2" class="text-center">P.Final</th>
                                </tr>
                                <tr>
                                    <template v-for="(variable, vIdx) in variables" :key="'vd-' + vIdx">
                                        <th v-for="(detalle, dIdx) in variable.detalles"
                                            :key="'dd-' + vIdx + '-' + dIdx"
                                            class="text-center text-nowrap small"
                                            v-text="detalle.variable"></th>
                                    </template>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="(nota, nIdx) in notas"
                                    :key="'n-' + nota.alumno"
                                    :class="{ 'table-success': getPromedioFinal(nota) >= 10.5 }">
                                    <td class="small" v-text="nota.alumno"></td>
                                    <td class="small text-nowrap" v-text="nota.nombre_alumno"></td>
                                    <template v-for="(variable, vIdx) in nota.variables" :key="'nv-' + nIdx + '-' + vIdx">
                                        <td v-for="(detalle, dIdx) in variable.detalles"
                                            :key="'nd-' + nIdx + '-' + vIdx + '-' + dIdx"
                                            class="p-1">
                                            <input v-if="detalle.tipo == 1"
                                                   type="number"
                                                   class="form-control form-control-sm text-end"
                                                   v-model="detalle.valor"
                                                   :disabled="nota.inhabilitado && !modificable_admin"
                                                   min="0" step="0.01" max="20">
                                        </td>
                                        <td class="p-1 bg-light">
                                            <input v-if="variable.tipo == 1"
                                                   type="number"
                                                   class="form-control form-control-sm text-end"
                                                   v-model="variable.valor"
                                                   :disabled="nota.inhabilitado && !modificable_admin"
                                                   min="0" step="0.01" max="20">
                                            <p v-else class="text-end fw-semibold mb-0 small px-1">
                                                @{{ promedioVariable(variable.detalles).toFixed(2) }}
                                            </p>
                                        </td>
                                    </template>
                                    <td class="text-end fw-semibold small text-nowrap bg-secondary-subtle">
                                        @{{ getPromedioFinal(nota).toFixed(2) }}
                                        | @{{ Math.round(getPromedioFinal(nota)) }}
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>

                        <button type="submit" class="btn btn-primary" :disabled="saving">
                            <i class="pli-disk me-1"></i>
                            Guardar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('css')
    <style>
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        #table_notas_edit th {
            vertical-align: middle;
            text-align: center;
        }
    </style>
@endsection

@section('js')
    <script>
        var token = document.head.querySelector('meta[name="token"]');
        if (token) {
            axios.defaults.headers.common['X-CSRF-TOKEN'] = token.getAttribute('value');
        }
        axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

        Vue.createApp({
            data: function () {
                return {
                    variables: [],
                    notas: [],
                    modificable_admin: false,
                    saving: false,
                    updateUrl: '{{ route('trabajador.nota.update', [$trabajador, $curso->CursoProgramado]) }}'
                };
            },
            mounted: function () {
                var variablesEl = document.getElementById('variables');
                var notasEl = document.getElementById('notas');
                this.variables = JSON.parse(variablesEl.value);
                this.notas = JSON.parse(notasEl.value);
                this.notas.forEach(function (nota) {
                    (nota.variables || []).forEach(function (variable) {
                        if (variable.tipo == 1 && parseFloat(variable.valor) >= 21) {
                            variable.valor = '';
                        }
                        (variable.detalles || []).forEach(function (detalle) {
                            if (parseFloat(detalle.valor) >= 21) {
                                detalle.valor = '';
                            }
                        });
                    });
                });
                variablesEl.remove();
                notasEl.remove();
            },
            methods: {
                promedioVariable: function (variable) {
                    var peso = 0;
                    var valor = 0;
                    for (var i in variable) {
                        peso = parseFloat(variable[i].peso) + peso;
                        valor = valor + (variable[i].peso * (parseFloat(variable[i].valor) || 0));
                    }
                    if (!peso) {
                        return 0;
                    }
                    return valor / peso;
                },
                getPromedioFinal: function (nota) {
                    var variables = nota.variables;
                    for (var i in variables) {
                        if (variables[i].tipo != 1) {
                            variables[i].valor = this.promedioVariable(variables[i].detalles);
                        }
                    }
                    return this.promedioVariable(variables);
                },
                saveNotas: function () {
                    var self = this;
                    self.saving = true;
                    axios.put(self.updateUrl, { notas: self.notas })
                        .then(function (response) {
                            var message = (response.data && response.data.message) ? response.data.message : 'Notas guardadas';
                            Swal.fire({ icon: 'success', title: 'Correcto', text: message, timer: 2500, showConfirmButton: false });
                        })
                        .catch(function (error) {
                            var message = (error.response && error.response.data && (error.response.data.message || error.response.data[0]))
                                ? (error.response.data.message || error.response.data[0])
                                : 'No se pudo guardar';
                            Swal.fire({ icon: 'error', title: 'Error', text: message });
                        })
                        .finally(function () {
                            self.saving = false;
                        });
                }
            }
        }).mount('#app');
    </script>
@endsection
