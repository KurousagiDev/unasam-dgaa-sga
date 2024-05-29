@extends('layout.principal')
@section('pagetitle', 'Validación de matrículas - ' . $escuela->nombre . ' - ' . $semestre)
@section('title')
    <h1 class="page-header text-overflow">Validación de matriculas</h1>
@endsection
@section('breadcrumb')
    <li>{{ $escuela->nombre }}</li>
    <li class="active">{{ $semestre }}</li>
@endsection
@section('content')
    <div class="row" id="app" data-target="#app">
        <div class="panel">
            <div class="panel-heading">
                <h3 class="panel-title">Matriculas registrados</h3>
            </div>
            <div class="panel-body">
                <div class="row">
                    <div class="col-md-4">
                        <h5 class="text-thin">Escuela</h5>
                        <select class="form-control" name="escuela_id" id="escuela_id" v-model="escuela_id">
                            @foreach ($escuelas as $e)
                                <option value="{{ $e->id }}">{{ $e->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <h5 class="text-thin">Semestre</h5>
                        <select class="form-control" name="semestre" id="semestre"
                                v-model="semestre_id">
                            @foreach ($semestres as $s)
                                <option value="{{ $s->Semestre }}">{{ $s->Semestre }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <h5 class="text-thin">Mostrar</h5>
                        <select class="form-control" name="solo_con_pago" id="solo_con_pago" v-model="solo_con_pago">
                            <option :value="0">Todos</option>
                            <option :value="1">Solo con pago</option>
                            <option :value="2">Solo sin pago</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <h5>&nbsp;</h5>
                        <button @click="obtenerDatos"
                                class="btn btn-default">Seleccionar
                        </button>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-md-8">
                        <h4 class="text-thin">Alumnos</h4>
                    </div>
                    <div class="col-md-4 text-right">
                        <button class="btn btn-default" @click="iniciarTabla">Opciones de exportación</button>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xs-12 table-responsive">
                        <table class="table table-hover table-condensed table-bordered" id="tabla_silabos" style="font-size: 11px">
                            <thead>
                                <tr>
                                    <th rowspan="2" class="text-center">N</th>
                                    <th rowspan="2" class="text-center">Código</th>
                                    <th rowspan="2">Alumno</th>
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
                                    <td>@{{ alumno.codigo }}</td>
                                    <td>@{{ alumno.nombre_completo }}</td>
                                    <td class="text-center">@{{ alumno.creditos }}</td>
                                    <td class="text-center">
                                        <span class="badge badge-success" v-if="alumno.tiene_tutoria">Sí</span>
                                        <span class="badge badge-danger" v-else>No</span>
                                    </td>
                                    <td class="text-center">@{{ alumno.seguimientos }}</td>
                                    <td class="text-right">S/ @{{ alumno.monto_tesoreria }}</td>
                                    <td class="text-right">S/ @{{ alumno.monto_externo }}</td>
                                    <td class="text-right" v-if="!alumno.exonerable">
                                        <div :class="'badge badge-' + alumno.color" :data-original-title="alumno.estado" data-toggle="tooltip">
                                            S/ @{{ alumno.monto_total }}
                                        </div>
                                    </td>
                                    <td class="text-right" v-if="!alumno.exonerable">
                                        <div :class="'badge badge-' + alumno.color" :data-original-title="alumno.estado" data-toggle="tooltip">
                                            S/ @{{ alumno.costo_total }}
                                        </div>
                                    </td>
                                    <td class="text-right" v-if="alumno.exonerable">
                                        <div :class="'badge badge-' + alumno.color" :data-original-title="alumno.estado" data-toggle="tooltip">
                                            S/ @{{ alumno.costo_total }}
                                        </div>
                                    </td>
                                    <td class="text-right" v-if="alumno.exonerable">
                                        <div class="badge badge-default">
                                            Exonerado
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div v-for="recibo in alumno.recibos">
                                            <a target="_blank" :href="'{{ config('app.url_tesoreria') }}/verificar/' + recibo.archivo"
                                               style="border: none" v-if="recibo.en_tesoreria"
                                               class="btn text-info btn-hover-info btn-xs" data-fancybox="alumno" data-caption="Recibos">
                                                @{{ recibo.numero }}
                                            </a>
                                            <a target="_blank" :href="'/res/vouchers/' + recibo.archivo"
                                               style="border: none" v-else
                                               class="btn text-mint btn-hover-mint btn-xs" data-fancybox="alumno" data-caption="Recibos">
                                                @{{ recibo.numero }}
                                            </a>
                                        </div>
                                    </td>
                                    <td class="text-center" v-if="alumno.tiene_voucher && !alumno.exonerable">
                                        <button v-if="!alumno.validado" class="btn btn-xs btn-bordered-mint btn-labeled fa fa-check"
                                                @click="validar(alumno, false)"
                                                :disabled="alumno.loading">Validar
                                        </button>
                                        <div v-else class="btn-group">
                                            <a class="btn btn-xs btn-primary btn-labeled fa fa-file-check":href="'/constancias/verificar/' + alumno.uuid">Ver
                                                ficha validada</a>
                                            <button class="btn btn-xs btn-bordered-danger btn-labeled fa fa-remove" @click="eliminar(alumno)"
                                                    :disabled="alumno.loading">Quitar
                                                validación
                                            </button>
                                        </div>
                                    </td>
                                    <td class="text-center" v-if="!alumno.tiene_voucher">
                                        <!--button v-if="!alumno.validado" class="btn btn-xs btn-bordered-warning btn-labeled fa fa-check"
                                                        @click="validar(alumno, true)"
                                                        :disabled="alumno.loading">Validar
                                                </button>
                                                <button-- v-else class="btn btn-xs btn-bordered-danger btn-labeled fa fa-remove" @click="eliminar(alumno)"
                                                        :disabled="alumno.loading">Quitar
                                                    validación
                                                </button-->
                                        <div class="label label-default">No subió váuchers</div>
                                    </td>
                                    <td class="text-center" v-if="alumno.tiene_voucher && alumno.exonerable">
                                        <button v-if="!alumno.validado" class="btn btn-xs btn-bordered-warning btn-labeled fa fa-check"
                                                @click="validar(alumno, true)"
                                                :disabled="alumno.loading">Validar como exonerado
                                        </button>
                                        <button v-else class="btn btn-xs btn-bordered-danger btn-labeled fa fa-remove" @click="eliminar(alumno)" :disabled="alumno.loading">Quitar
                                            exoneración
                                        </button>
                                    </td>{{--
								<td class="text-center" v-else>
                                    <button v-if="!alumno.validado" class="btn btn-xs btn-bordered-warning btn-labeled fa fa-check" @click="validar(alumno, true)"
											:disabled="alumno.loading">Validar como exonerado
									</button>
                                    <button v-else class="btn btn-xs btn-bordered-danger btn-labeled fa fa-remove" @click="eliminar(alumno)" :disabled="alumno.loading">Quitar
										exoneración
									</button>
									<!--div class="label label-default">No subió váuchers</div-->
								</td> --}}
                                </tr>
                            </tbody>
                        </table>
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
        new Vue({
            el: "#app",
            data: {
                escuela_id: '{{ $escuela->id }}',
                semestre_id: '{{ $semestre }}',
                alumnos: [],
                solo_con_pago: 0,
                loading: false,
            },
            ready: function() {
                this.obtenerDatos()
                $("#app").niftyOverlay();
            },
            methods: {
                iniciarTabla() {
                    $("#tabla_silabos").DataTable();
                },
                obtenerDatos() {
                    this.loading = true;
                    this.$http.get('/api/escuela/' + this.escuela_id + '/validacion_matricula/' + this.semestre_id).then(function(response) {
                        this.alumnos = response.data;
                        this.loading = false;
                        Vue.nextTick(function() {
                            $('[data-toggle="tooltip"]').tooltip();
                        });
                    }).catch(function() {
                        swal('Error', 'No se pudo cargar. Compruebe su conexión a internet', 'error');
                        this.loading = false;
                    });
                },
                validar(alumno, exonerado) {
                    alumno.loading = true;
                    this.$http.patch('/api/validacion_matricula/' + alumno.id + '/validar', {
                        semestre: this.semestre_id,
                        exonerado: exonerado
                    }).then(function(response) {
                        alumno.validado = true;
                        alumno.loading = false;
                        alumno.uuid = response.data.uuid;
                    }).catch(function(response) {
                        $.niftyNoty({
                            type: 'danger',
                            container: "floating",
                            title: 'Error',
                            message: 'No se puede cambiar',
                            closeBtn: true,
                            timer: 1500
                        });
                        alumno.loading = false;
                    });;
                },
                eliminar(alumno) {
                    alumno.loading = true;
                    this.$http.patch('/api/validacion_matricula/' + alumno.id + '/eliminar', {
                        semestre: this.semestre_id
                    }).then(function(response) {
                        alumno.validado = false;
                        alumno.loading = false;
                    }).catch(function() {
                        $.niftyNoty({
                            type: 'danger',
                            container: "floating",
                            title: 'Error',
                            message: 'No se puede cambiar',
                            closeBtn: true,
                            timer: 1500
                        });
                        alumno.loading = false;
                    });
                }
            },
            watch: {
                loading: function(e) {
                    if (e) {
                        $("#app").niftyOverlay('show');
                    } else {
                        $("#app").niftyOverlay('hide');
                    }
                }
            }
        });
    </script>
@endsection
