@extends('print.layout')
@section('title', 'Cátedra compartida - ' . $alumno->NombreCompleto)

@section('content')
    <div class="container">
        @include('auth._header')

        <div class="row">
            <div class="col-xs-12" style="margin-bottom: 20px; padding-bottom: 12px; border-bottom: 1px solid #ddd;">
                <div class="row">
                    <div class="col-xs-8">
                        <h1 style="margin: 0; font-size: 22px; font-weight: 600; color: #333;">Resumen de cátedra compartida</h1>
                        <p style="margin: 4px 0 0 0; font-size: 13px; color: #666;">{{ $alumno->NombreCompleto }} · {{ $alumno->getId() }}</p>
                    </div>
                    <div class="col-xs-4 text-right">
                        <p style="margin: 0; font-size: 13px; color: #555;">Semestre {{ $semestre->Semestre }}</p>
                        <p style="margin: 2px 0 0 0; font-size: 12px; color: #888;">{{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row" style="margin-top: 12px;">
            <div class="col-xs-12">
                <p style="margin: 0 0 6px 0; font-size: 11px; color: #666; text-transform: uppercase; letter-spacing: 0.5px;">Resumen de cursos (sección y grupo del alumno)</p>
                <table class="table table-condensed" style="font-size: 11px; border: 1px solid #e0e0e0;">
                    <thead>
                        <tr style="background: #f8f8f8;">
                            <th style="border-color: #e8e8e8; font-size: 12px; font-weight: 600; color: #555;">Curso</th>
                            <th style="width: 8%; border-color: #e8e8e8; font-size: 12px; font-weight: 600; color: #555;">Ciclo</th>
                                    <th style="width: 10%; border-color: #e8e8e8; font-size: 12px; font-weight: 600; color: #555;">Tipo</th>
                            <th style="width: 8%; border-color: #e8e8e8; font-size: 12px; font-weight: 600; color: #555;">Sección</th>
                            <th style="width: 8%; border-color: #e8e8e8; font-size: 12px; font-weight: 600; color: #555;">Grupo</th>
                                    <th style="border-color: #e8e8e8; font-size: 12px; font-weight: 600; color: #555;">Docentes</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($resumenCursos as $curso)
                            <tr>
                                <td style="border-color: #e8e8e8;">{{ $curso['curso_codigo'] }} - {{ encode($curso['curso_nombre']) }}</td>
                                <td class="text-center" style="border-color: #e8e8e8;">{{ $curso['ciclo'] }}</td>
                                        <td class="text-center" style="border-color: #e8e8e8;">{{ $curso['tipo'] }}</td>
                                <td class="text-center" style="border-color: #e8e8e8;">{{ $curso['seccion'] }}</td>
                                <td class="text-center" style="border-color: #e8e8e8;">{{ $curso['grupo'] }}</td>
                                        <td style="border-color: #e8e8e8;">{{ !empty($curso['docentes']) ? implode(', ', $curso['docentes']) : 'Sin docente' }}</td>
                            </tr>
                        @empty
                            <tr>
                                        <td colspan="6" class="text-center" style="border-color: #e8e8e8; color: #999;">No registra cursos de cátedra compartida en este semestre.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if(!empty($semanasHorario) && !empty($horariosPorSemana))
            @foreach($semanasHorario as $semana)
                @php
                    $slotsSemana = $horariosPorSemana[$semana] ?? [];
                    $grid = [];
                    foreach ($slotsSemana as $s) {
                            if (!isset($grid[$s['bloque_id']][$s['dia']])) {
                                $grid[$s['bloque_id']][$s['dia']] = [];
                            }
                            $grid[$s['bloque_id']][$s['dia']][] = $s;
                    }
                @endphp
                <div class="row" style="margin-top: 12px; page-break-inside: avoid;">
                    <div class="col-xs-12">
                        <p style="margin: 0 0 6px 0; font-size: 11px; color: #666; text-transform: uppercase; letter-spacing: 0.5px;">Horario · Semana {{ $semana }}</p>
                        <table class="table table-condensed" style="font-size: 10px; border: 1px solid #e0e0e0;">
                            <thead>
                                <tr style="background: #f8f8f8;">
                                    <th style="width: 14%; border-color: #e8e8e8; font-size: 12px; font-weight: 600; color: #555;">Hora</th>
                                    @foreach($diasNombres as $diaNombre)
                                        <th style="border-color: #e8e8e8; font-size: 12px; font-weight: 600; color: #555;">{{ $diaNombre }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($bloquesHorario as $bloque)
                                    <tr>
                                        <td class="text-center" style="border-color: #e8e8e8; color: #666;">{{ $bloque['rango'] }}</td>
                                        @foreach(range(0, count($diasNombres) - 1) as $dia)
                                            <td class="text-center" style="padding: 3px; border-color: #e8e8e8;">
                                                @if(isset($grid[$bloque['id']][$dia]))
                                                    @php
                                                        $celdasAgrupadas = [];
                                                        foreach ($grid[$bloque['id']][$dia] as $celda) {
                                                            $clave = $celda['curso_nombre'] . '|' . $celda['tipo'] . '|' . $celda['ambiente'];
                                                            if (!isset($celdasAgrupadas[$clave])) {
                                                                $celdasAgrupadas[$clave] = [
                                                                    'curso_nombre' => $celda['curso_nombre'],
                                                                    'tipo' => $celda['tipo'],
                                                                    'ambiente' => $celda['ambiente'],
                                                                    'color' => $celda['color'],
                                                                    'docentes' => [],
                                                                ];
                                                            }
                                                            $celdasAgrupadas[$clave]['docentes'][] = $celda['docente'];
                                                        }
                                                    @endphp
                                                    @foreach($celdasAgrupadas as $celda)
                                                        <div style="background-color: {{ $celda['color'] }}; color: #000; padding: 3px; margin-bottom: 2px;">
                                                            <div><strong>{{ $celda['curso_nombre'] }}</strong> ({{ $celda['tipo'] }})</div>
                                                            <div>{{ implode(', ', array_values(array_unique(array_filter($celda['docentes'])))) }}</div>
                                                            <div style="color: #555;">{{ $celda['ambiente'] }}</div>
                                                        </div>
                                                    @endforeach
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
        @else
            <div class="row" style="margin-top: 12px;">
                <div class="col-xs-12">
                    <p class="text-muted">No hay horarios registrados para este semestre.</p>
                </div>
            </div>
        @endif
    </div>
@endsection
