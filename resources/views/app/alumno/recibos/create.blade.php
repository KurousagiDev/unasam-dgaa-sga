@extends('layouts.nifty3.app')
@section('pagetitle', 'Registro de pagos')
{{-- Titulo --}}
@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="#">Alumno</a></li>
            <li class="breadcrumb-item"><a href="{{ route('alumno.show', $alumno) }}">{{ $alumno->NombreCompleto }}</a></li>
            <li class="breadcrumb-item"> <a href="{{ route('alumno.recibos.index', [$alumno, 'semestre' => $semestre->Semestre]) }}">Recibos</a> </li>
            <li class="breadcrumb-item active" aria-current="page">Registrar</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Registro de pagos</h1>
    <p class="lead">
        Registre sus recibos de pago en la tesorería de la UNASAM para la matrícula del semestre
    </p>
@endsection
{{-- Contenido --}}
@section('content')
    <div class="row g-3">
        <div class="col-12 col-md-4">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-12">
                            <h5 class="card-title">Información</h5>
                            <p>
                                Usted debe pagar
                                <span class="fw-bold lead">
                                    S/{{ number_format($cursos->sum('costo_creditos') + $alumno->getCostoMatricula($semestre->Semestre), 2) }}
                                </span> este semestre.
                                @if ($semestre->tipo->costo_fijo)
                                    <br>
                                    <div class="alert alert-light">
                                        Recuerde que en semestres de recuperación, nivelación o similares el costo total puede <span class="fw-bold">aumentar</span>
                                        dependiendo del número de alumnos matriculados por curso. <br> El costo mostrado es referencial.
                                    </div>
                                @endif
                            </p>
                        </div>
                        <div class="col-12 table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>N°</th>
                                        <th>Curso</th>
                                        <th width="5%" class="text-center">Créditos</th>
                                        <th width="5%" class="text-center">Vez</th>
                                        <th width="5%" class="text-end">Costo</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($cursos as $key => $curso)
                                        <tr>
                                            <td class="text-center">{{ $key + 1 }}</td>
                                            <td style="white-space: nowrap">
                                                <div class="d-flex justify-content-between">
                                                    <div class="fw-bold">{{ $curso->nombre }} </div>
                                                    <div class="text-nowrap">
                                                        <div class="badge rounded-pill bg-light text-dark"
                                                             data-bs-toggle="tooltip" data-bs-placement="top" title=""
                                                             data-bs-original-title="Sección - Grupo - Ciclo"> {{ $curso->seccion }} - {{ $curso->grupo }} -
                                                            {{ $curso->ciclo->romano }} </div>
                                                    </div>
                                                </div>
                                                <small class="text-muted">{{ $curso->curricula }} {{ $curso->codigo }}</small>
                                            </td>
                                            <td class="text-center">{{ $curso->numero_creditos }}</td>
                                            <td class="text-center">{{ $curso->veces }}</td>
                                            <td class="text-end">{{ number_format($curso->costo_creditos, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td class="text-end"></td>
                                        <td class="text-end">Créditos:</td>
                                        <td class="text-bold text-center">{{ $cursos->sum('numero_creditos') }}</td>
                                        <td class="text-bold">Costo:</td>
                                        <td class="text-bold text-end">S/{{ number_format($cursos->sum('costo_creditos'), 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="4" class="text-bold">Costo por matrícula:</td>
                                        <td class="text-bold text-end">
                                            S/{{ number_format($alumno->getCostoMatricula($semestre->Semestre), 2) }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th colspan="4" class="text-bold">Costo total: </th>
                                        <th class="text-bold text-end">
                                            S/{{ number_format($cursos->sum('costo_creditos') + $alumno->getCostoMatricula($semestre->Semestre), 2) }}
                                        </th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-8">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Seleccione sus recibos</h5>
                    <p>Se encontraron los siguientes recibos pendientes de asignación. Por favor seleccione el o los recibos que corresponden a su matrícula del
                        semestre. Si no ha pagado en la tesorería de la UNASAM, seleccione la opción <span class="fw-bold">"Pago externo"</span> y registre ahí sus
                        pagos. Asegúrese que el monto total mostrado corresponda a lo especificado en su
                        <a href="{{ route('alumno.matricula.show', [$alumno, $semestre->Semestre]) }}" class="link-primary" target="_blank">proforma de
                            matrícula</a>. Si ya terminó de registrar sus pagos espere a que su dirección de escuela valide su matrícula.
                    </p>

                    <div class="row g-3">
                        <div class="col-12 col-sm-4 col-md-3">
                            <form id="form_semestre">
                                <div class="form-floating mb-3">
                                    <select class="form-select" id="semestres" aria-label="Semestre" name="semestre"
                                            onchange="document.getElementById('form_semestre').submit();">
                                        @foreach ($semestres as $s)
                                            <option value="{{ $s->id }}" {{ $s->id === $semestre->Semestre ? 'selected' : '' }}>{{ $s->nombre }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <label for="semestres">Semestre: </label>
                                </div>
                            </form>
                        </div>
                        <div class="col-12 col-sm-6 col-md-7">
                            <div class="alert alert-info">
                                Hasta el momento ha registrado pagos por un monto de <span
                                      class="fw-bold lead">S/{{ number_format($vouchers->sum('monto'), 2) }}</span>.<br>
                                De los cuales <span class="fw-bold">S/{{ number_format($vouchers->where('externo', true)->sum('monto'), 2) }}</span> fueron en
                                tesorería y
                                <span class="fw-bold">S/{{ number_format($vouchers->where('externo', false)->sum('monto'), 2) }}</span> fueron por
                                medios externos
                            </div>
                        </div>
                        <div class="col-12 col-sm-2 text-center">
                            <a href="{{ route('alumno.voucher.create', [$alumno, config('settings.semestre')]) }}"
                               class="btn btn-sm btn-primary mt-2" type="submit"> Pago externo
                            </a>
                        </div>
                        @if (session('status'))
                            <div class="col-12">
                                <div class="alert alert-{{ session('alert') }} mt-3" role="alert">
                                    {{ session('status') }}
                                </div>
                            </div>
                        @endif
                        <div class="col-12">
                            <h5 class="card-title my-0">Recibos en tesorería</h5>
                        </div>
                        @if ($recibos->count() > 0)
                            <div class="col-12 table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>N°</th>
                                            <th class="text-center">Código</th>
                                            <th>Motivo</th>
                                            <th class="text-center">Monto</th>
                                            <th class="text-center">Recibo</th>
                                            <th class="text-center">Estado</th>
                                            <th class="text-center">Seleccionar</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($recibos as $key => $recibo)
                                            <tr>
                                                <td>{{ $key + 1 }}</td>
                                                <td class="text-center">{{ $recibo->codigo }}</td>
                                                <td>{{ $recibo->nombre }}</td>
                                                <td class="text-center">S/{{ number_format($recibo->monto, 2) }}</td>
                                                <td class="text-center">
                                                    <a href="{{ config('app.url_tesoreria') }}/verificar/{{ $recibo->uuid }}"
                                                       data-caption="Recibos pendientes" data-toggle="lightbox">
                                                        <div>
                                                            <iframe src="{{ config('app.url_tesoreria') }}/verificar/{{ $recibo->uuid }}"
                                                                    width="200" height="300">
                                                            </iframe>
                                                        </div>
                                                        Ampliar
                                                    </a>
                                                </td>
                                                <td class="text-center">
                                                    @if ($recibo->anulado)
                                                        <h5>
                                                            <span class="badge bg-danger d-block">Anulado</span>
                                                        </h5>
                                                    @elseif ($recibo->asignado)
                                                        <h5>
                                                            <span class="badge bg-teal d-block"><i class="pli-yes me-2"></i>Asignado</span>
                                                        </h5>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    @if (!$recibo->anulado && !$recibo->asignado)
                                                        <form action="/alumno/{{ $alumno->codigo }}/recibos" method="POST">
                                                            {{ csrf_field() }}
                                                            <input type="hidden" name="recibo_id" value="{{ $recibo->id }}">
                                                            <input type="hidden" name="semestre" value="{{ $semestre->Semestre }}">
                                                            <button type="submit" class="btn btn-primary">Seleccionar</button>
                                                        </form>
                                                    @endif
                                                    @if (!$recibo->anulado && $recibo->asignado)
                                                        <form action="/alumno/{{ $alumno->codigo }}/recibos/{{ $recibo->voucher_id }}" method="POST"
                                                              onSubmit="if(!confirm('¿Quitar la selección del recibo?')){return false;}">
                                                            {{ csrf_field() }}
                                                            {{ method_field('DELETE') }}
                                                            <button type="submit" class="btn btn-danger">Quitar seleccion</button>
                                                        </form>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="col-12">
                                <div class="alert alert-warning">No se han encontrado pagos en tesorería pendientes de asignación</div>
                            </div>
                        @endif

                        @if ($vouchers->where('en_tesoreria', false)->count() > 0)
                            <div class="col-12">
                                <h5 class="card-title my-0">Recibos externos</h5>
                            </div>
                            <div class="col-12 table-responsive">
                                <table class="table">
                                    @foreach ($vouchers->where('externo', false) as $key => $voucher)
                                        <tr>
                                            <td>{{ $recibos->count() + $key + 1 }}</td>
                                            <td class="text-center">{{ $voucher->numero }}</td>
                                            <td class="text-center">{{ Carbon::parse($voucher->fecha)->format('d/m/Y') }}</td>
                                            <td class="text-center">S/ {{ number_format($voucher->monto, 2) }}</td>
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
                                                <h5>
                                                    <span class="badge bg-success d-block">Pago externo</span>
                                                </h5>
                                            </td>
                                            <td class="text-center">
                                                <form action="/vouchers/{{ $voucher->id }}" onSubmit="if(!confirm('Eliminar voucher?')){return false;}"
                                                      method="POST">
                                                    {{ csrf_field() }}
                                                    {{ method_field('DELETE') }}
                                                    @if (!$voucher->valido)
                                                        <button type="submit" class="btn btn-outline-danger btn-sm">Eliminar</button>
                                                    @endif
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        {{--
        <div class="col-12 col-md-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Seleccione sus recibos</h5>
                    <p>Se encontraron los siguientes recibos pendientes de asignación. Por favor seleccione el o los recibos que corresponden a su matrícula del
                        semestre.</p>

                    <form action="/alumno/{{ $alumno->alumno }}/voucher/{{ $semestre->Semestre }}" method="POST"
                          enctype="multipart/form-data">
                        {{ csrf_field() }}
                        <div class="row g-3">
                            <div class="col-12 col-sm-6">
                                <label for="numero" class="form-label">Número: <span
                                          class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="numero" name="numero" v-model="numero"
                                       required>
                            </div>
                            <div class="col-12 col-sm-6">
                                <label for="fecha" class="form-label">Fecha: <span class="text-danger">*</span>
                                </label>
                                <input type="date" class="form-control" id="fecha" name="fecha" v-model="fecha"
                                       required>
                            </div>
                            <div class="col-12 col-sm-6">
                                <label for="tipo" class="form-label">Tipo: <span class="text-danger">*</span></label>
                                <select class="form-select" id="tipo" name="tipo" v-model="tipo" required>
                                    <option value="agente_bn">Agente del Banco de la Nación</option>
                                    <option value="ventanilla_bn">Ventanilla del Banco de la Nación</option>
                                    <option value="pago_electronico">Pago Electrónico</option>
                                    <option value="exonerado">Exonerado</option>
                                    <option value="hermanos">Hermanos</option>
                                </select>
                            </div>

                            <div class="col-12 col-sm-6">
                                <label for="monto" class="form-label">Monto: (S/.)<span
                                          class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="monto" name="monto" v-model="monto" step="0.1"
                                       required>
                            </div>
                            <div class="col-12 col-sm-8 col-md-10">
                                <label for="archivo" class="form-label">Archivo: <span
                                          class="text-danger">*</span></label>
                                <input type="file" class="form-control" id="archivo" name="archivo"
                                       v-model="archivo" accept=".jpeg,.jpg,.bmp,.png,.pdf" required>
                                <b class="text-muted">Peso máximo 1.5Mb</b>
                            </div>
                            <div class="col-12 col-sm-4 col-md-2 text-center">
                                <button class="btn btn-primary btn-block mt-4">Subir váucher</button>
                            </div>
                        </div>

                        @if (count($errors) > 0)
                            <div class="row">
                                <div class="col-12 col-sm-6 col-md-4 col-sm-offset-6 col-md-offset-4">
                                    <div class="alert alert-danger">
                                        <ul>
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        @endif
                        @if ($vouchers->count() > 0)
                            <hr>
                            <div class="row">
                                <div class="col-12">
                                    <h4>Váuchers subidos</h4>
                                </div>
                                <div class="col-12">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>Número</th>
                                                <th>Fecha</th>
                                                <th>Motivo</th>
                                                <th>Monto</th>
                                                <th>Váucher</th>
                                                <th>Estado</th>
                                                <th>Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($vouchers->where('externo', false) as $voucher)
                                                <tr>
                                                    <td class="text-center">{{ $voucher->numero }}</td>
                                                    <td class="text-center">{{ $voucher->fecha }}</td>
                                                    <td class="text-center">{{ $voucher->motivo }}</td>
                                                    <td class="text-center">S/ {{ $voucher->monto }}</td>
                                                    <td class="text-center">
                                                        @if ($voucher->externo)
                                                            <a href="{{ config('app.url_tesoreria') }}/verificar/{{ $voucher->uuid }}"
                                                               data-caption="Vouchers externos" data-toggle="lightbox">
                                                                <div>
                                                                    <iframe src="{{ config('app.url_tesoreria') }}/verificar/{{ $voucher->archivo }}"
                                                                            data-fancybox="Recibo/{{ $voucher->numero }}" width="200" height="300">
                                                                    </iframe>
                                                                </div>
                                                                Ampliar
                                                            </a>
                                                        @else
                                                            <a href="/res/vouchers/{{ $voucher->archivo }}" data-caption="Vouchers externos"
                                                               data-toggle="lightbox">
                                                                @if (substr($voucher->archivo, -3) == 'pdf')
                                                                    <div>
                                                                        <iframe src="/res/vouchers/{{ $voucher->archivo }}" width="200"
                                                                                height="200"></iframe>

                                                                    </div>
                                                                    Ampliar
                                                                @else
                                                                    <img src="/res/vouchers/{{ $voucher->archivo }}" width="150" height="150">
                                                                @endif
                                                            </a>
                                                        @endif
                                                    </td>
                                                    <td class="text-center">
                                                        @if ($voucher->revisado)
                                                            <div class="label label-success">Revisado</div>
                                                            @if ($voucher->valido)
                                                                <div class="label label-success">Válido</div>
                                                            @else
                                                                <div class="label label-danger">No válido</div>
                                                            @endif
                                                        @else
                                                            <div class="label label-danger">No revisado</div>
                                                        @endif
                                                    </td>
                                                    <td class="text-center">
                                                        <form action="/vouchers/{{ $voucher->id }}"
                                                              onSubmit="if(!confirm('Eliminar voucher?')){return false;}"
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
                                                <th class="text-center">S/. {{ $vouchers->sum('monto') }}</th>
                                                <th></th>
                                                <th></th>
                                            </tr>
                                        </tfooter>
                                    </table>
                                </div>
                            </div>
                        @endif

                    </form>
                </div>
            </div>
        </div>
        --}}
    </div>
@endsection
{{-- Custom Imports --}}
@section('css')
@endsection
@section('js')
    <script src="https://cdn.jsdelivr.net/npm/bs5-lightbox@1.8.2/dist/index.bundle.min.js"></script>
@endsection
