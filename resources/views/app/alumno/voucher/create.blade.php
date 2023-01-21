@extends('layouts.nifty3.app')
@section('pagetitle', 'Registro de pagos externos')
{{-- Titulo --}}
@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="#">Alumno</a></li>
            <li class="breadcrumb-item"><a href="{{ route('alumno.show', $alumno) }}">{{ $alumno->NombreCompleto }}</a></li>
            <li class="breadcrumb-item"><a href="{{ route('alumno.recibos.create', $alumno) }}">Recibos</a></li>
            <li class="breadcrumb-item active" aria-current="page">Externos</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Registro de pagos <span class="fw-bold">externos</span></h1>
    <p class="lead">
        Registre sus recibos de pagos <span class="fw-bold">externos</span>, aquellos que <span class="fw-bold">no</span> fueron realizados en la tesorería de la
        UNASAM.
    </p>
@endsection


{{-- Contenido --}}
@section('content')
    <div class="row">
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Subir recibo de matrícula</h5>
                    <p>Registre aquí solamente sus recibos de pago que <span class="fw-bold">NO se hicieron en la tesorería</span> de la UNASAM.
                        Ingrese todos los datos solicitados y presione el botón <span class="fw-bold">"Subir recibo"</span>, en la parte inferior puede ver todos los
                        pagos que ha registrado. Asegúrese que el monto total mostrado corresponda a lo especificado en su
                        <a href="{{ route('alumno.matricula.show', [$alumno, $semestre->Semestre]) }}" class="link-primary" target="_blank">proforma de
                            matrícula</a>. Si ya terminó de registrar sus pagos espere a que su dirección de escuela valide su matrícula.
                    </p>

                    <form action="/alumno/{{ $alumno->alumno }}/voucher/{{ $semestre->Semestre }}" method="POST"
                          enctype="multipart/form-data">
                        {{ csrf_field() }}
                        <div class="row g-3">
                            <div class="col-12 col-sm-6">
                                <label for="numero" class="form-label">Número: <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="numero" name="numero" v-model="numero" required>
                            </div>
                            <div class="col-12 col-sm-6">
                                <label for="fecha" class="form-label">Fecha: <span class="text-danger">*</span> </label>
                                <input type="date" class="form-control" id="fecha" name="fecha" v-model="fecha" required>
                            </div>
                            <div class="col-12 col-sm-6">
                                <label for="tipo" class="form-label">Lugar de pago: <span class="text-danger">*</span></label>
                                <select class="form-select" id="tipo" name="tipo" v-model="tipo" required>
                                    <option value="agente_bn">Agente del Banco de la Nación</option>
                                    <option value="ventanilla_bn">Ventanilla del Banco de la Nación</option>
                                    <option value="pago_electronico">Pago Electrónico</option>
                                    <option value="exonerado">Exonerado</option>
                                    <option value="hermanos">Hermanos</option>
                                </select>
                            </div>
                            <div class="col-12 col-sm-6">
                                <label for="monto" class="form-label">Monto: (S/.)<span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="monto" name="monto" v-model="monto" step="0.1" required>
                            </div>
                            <div class="col-12 col-sm-6">
                                <label for="archivo" class="form-label">Archivo: <span class="text-danger">*</span></label>
                                <input type="file" class="form-control" id="archivo" name="archivo" v-model="archivo" accept=".jpeg,.jpg,.bmp,.png,.pdf"
                                       required>
                                <b class="text-muted">Peso máximo 1.5Mb</b>
                            </div>
                            <div class="col-12 col-sm-6 text-center">
                                <button class="btn btn-primary btn-block mt-4">Subir recibo</button>
                            </div>

                            @if (count($errors) > 0)
                                <div class="col-12 col-md-8 offset-md-2">
                                    <div class="alert alert-danger">
                                        <ul>
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </form>
                    @if ($vouchers->count() > 0)
                        <hr>
                        <div class="row">
                            <div class="col-12 d-none d-sm-block">
                                <div class="alert alert-info pb-0">Total pagado: <span
                                          class="fw-bold lead">S/{{ number_format($vouchers->sum('monto'), 2) }}</span>.<br>
                                    De los cuales:
                                    <ul>
                                        <li><span class="fw-bold">S/{{ number_format($vouchers->where('externo', false)->sum('monto'), 2) }}</span> fueron por medios
                                            externos</li>
                                        <li><span class="fw-bold">S/{{ number_format($vouchers->where('externo', true)->sum('monto'), 2) }}</span> fueron en
                                            tesorería</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-12">
                                <h4>Recibos subidos</h4>
                            </div>
                            <div class="col-12 table-responsive d-sm-none">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Número</th>
                                            <th>Recibo</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($vouchers as $voucher)
                                            <tr>
                                                <td>
                                                    <div class=" class="row g-2"">
                                                        <div class="fw-bold text-dark text-nowrap">{{ $voucher->numero }} </div>

                                                        <small class="text-muted text-nowrap">{{ Carbon::parse($voucher->fecha)->format('d/m/Y') }}</small>
                                                        <div class="text-nowrap">
                                                            <div class="badge rounded-pill bg-light text-dark"
                                                                 data-bs-toggle="tooltip" data-bs-placement="top" title=""
                                                                 data-bs-original-title="Sección - Grupo - Ciclo"> S/{{ number_format($voucher->monto, 2) }}
                                                            </div>
                                                        </div>
                                                        @if ($voucher->externo)
                                                            <div class="badge bg-teal">Pagado en tesorería</div>
                                                        @endif

                                                        <form action="/vouchers/{{ $voucher->id }}" onSubmit="if(!confirm('Eliminar voucher?')){return false;}"
                                                              method="POST" class="mt-3">
                                                            {{ csrf_field() }}
                                                            {{ method_field('DELETE') }}
                                                            @if (!$voucher->valido && !$voucher->externo)
                                                                <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                                                            @endif
                                                        </form>
                                                    </div>

                                                </td>
                                                <td class="text-center">
                                                    @if ($voucher->externo)
                                                        <a href="{{ config('app.url_tesoreria') }}/verificar/{{ $voucher->uuid }}" data-caption="Recibos"
                                                           data-toggle="lightbox">
                                                            <div>
                                                                <iframe src="{{ config('app.url_tesoreria') }}/verificar/{{ $voucher->archivo }}"
                                                                        width="200" height="300">
                                                                </iframe>
                                                            </div>
                                                            Ampliar
                                                        </a>
                                                    @else
                                                        <a href="/res/vouchers/{{ $voucher->archivo }}" data-caption="Recibos externos" data-toggle="lightbox">
                                                            @if (substr($voucher->archivo, -3) == 'pdf')
                                                                <div>
                                                                    <iframe src="/res/vouchers/{{ $voucher->archivo }}" width="200" height="200"></iframe>

                                                                </div>
                                                                Ampliar
                                                            @else
                                                                <img src="/res/vouchers/{{ $voucher->archivo }}" width="150" height="150">
                                                            @endif
                                                        </a>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfooter>
                                        <tr>
                                            <td colspan="2">
                                                <div class="alert alert-info pb-0">Total pagado: <span
                                                          class="fw-bold lead">S/{{ number_format($vouchers->sum('monto'), 2) }}</span>.<br>
                                                    De los cuales:
                                                    <ul>
                                                        <li><span class="fw-bold">S/{{ number_format($vouchers->where('externo', false)->sum('monto'), 2) }}</span>
                                                            fueron por medios externos</li>
                                                        <li><span
                                                                  class="fw-bold">S/{{ number_format($vouchers->where('externo', true)->sum('monto'), 2) }}</span>
                                                            fueron en tesorería</li>
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                    </tfooter>
                                </table>
                            </div>
                            <div class="col-12 table-responsive d-none d-sm-block">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th class="text-center">Número</th>
                                            <th class="text-center">Fecha</th>
                                            <th class="text-center">Estado</th>
                                            <th class="text-end">Monto</th>
                                            <th class="text-center">Recibo</th>
                                            <th class="text-center">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($vouchers as $voucher)
                                            <tr>
                                                <td class="text-center">{{ $voucher->numero }}</td>
                                                <td class="text-center">{{ $voucher->fecha }}</td>
                                                <td class="text-center">
                                                    @if ($voucher->externo)
                                                        <div class="badge bg-teal">Pagado en tesorería</div>
                                                    @endif
                                                </td>
                                                <td class="text-end">S/ {{ number_format($voucher->monto, 2) }}</td>
                                                <td class="text-center">
                                                    @if ($voucher->externo)
                                                        <a href="{{ config('app.url_tesoreria') }}/verificar/{{ $voucher->uuid }}" data-caption="Recibos"
                                                           data-toggle="lightbox">
                                                            <div>
                                                                <iframe src="{{ config('app.url_tesoreria') }}/verificar/{{ $voucher->archivo }}"
                                                                        width="200" height="300">
                                                                </iframe>
                                                            </div>
                                                            Ampliar
                                                        </a>
                                                    @else
                                                        <a href="/res/vouchers/{{ $voucher->archivo }}" data-caption="Recibos externos" data-toggle="lightbox">
                                                            @if (substr($voucher->archivo, -3) == 'pdf')
                                                                <div>
                                                                    <iframe src="/res/vouchers/{{ $voucher->archivo }}" width="200" height="200"></iframe>

                                                                </div>
                                                                Ampliar
                                                            @else
                                                                <img src="/res/vouchers/{{ $voucher->archivo }}" width="150" height="150">
                                                            @endif
                                                        </a>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    <form action="/vouchers/{{ $voucher->id }}" onSubmit="if(!confirm('Eliminar voucher?')){return false;}"
                                                          method="POST">
                                                        {{ csrf_field() }}
                                                        {{ method_field('DELETE') }}
                                                        @if (!$voucher->valido)
                                                            <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                                                        @endif
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfooter>
                                        <tr>
                                            <th colspan="3" class="text-end">Total</th>
                                            <th class="text-end">S/. {{ number_format($vouchers->sum('monto'), 2) }}</th>
                                            <th></th>
                                            <th></th>
                                        </tr>
                                    </tfooter>
                                </table>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
{{-- Custom Imports --}}
@section('css')
    <style>
        td,
        th {
            vertical-align: middle !important;
        }
    </style>
