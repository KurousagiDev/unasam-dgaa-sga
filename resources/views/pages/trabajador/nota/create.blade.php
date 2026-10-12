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
                {{ $curso->datoscurso ? encode($curso->datoscurso->Nombre) : 'Crear' }}
            </li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Registrar notas</h1>
    <p class="lead mb-0">
        {{ $curso->datoscurso ? encode($curso->datoscurso->Nombre) : '' }}
    </p>
@endsection

@section('content')
    <div class="row g-3" id="app">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('trabajador.nota.store', $trabajador) }}"
                          method="POST"
                          id="form_notas_create"
                          @submit.prevent="saveNotas">
                        <input type="hidden" id="variables" value="{{ $variables }}">
                        <input type="hidden" id="notas" value="{{ $notas }}">

                        <div class="table-responsive">
                            <table class="table table-bordered table-sm align-middle mb-3">
                                <thead class="table-light">
                                <tr>
                                    <th>Alumno</th>
                                    <template v-for="(variable, vIdx) in variables" :key="'c-' + vIdx">
                                        <th v-for="(detalle, dIdx) in variable.detalles"
                                            :key="'cd-' + vIdx + '-' + dIdx"
                                            v-text="detalle.variable"></th>
                                        <th v-text="variable.descripcion"></th>
                                    </template>
                                    <th>Promedio final</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="(nota, nIdx) in notas"
                                    :key="'cn-' + nota.alumno"
                                    :class="{ 'table-success': getPromedioFinal(nota) >= 10.5 }">
                                    <td v-text="nota.nombre_alumno"></td>
                                    <template v-for="(variable, vIdx) in nota.variables" :key="'cnv-' + nIdx + '-' + vIdx">
                                        <td v-for="(detalle, dIdx) in variable.detalles"
                                            :key="'cnd-' + nIdx + '-' + vIdx + '-' + dIdx">
                                            <input v-if="detalle.tipo == 1"
                                                   type="number"
                                                   class="form-control form-control-sm"
                                                   v-model="detalle.valor"
                                                   min="0" step="0.01" max="20" required>
                                        </td>
                                        <td class="bg-light">
                                            <input v-if="variable.tipo == 1"
                                                   type="number"
                                                   class="form-control form-control-sm"
                                                   v-model="variable.valor"
                                                   min="0" step="0.01" max="20" required>
                                            <p v-else class="text-end fw-semibold mb-0">
                                                @{{ promedioVariable(variable.detalles).toFixed(2) }}
                                            </p>
                                        </td>
                                    </template>
                                    <td class="text-end fw-semibold">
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
                    saving: false,
                    storeUrl: '{{ route('trabajador.nota.store', $trabajador) }}',
                    indexUrl: '{{ route('trabajador.nota.index', $trabajador) }}'
                };
            },
            mounted: function () {
                var variablesEl = document.getElementById('variables');
                var notasEl = document.getElementById('notas');
                this.variables = JSON.parse(variablesEl.value);
                this.notas = JSON.parse(notasEl.value);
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
                    axios.post(self.storeUrl, { notas: self.notas })
                        .then(function () {
                            Swal.fire({
                                icon: 'success',
                                title: 'Correcto',
                                text: 'Notas registradas',
                                timer: 2000,
                                showConfirmButton: false
                            }).then(function () {
                                window.location.href = self.indexUrl;
                            });
                        })
                        .catch(function (error) {
                            var message = (error.response && error.response.data && error.response.data.message)
                                ? error.response.data.message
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
