@extends('print.layout')

@section('title', 'Reporte por docente - ' . ($docente->NombreCompleto ?? $docente->Trabajador) . ' - ' . $semestre)

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-xs-8">
                <img src="{{ public_path('images/logo_frase_md.png') }}" width="280" height="72" alt="Unasam">
            </div>
            <div class="col-xs-4 text-right">
                <h5 style="margin: 0;">Vicerrectorado académico</h5>
                <small>Oficina General de Estudios</small>
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-xs-8">
                <h4 style="margin: 0 0 5px 0;">Carga académica SEMESTRAL<small>{{ $semestre }}</small></h4>
            </div>
            <div class="col-xs-4 text-right">
                <span>{{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}</span><br>
                <small>{{ user()->getId() }}</small>
            </div>
        </div>
        <div class="row" style="margin-bottom: 10px;">
            <div class="col-xs-12">
                <h4 style="margin: 0;">{{ $docente->NombreCompleto ?? $docente->Trabajador }} <small>{{ $docente->Trabajador }}</small></h4>
            </div>
        </div>
        <div class="row" style="margin-bottom: 15px;">
            <div class="col-xs-12">
                <p style="margin: 0;"><strong>Departamento académico:</strong> {{ $docente->departamento ? $docente->departamento->nombre : '—' }}</p>
            </div>
        </div>

        <table class="table table-bordered table-condensed">
            <thead>
                <tr class="active">
                    <th colspan="11" style="text-align: left;">
                        Carga académica
                        <span style="float: right;">AÑO Y SEMESTRE ACADÉMICO: {{ $semestre }}</span>
                    </th>
                </tr>
                <tr class="active" style="font-size: 11px;">
                    <th style="width: 3%;">N°</th>
                    <th style="width: 5%;"></th>
                    <th>Cursos asignados</th>
                    <th style="width: 5%;" class="text-center">Ciclo</th>
                    <th>Escuela</th>
                    <th style="width: 4%;" class="text-center">Cred.</th>
                    <th style="width: 5%;" class="text-center">Sec.</th>
                    <th style="width: 4%;" class="text-center">Grup.</th>
                    <th style="width: 4%;" class="text-center">HT</th>
                    <th style="width: 6%;" class="text-center">HP</th>
                    <th style="width: 4%;" class="text-center">Total</th>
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
                <tr class="active">
                    <td colspan="10" class="text-right"><strong>Total de horas asignadas:</strong></td>
                    <td class="text-center"><strong>{{ number_format((float) $totalHoras, 2) }}</strong></td>
                </tr>
            </tbody>
        </table>

        @if(!empty($semanasHorario) && !empty($horariosPorSemana))
            @foreach ($semanasHorario as $numSemana)
                @php
                    $slotsSemana = $horariosPorSemana[$numSemana] ?? [];
                    $grid = [];
                    foreach ($slotsSemana as $s) {
                        $grid[$s['bloque_id']][$s['dia']] = $s;
                    }
                @endphp
                <div style="margin-top: 20px; page-break-inside: avoid;">
                    <h5 style="margin: 0 0 8px 0;">Horario — Semana {{ $numSemana }}</h5>
                    <table class="table table-bordered table-condensed" style="font-size: 11px; table-layout: fixed; width: 100%;">
                        <colgroup>
                            <col style="width: 12%;">
                            @foreach ($diasNombres as $d)
                                <col style="width: 14.6666%;">
                            @endforeach
                        </colgroup>
                        <thead>
                            <tr class="active">
                                <th class="text-center">Bloque</th>
                                @foreach ($diasNombres as $d)
                                    <th class="text-center">{{ $d }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($bloquesHorario as $bloque)
                                <tr>
                                    <td class="text-center">{{ $bloque['rango'] }}</td>
                                    @foreach (range(0, count($diasNombres) - 1) as $dia)
                                        <td class="text-center" style="padding: 4px; @if(isset($grid[$bloque['id']][$dia])) background-color: {{ $grid[$bloque['id']][$dia]['color'] ?? '#f8f9fa' }}; color: #000; @endif">
                                            @if(isset($grid[$bloque['id']][$dia]))
                                                @php $s = $grid[$bloque['id']][$dia]; @endphp
                                                <span style="display: block; font-weight: bold;">{{ $s['nombre'] }} ({{ $s['tipo'] }})</span>
                                                <span style="font-size: 10px;">{{ $s['ambiente'] ?? '—' }}</span>
                                            @else
                                                —
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <p style="margin: 5px 0 0 0; font-size: 10px; color: #666;"><strong>T</strong> Teoría &nbsp; <strong>P</strong> Práctica</p>
                    @if(!empty($cursoColores) && !empty($cargas))
                        <p style="margin: 5px 0 0 0; font-size: 10px;"><strong>Cursos:</strong>
                            @foreach ($cargas as $carga)
                                <span style="background-color: {{ $cursoColores[$carga->curso] ?? '#f8f9fa' }}; color: #000; border: 1px solid #333; padding: 1px 6px; margin-left: 4px;">{{ $carga->nombre }}</span>
                            @endforeach
                        </p>
                    @endif
                </div>
            @endforeach
        @endif
    </div>
@endsection

@section('css')
    <style>
    </style>
@endsection