@endsection
@section('js')
    <script src="https://cdn.jsdelivr.net/npm/bs5-lightbox@1.8.2/dist/index.bundle.min.js"></script>
    <script>
        var uploadField = document.getElementById("archivo");

        uploadField.onchange = function() {
            if (this.files[0].size > 2097152) {
                alert("El archivo es demasiado grande");
                this.value = "";
            };
        };

        new Vue({
            el: "#app",
            data: {
                filtro: '',
                alumno: '',
                semestres: [],
                matricula: {
                    cursos: [],
                    estado: {},
                    semestre: '',
                    escuela: ''
                },
            },
            created: function() {
                this.alumno = $("#alumno").val();
                $("#alumno_voucher_create").addClass('active-link');
            },
            ready: function() {
                $("#list_matriculas").niftyOverlay();

                $("#list_matriculas").niftyOverlay('show');
                this.$http.get('/api/alumno/' + this.alumno + '/verificacion').then(function(response) {
                    this.semestres = response.data.semestres;
                    Vue.nextTick(function() {
                        $('[data-toggle="tooltip"]').tooltip();
                    });
                    $("#list_matriculas").niftyOverlay('hide');
                }).catch(function(response) {
                    swal('Error', response.data, 'error');
                    $("#list_matriculas").niftyOverlay('hide');
                });
            },
            methods: {
                seleccionarSemestre: function(semestre) {

                    _.forEach(this.semestres, function(escuela) {
                        _.forEach(escuela, function(semestre) {
                            semestre.seleccionado = false;
                        });
                    });

                    $("#list_matriculas").niftyOverlay('show');
                    this.$http.get('/api/alumno/' + this.alumno + '/verificacion/' + semestre.semestre).then(function(response) {
                        console.log(semestre);
                        $("#list_matriculas").niftyOverlay('hide');
                        this.matricula.estado = semestre.estado;
                        this.matricula.semestre = semestre.semestre;
                        this.matricula.escuela = semestre.escuela;
                        this.matricula.cursos = response.data.cursos;
                        semestre.seleccionado = true;
                    }).catch(function(response) {
                        swal('Error', response.data, 'error');
                        $("#list_matriculas").niftyOverlay('hide');
                    });
                }
            }
        });
    </script>
@endsection
