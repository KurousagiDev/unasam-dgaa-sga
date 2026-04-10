@extends('layouts.nifty3.app')
@section('pagetitle', 'Validación de matrículas - ' . $escuela->nombre . ' - ' . $semestre)
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent p-0">
            <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none">Inicio</a></li>
            <li class="breadcrumb-item"><a href="{{ url('/escuela') }}" class="text-decoration-none">Escuela</a></li>
            <li class="breadcrumb-item">{{ $escuela->nombre }}</li>
            <li class="breadcrumb-item active" aria-current="page">{{ $semestre }}</li>
        </ol>
    </nav>
    <h1 class="page-title mb-1 mt-3 display-6 fw-bold">Validación de matrículas</h1>
    <p class="lead mb-0">{{ $escuela->nombre }} - {{ $semestre }}</p>
@endsection
@section('content')
    <div class="row" id="app" data-target="#app">
        <div class="col-12">
            <div class="card border">
                <div class="card-header">
                    <h5 class="card-title mb-0">Matrículas registradas</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label fw-normal" for="escuela_id">Escuela</label>
                            <select class="form-select" name="escuela_id" id="escuela_id" v-model="escuela_id">
                                @foreach ($escuelas as $e)
                                    <option value="{{ $e->id }}">{{ $e->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-normal" for="semestre">Semestre</label>
                            <select class="form-select" name="semestre" id="semestre" v-model="semestre_id">
                                @foreach ($semestres as $s)
                                    <option value="{{ $s->Semestre }}">{{ $s->Semestre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-normal" for="solo_con_pago">Mostrar</label>
                            <select class="form-select" name="solo_con_pago" id="solo_con_pago" v-model="solo_con_pago">
                                <option :value="0">Todos</option>
                                <option :value="1">Solo con pago</option>
                                <option :value="2">Solo sin pago</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button @click="obtenerDatos" class="btn btn-secondary">Seleccionar</button>
                        </div>
                    </div>
                    <hr>
                    <div class="row mb-2">
                        <div class="col-md-8">
                            <h5 class="fw-normal mb-0">Alumnos</h5>
                        </div>
                        <div class="col-md-4 text-end">
                            <button class="btn btn-secondary btn-sm" @click="iniciarTabla">Opciones de exportación</button>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 table-responsive">
                            <table class="table table-sm table-bordered table-striped" id="tabla_silabos" style="font-size: 11px">
                                <thead>
                                    <tr>
                                        <th rowspan="2" class="text-center">N</th>
                                        <th rowspan="2">Código / Alumno</th>
                                        <th rowspan="2" class="text-center">Créditos</th>
                                        <th rowspan="2" class="text-center">¿Recibió<br>tutoría?</th>
                                        <th rowspan="2" class="text-center">Semestres<br>tutoría</th>
                                        <th colspan="3" class="text-center">Monto pagado</th>
                                        <th rowspan="2" class="text-center" width="5%">Debe pagar</th>
                                        <th rowspan="2" class="text-center">Recibos</th>
                                        <th rowspan="2" class="text-center">Validación</th>
                                    </tr>
                                    <tr>
                                        <th class="text-center" width="5%">En tesorería</th>
                                        <th class="text-center" width="5%">Externamente</th>
                                        <th class="text-center" width="5%">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="alumno in alumnos"
                                        v-if="(solo_con_pago === 1 && alumno.recibos.length > 0) ||(solo_con_pago === 2 && alumno.recibos.length === 0) || solo_con_pago === 0">
                                        <td>@{{ alumno.n }}</td>
                                        <td>
                                            <div >@{{ alumno.codigo }}</div>
                                            <div class="fw-bold">@{{ alumno.nombre_completo }}</div>
                                        </td>
                                        <td class="text-center">@{{ alumno.creditos }}</td>
                                        <td class="text-center">
                                            <a v-if="alumno.tiene_tutoria && alumno.tutorado_id"
                                               class="btn btn-secondary btn-xs text-white text-decoration-none"
                                               target="_blank"
                                               :href="'/tutoria/escuela/' + escuela_id + '/constancia/' + alumno.tutorado_id">
                                                Ver constancia
                                            </a>
                                            <span class="badge bg-success" v-else-if="alumno.tiene_tutoria">Sí</span>
                                            <span class="badge bg-danger" v-else>-</span>
                                        </td>
                                        <td class="text-center">@{{ alumno.seguimientos }}</td>
                                        <td class="text-end">S/ @{{ alumno.monto_tesoreria }}</td>
                                        <td class="text-end">S/ @{{ alumno.monto_externo }}</td>
                                        <td class="text-end" v-if="!alumno.exonerable">
                                            <div :class="'badge bg-' + alumno.color" :data-bs-title="alumno.estado" data-bs-toggle="tooltip">
                                                S/ @{{ alumno.monto_total }}
                                            </div>
                                        </td>
                                        <td class="text-end" v-if="!alumno.exonerable">
                                            <div :class="'badge bg-' + alumno.color" :data-bs-title="alumno.estado" data-bs-toggle="tooltip">
                                                S/ @{{ alumno.costo_total }}
                                            </div>
                                        </td>
                                        <td class="text-end" v-if="alumno.exonerable">
                                            <div :class="'badge bg-' + alumno.color" :data-bs-title="alumno.estado" data-bs-toggle="tooltip">
                                                S/ @{{ alumno.costo_total }}
                                            </div>
                                        </td>
                                        <td class="text-end" v-if="alumno.exonerable">
                                            <div class="badge bg-secondary">
                                                Exonerado
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <div v-for="recibo in alumno.recibos">
                                                <a target="_blank"
                                                   :href="'/alumno/' + alumno.codigo + '/recibos/pagalo/mock/' + recibo.numero"
                                                   style="border: none" v-if="recibo.en_pagalo"
                                                   class="btn text-primary btn-xs" data-fancybox="alumno" data-caption="Recibos">
                                                    @{{ recibo.numero }}
                                                </a>
                                                <a target="_blank" :href="'{{ config('app.url_tesoreria') }}/verificar/' + recibo.archivo"
                                                   style="border: none" v-else-if="recibo.en_tesoreria"
                                                   class="btn text-info btn-xs" data-fancybox="alumno" data-caption="Recibos">
                                                    @{{ recibo.numero }}
                                                </a>
                                                <a target="_blank" :href="'/res/vouchers/' + recibo.archivo"
                                                   style="border: none" v-else
                                                   class="btn text-primary btn-xs" data-fancybox="alumno" data-caption="Recibos">
                                                    @{{ recibo.numero }}
                                                </a>
                                            </div>
                                        </td>
                                        <td class="text-center" v-if="alumno.tiene_voucher && !alumno.exonerable">
                                            <button v-if="!alumno.validado" class="btn btn-xs btn-outline-success"
                                                    @click="validar(alumno, false)"
                                                    :disabled="alumno.loading">Validar
                                            </button>
                                            <div v-else class="btn-group">
                                                <a class="btn btn-xs btn-primary" :href="'/constancias/verificar/' + alumno.uuid">Ver ficha validada</a>
                                                <button class="btn btn-xs btn-outline-danger" @click="eliminar(alumno)"
                                                        :disabled="alumno.loading">Quitar validación
                                                </button>
                                            </div>
                                        </td>
                                        <td class="text-center" v-if="!alumno.tiene_voucher">
                                            <div class="badge bg-secondary">No subió váuchers</div>
                                        </td>
                                        <td class="text-center" v-if="alumno.tiene_voucher && alumno.exonerable">
                                            <button v-if="!alumno.validado" class="btn btn-xs btn-outline-warning"
                                                    @click="validar(alumno, true)"
                                                    :disabled="alumno.loading">Validar como exonerado
                                            </button>
                                            <button v-else class="btn btn-xs btn-outline-danger" @click="eliminar(alumno)" :disabled="alumno.loading">Quitar exoneración
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
@section('css')
    <style>
        td,
        th {
            vertical-align: middle !important;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/plugins/jquery.fancybox.css') }}">
@endsection
@section('js')
    <script src="{{ asset('js/plugins/jquery.fancybox.js') }}"></script>
    <script>
        (function() {
            Vue.createApp({
                data() {
                    return {
                        escuela_id: '{{ $escuela->id }}',
                        semestre_id: '{{ $semestre }}',
                        alumnos: [],
                        solo_con_pago: 0,
                        loading: false
                    };
                },
                mounted() {
                    this.obtenerDatos();
                    if (typeof $ !== 'undefined' && $.fn.niftyOverlay) {
                        $('#app').niftyOverlay();
                    }
                },
                methods: {
                    iniciarTabla() {
                        if (typeof $ !== 'undefined' && $.fn.DataTable) {
                            $('#tabla_silabos').DataTable();
                        }
                    },
                    inicializarTooltips() {
                        if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
                            document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function(node) {
                                new bootstrap.Tooltip(node);
                            });
                        }
                    },
                    obtenerDatos() {
                        const vm = this;
                        vm.loading = true;
                        axios.get('/api/escuela/' + vm.escuela_id + '/validacion_matricula/' + vm.semestre_id)
                            .then(function(response) {
                                vm.alumnos = response.data;
                                vm.loading = false;
                                vm.$nextTick(function() {
                                    vm.inicializarTooltips();
                                });
                            }).catch(function() {
                                if (typeof swal !== 'undefined') swal('Error', 'No se pudo cargar. Compruebe su conexión a internet', 'error');
                                vm.loading = false;
                            });
                    },
                    validar(alumno, exonerado) {
                        alumno.loading = true;
                        axios.patch('/api/validacion_matricula/' + alumno.id + '/validar', {
                            semestre: this.semestre_id,
                            exonerado: exonerado
                        }).then(function(response) {
                            alumno.validado = true;
                            alumno.loading = false;
                            alumno.uuid = response.data.uuid;
                        }).catch(function() {
                            if (typeof Swal !== 'undefined') {
                                Swal.fire('Error', 'No se puede cambiar', 'error');
                            } else if (typeof swal !== 'undefined') {
                                swal('Error', 'No se puede cambiar', 'error');
                            }
                            alumno.loading = false;
                        });
                    },
                    eliminar(alumno) {
                        alumno.loading = true;
                        axios.patch('/api/validacion_matricula/' + alumno.id + '/eliminar', {
                            semestre: this.semestre_id
                        }).then(function() {
                            alumno.validado = false;
                            alumno.loading = false;
                        }).catch(function() {
                            if (typeof Swal !== 'undefined') {
                                Swal.fire('Error', 'No se puede cambiar', 'error');
                            } else if (typeof swal !== 'undefined') {
                                swal('Error', 'No se puede cambiar', 'error');
                            }
                            alumno.loading = false;
                        });
                    }
                },
                watch: {
                    loading: function(value) {
                        if (typeof $ !== 'undefined' && $.fn.niftyOverlay) {
                            if (value) {
                                $('#app').niftyOverlay('show');
                            } else {
                                $('#app').niftyOverlay('hide');
                            }
                        }
                    }
                }
            }).mount('#app');
        })();
    </script>
@endsection
