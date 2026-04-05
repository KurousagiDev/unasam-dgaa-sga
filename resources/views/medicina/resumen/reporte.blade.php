@extends('layouts.nifty4.app')

@section('header')
    <div class="content__wrap py-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent p-0">
                <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none">Inicio</a></li>
                <li class="breadcrumb-item"><a href="{{ route('medicina.carga.index') }}" class="text-decoration-none">Medicina - Carga</a></li>
                <li class="breadcrumb-item"><a href="{{ route('medicina.resumen.index') }}" class="text-decoration-none">Resumen</a></li>
                <li class="breadcrumb-item active" aria-current="page">Reporte por docente</li>
            </ol>
        </nav>
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <h1 class="page-title mb-1 mt-3 display-6 fw-bold">Reporte por docente</h1>
                <p class="lead mb-0">{{ $docente->NombreCompleto ?? $docente->Trabajador }} <span class="text-muted">({{ $docente->Trabajador }})</span></p>
            </div>
            <a href="{{ route('medicina.resumen.reporte.pdf', $docente->Trabajador) }}" target="_blank" class="btn btn-danger btn-sm mt-3" title="Abrir reporte en PDF">
                <i class="pli-file"></i> Descargar PDF
            </a>
        </div>
    </div>
@endsection

@section('content')
    {{-- Cabecera de carga (basada en pages/trabajador/carga/show.blade.php) --}}
    <div class="card border shadow-sm mb-4">
        <div class="card-body">
            <div class="row align-items-center mb-3">
                <div class="col-auto">
                    <img src="{{ asset('images/logo_frase_md.png') }}" width="350" height="90" alt="Unasam" class="img-fluid">
                </div>
                <div class="col text-end">
                    <h5 class="mb-0">Vicerrectorado académico</h5>
                    <small class="text-muted">Oficina General de Estudios</small>
                </div>
            </div>
            <hr>
            <div class="row mb-2">
                <div class="col-md-8">
                    <h4 class="mb-0">Carga académica <small class="text-muted">{{ $semestre }}</small></h4>
                </div>
                <div class="col-md-4 text-md-end">
                    <span class="text-muted">{{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}</span><br>
                    <span class="small">{{ user()->getId() }}</span>
                </div>
            </div>
            <div class="row mb-2">
                <div class="col-12">
                    <h5>{{ $docente->NombreCompleto ?? $docente->Trabajador }} <small class="text-muted">{{ $docente->Trabajador }}</small></h5>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-12">
                    <p class="mb-0"><strong>Departamento académico:</strong> {{ $docente->departamento ? $docente->departamento->nombre : '—' }}</p>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-condensed mb-0 table-fixed">
                    <colgroup>
                        <col style="width: 5%;">
                        <col style="width: 8%;">
                        <col style="width: 27%;">
                        <col style="width: 6%;">
                        <col style="width: 20%;">
                        <col style="width: 6%;">
                        <col style="width: 6%;">
                        <col style="width: 6%;">
                        <col style="width: 5%;">
                        <col style="width: 6%;">
                        <col style="width: 5%;">
                    </colgroup>
                    <thead>
                        <tr class="table-light">
                            <th colspan="11" class="py-2">
                                Carga académica
                                <span class="float-end">AÑO Y SEMESTRE ACADÉMICO: {{ $semestre }}</span>
                            </th>
                        </tr>
                        <tr class="table-light">
                            <th width="3%">N°</th>
                            <th width="5%"></th>
                            <th>Cursos asignados</th>
                            <th width="5%">Ciclo</th>
                            <th>Escuela</th>
                            <th width="4%">Cred.</th>
                            <th width="5%">Sec.</th>
                            <th width="4%">Grup.</th>
                            <th width="4%">HT</th>
                            <th width="6%">HP</th>
                            <th width="4%">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($cargas as $carga)
                            <tr>
                                <td>{{ $carga->numero }}</td>
                                <td>{{ $carga->curso }}</td>
                                <td>{{ $carga->nombre }}</td>
                                <td class="text-center">{{ $carga->ciclo }}</td>
                                <td>{{ $carga->escuelita }}</td>
                                <td class="text-center">{{ $carga->numerocreditos }}</td>
                                <td class="text-center">{{ $carga->seccion }}</td>
                                <td class="text-center">{{ $carga->grupo }}</td>
                                <td class="text-center">{{ is_numeric($carga->horasteoria) ? number_format((float) $carga->horasteoria, 2) : $carga->horasteoria }}</td>
                                <td class="text-center">{{ is_numeric($carga->horaspractica) ? number_format((float) $carga->horaspractica, 2) : $carga->horaspractica }}@if(is_numeric($carga->horasreales) && is_numeric($carga->horaspractica) && (float)$carga->horasreales !== (float)$carga->horaspractica) ({{ number_format((float)$carga->horasreales, 2) }})@endif</td>
                                <td class="text-center">{{ number_format((float) $carga->total, 2) }}</td>
                            </tr>
                        @endforeach
                        <tr class="table-light fw-bold">
                            <td colspan="10" class="text-end">Total de horas asignadas:</td>
                            <td class="text-center">{{ number_format((float) $totalHoras, 2) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Horario por semana (3 semanas aleatorias, rangos según HT/HP) --}}
    @if(!empty($semanasHorario) && !empty($horariosPorSemana))
        <div class="card border shadow-sm mb-4">
            <div class="card-header bg-light">
                <ul class="nav nav-tabs card-header-tabs" role="tablist">
                    @foreach ($semanasHorario as $idx => $numSemana)
                        <li class="nav-item" role="presentation">
                            <button class="nav-link {{ $idx === 0 ? 'active' : '' }}"
                                    id="tab-semana-{{ $numSemana }}"
                                    data-bs-toggle="tab"
                                    data-bs-target="#pane-semana-{{ $numSemana }}"
                                    type="button"
                                    role="tab"
                                    aria-controls="pane-semana-{{ $numSemana }}"
                                    aria-selected="{{ $idx === 0 ? 'true' : 'false' }}">
                                Semana {{ $numSemana }}
                            </button>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="card-body p-2">
                <div class="tab-content">
                    @foreach ($semanasHorario as $idx => $numSemana)
                        @php
                            $slotsSemana = $horariosPorSemana[$numSemana] ?? [];
                            $grid = [];
                            foreach ($slotsSemana as $s) {
                                $grid[$s['bloque_id']][$s['dia']] = $s;
                            }
                        @endphp
                        <div class="tab-pane fade {{ $idx === 0 ? 'show active' : '' }}"
                             id="pane-semana-{{ $numSemana }}"
                             role="tabpanel"
                             aria-labelledby="tab-semana-{{ $numSemana }}">
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm mb-0 table-fixed">
                                    <colgroup>
                                        <col style="width: 10%;">
                                        @foreach ($diasNombres as $d)
                                            <col style="width: 15%;">
                                        @endforeach
                                    </colgroup>
                                    <thead>
                                        <tr class="table-light">
                                            <th class="text-center">Bloque</th>
                                            @foreach ($diasNombres as $d)
                                                <th class="text-center">{{ $d }}</th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($bloquesHorario as $bloque)
                                            <tr>
                                                <td class="text-end text-muted small pe-2">{{ $bloque['rango'] }}</td>
                                                @foreach (range(0, count($diasNombres) - 1) as $dia)
                                                    <td class="p-1 small">
                                                        @if(isset($grid[$bloque['id']][$dia]))
                                                            @php $s = $grid[$bloque['id']][$dia]; @endphp
                                                            <div style="background-color: {{ $s['color'] ?? '#f8f9fa' }}; color: #000;" class="p-2 rounded">
                                                                <span class="d-block fw-semibold">{{ $s['nombre'] }} ({{ $s['tipo'] }})</span>
                                                                <span class="small" title="Ambiente">{{ $s['ambiente'] ?? '—' }}</span>
                                                            </div>
                                                        @else
                                                            —
                                                        @endif
                                                    </td>
                                                @endforeach
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endforeach
                </div>
                <p class="small text-muted mt-2 mb-0">
                    <span class="badge bg-primary">T</span> Teoría &nbsp; <span class="badge bg-success">P</span> Práctica
                </p>
                @if(!empty($cursoColores) && !empty($cargas))
                    <p class="small mt-2 mb-0"><strong>Cursos:</strong>
                        @foreach ($cargas as $carga)
                            <span style="background-color: {{ $cursoColores[$carga->curso] ?? '#f8f9fa' }}; color: #000;" class="badge border border-dark ms-1">{{ $carga->nombre }}</span>
                        @endforeach
                    </p>
                @endif
            </div>
        </div>
    @endif
@endsection

@section('css')
    <style>
        .table-bordered td, .table-bordered th { border-color: #7f7f7f !important; }
        .table-fixed { table-layout: fixed; width: 100%; }
        .table-fixed td, .table-fixed th { word-wrap: break-word; overflow-wrap: anywhere; }
    </style>
@endsection
