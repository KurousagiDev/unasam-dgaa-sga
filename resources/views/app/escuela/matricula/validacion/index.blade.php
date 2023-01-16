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
                @include('app.escuela._selector_escuelas_api', compact('semestres', 'escuelas'))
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
                    <div class="col-md-12 table-responsive">
                        <table class="table table-hover table-condensed" id="tabla_silabos" style="font-size: 11px">
                            <thead>
                                <tr>
                                    <th>N</th>
                                    <th>Código</th>
                                    <th>Alumno</th>
                                    <th>Créditos</th>
                                    <th class="text-right">Debe pagar</th>
                                    <th class="text-right">Monto pagado</th>
                                    <th class="text-center">Recibos</th>
                                    <th class="text-center">Validación</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="alumno in alumnos">
                                    <td>@{{ alumno.n }}</td>
                                    <td>@{{ alumno.codigo }}</td>
                                    <td>@{{ alumno.nombre_completo }}</td>
                                    <td class="text-center">@{{ alumno.creditos }}</td>
                                    <td class="text-right">S/ @{{ alumno.costo_total }}</td>
                                    <td class="text-right">S/ @{{ alumno.monto_valido_formateado }}</td>
                                    <td class="text-center">
                                        <div v-for="recibo in alumno.recibos">
                                            <a target="_blank" :href="'{{ config('app.url_tesoreria') }}/verificar/' + recibo.uuid"
                                                style="border: none"
                                               class="btn btn-bordered-info btn-hover-info btn-xs" data-fancybox="alumno" data-caption="Recibos">
                                                @{{ recibo.codigo }}
                                            </a>
                                        </div>
                                    </td>
                                    <td class="text-center" v-if="alumno.tiene_voucher">
                                        <button v-if="!alumno.validado" class="btn btn-xs btn-bordered-mint btn-labeled fa fa-check" @click="validar(alumno, false)"
                                                :disabled="alumno.loading">Validar
                                        </button>
                                        <button v-else class="btn btn-xs btn-bordered-danger btn-labeled fa fa-remove" @click="eliminar(alumno)"
                                                :disabled="alumno.loading">Quitar
                                            validación
                                        </button>
                                    </td>
                                    <td class="text-center" v-else>
                                        <button v-if="!alumno.validado" class="btn btn-xs btn-bordered-warning btn-labeled fa fa-check"
                                                @click="validar(alumno, true)"
                                                :disabled="alumno.loading">Validar
                                        </button>
                                        <button v-else class="btn btn-xs btn-bordered-danger btn-labeled fa fa-remove" @click="eliminar(alumno)"
                                                :disabled="alumno.loading">Quitar
                                            validación
                                        </button>
                                        <!--div class="label label-default">No subió váuchers</div-->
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
                loading: false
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
