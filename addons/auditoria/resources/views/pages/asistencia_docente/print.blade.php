@extends('print.layout')

@section('title', 'Auditoría de asistencia - ' . ($docente ? $docente->NombreCompleto : $codigo) . ' - ' . $semestre)

@section('content')
    @foreach ($auditoria as $i => $bloque)
        <div class="container" style="{{ $i > 0 ? 'page-break-before: always' : '' }}">
            @include('auth._header')
            <div class="row">
                <div class="col-xs-9">
                    <h2 class="mar-no">Auditoría de asistencia por docente</h2> <br>
                    <h3 class="mar-no">{{ $docente ? $docente->NombreCompleto : $codigo }} 
                        <br> <small>Semestre: {{ $semestre }}</small></h3>
                </div>
                <div class="col-xs-3 text-right">
                    <div class="mar-no">{{ Carbon::now()->format('d/m/Y H:i') }}</div>
                    <div>{{ user()->getId() }}</div>
                </div>
            </div>
            <div class="row">
                <div class="col-xs-12">
                    <h4>{{ $bloque['cabecera']['escuela_nombre'] ?? '—' }} · Currícula: {{ $bloque['cabecera']['curricula'] ?? '—' }}</h4>
                    <p class="mar-no"><strong>{{ $bloque['cabecera']['curso_codigo'] ?? '—' }}</strong> — {{ $bloque['cabecera']['curso_nombre'] ?? '—' }}</p>
                </div>
            </div>
            @if (count($bloque['sesiones']) > 0 && count($bloque['semanas']) > 0)
                <div class="row">
                    <div class="col-xs-12">
                        <table class="table table-bordered table-condensed">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 60px;">Semana</th>
                                    @foreach ($bloque['sesiones'] as $s)
                                        <th class="text-center">{{ $s['tipo_sesion'] }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($bloque['semanas'] as $numero_semana)
                                    <tr>
                                        <td class="text-center"><strong>{{ $numero_semana }}</strong></td>
                                        @foreach ($bloque['sesiones'] as $s)
                                            @php
                                                $celda = $bloque['matriz'][$numero_semana][$s['numero_sesion']] ?? null;
                                                $estado = $celda['estado_resumen'] ?? '';
                                                $situacion = $celda['situacion'] ?? '';
                                                $colorName = $celda['color'] ?? null;
                                                $colorLower = strtolower((string) $colorName);
                                                $labelClase = 'label-default';
                                                if (in_array($colorLower, ['red'])) {
                                                    $labelClase = 'label-danger';
                                                } elseif (in_array($colorLower, ['green'])) {
                                                    $labelClase = 'label-success';
                                                } elseif (in_array($colorLower, ['yellow', 'orange'])) {
                                                    $labelClase = 'label-warning';
                                                } elseif (in_array($colorLower, ['blue'])) {
                                                    $labelClase = 'label-info';
                                                } elseif (in_array($colorLower, ['gray', 'grey'])) {
                                                    $labelClase = 'label-default';
                                                }
                                                $labelStyle = !in_array($colorLower, ['red','green','yellow','orange','blue','gray','grey']) && $colorName ? 'background-color: ' . e($colorName) . ';' : '';
                                            @endphp
                                            <td>
                                                @if ($celda)
                                                    <span class="label {{ $labelClase }}" @if($labelStyle) style="{{ $labelStyle }}" @endif>{{ $estado }}</span>
                                                    @if ($situacion)
                                                        <br><small>{{ $situacion }}</small>
                                                    @endif
                                                @else
                                                    <span>—</span>
                                                @endif
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @else
                <div class="row">
                    <div class="col-xs-12">
                        <p>Sin datos de asistencia para este curso.</p>
                    </div>
                </div>
            @endif
        </div>
    @endforeach
@endsection
@section('css')
    <style>
        td, th { vertical-align: middle !important; font-size: 11px; }
        .label { font-size: 10px; padding: 2px 6px; }
        small { font-size: 10px; }
    </style>
@endsection
