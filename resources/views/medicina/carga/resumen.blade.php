@extends('print.layout')

@section('title', 'Resumen de carga - ' . (isset($departamento_nombre) ? $departamento_nombre : '') . ' - ' . (isset($semestre) ? $semestre : ''))

@section('content')
    <div class="container">
        @include('auth._header')

        {{-- Cabecera del reporte --}}
        <div class="row" style="margin-bottom: 20px; padding-bottom: 12px; border-bottom: 1px solid #ddd;">
            <div class="col-xs-8">
                <h1 style="margin: 0; font-size: 22px; font-weight: 600; color: #333;">Resumen de carga</h1>
                <p style="margin: 4px 0 0 0; font-size: 13px; color: #666;">Cátedra compartida · {{ isset($departamento_nombre) ? $departamento_nombre : '—' }}</p>
            </div>
            <div class="col-xs-4 text-right">
                <p style="margin: 0; font-size: 13px; color: #555;">{{ isset($semestre_nombre) ? $semestre_nombre : (isset($semestre) ? $semestre : '') }}</p>
                <p style="margin: 2px 0 0 0; font-size: 12px; color: #888;">{{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}</p>
            </div>
        </div>

        @php $total_cursos = isset($cursos) ? count($cursos) : 0; @endphp
        @forelse($cursos ?? [] as $cursoIdx => $curso)
            <div style="margin-bottom: 24px;">
                {{-- Título del curso --}}
                <div class="row" style="margin-bottom: 8px;">
                    <div class="col-xs-12">
                        <p style="margin: 0; font-size: 11px; color: #888; text-transform: uppercase; letter-spacing: 0.5px;">{{ isset($curso['Curso']) ? $curso['Curso'] : '' }} · Ciclo {{ isset($curso['Ciclo']) ? $curso['Ciclo'] : '—' }} · {{ isset($curso['NumeroCreditos']) ? $curso['NumeroCreditos'] : '—' }} créd.</p>
                        <h3 style="margin: 2px 0 0 0; font-size: 16px; font-weight: 600; color: #333;">{{ isset($curso['Nombre']) ? $curso['Nombre'] : '' }}</h3>
                        <p style="margin: 2px 0 0 0; font-size: 12px; color: #666;">{{ isset($curso['nombre_escuela']) ? $curso['nombre_escuela'] : (isset($curso['Escuela']) ? $curso['Escuela'] : '—') }}</p>
                    </div>
                </div>

                @php $secciones = isset($curso['secciones']) ? $curso['secciones'] : []; @endphp

                {{-- Secciones (docentes de teoría) --}}
                <div class="row">
                    <div class="col-xs-12">
                        <p style="margin: 0 0 6px 0; font-size: 11px; color: #666; text-transform: uppercase; letter-spacing: 0.5px;">Secciones (teoría)</p>
                        <table class="table table-condensed" style="margin-bottom: 14px; border: 1px solid #e0e0e0;">
                            <thead>
                                <tr style="background: #f8f8f8;">
                                    <th style="width: 70px; border-color: #e8e8e8; font-size: 12px; font-weight: 600; color: #555;">Sección</th>
                                    <th style="border-color: #e8e8e8; font-size: 12px; font-weight: 600; color: #555;">Docente</th>
                                    <th class="text-center" style="width: 90px; border-color: #e8e8e8; font-size: 12px; font-weight: 600; color: #555;">Rol</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($secciones as $seccion)
                                    @php $docentes = isset($seccion['docentes']) ? $seccion['docentes'] : []; @endphp
                                    @if(count($docentes) > 0)
                                        @foreach($docentes as $docIdx => $doc)
                                            <tr>
                                                @if($docIdx === 0)
                                                    <td rowspan="{{ count($docentes) }}" class="text-center" style="border-color: #e8e8e8; font-size: 12px; color: #555;">S{{ isset($seccion['codigo']) ? $seccion['codigo'] : '—' }}</td>
                                                @endif
                                                <td style="border-color: #e8e8e8; font-size: 12px;">{{ isset($doc['docente_nombre']) ? $doc['docente_nombre'] : '—' }}</td>
                                                <td class="text-center" style="border-color: #e8e8e8; font-size: 12px; color: #666;">{{ !empty($doc['es_principal']) ? 'Titular' : 'Asistente' }}</td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td class="text-center" style="border-color: #e8e8e8; font-size: 12px; color: #555;">S{{ isset($seccion['codigo']) ? $seccion['codigo'] : '—' }}</td>
                                            <td colspan="2" style="border-color: #e8e8e8; font-size: 12px; color: #999;">Sin docentes asignados</td>
                                        </tr>
                                    @endif
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center" style="border-color: #e8e8e8; font-size: 12px; color: #999;">Sin secciones</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Grupos de práctica --}}
                <div class="row">
                    <div class="col-xs-12">
                        <p style="margin: 0 0 6px 0; font-size: 11px; color: #666; text-transform: uppercase; letter-spacing: 0.5px;">Grupos de práctica</p>
                        <table class="table table-condensed" style="margin-bottom: 0; border: 1px solid #e0e0e0;">
                            <thead>
                                <tr style="background: #f8f8f8;">
                                    <th style="width: 70px; border-color: #e8e8e8; font-size: 12px; font-weight: 600; color: #555;">Sección</th>
                                    <th style="width: 70px; border-color: #e8e8e8; font-size: 12px; font-weight: 600; color: #555;">Grupo</th>
                                    <th style="border-color: #e8e8e8; font-size: 12px; font-weight: 600; color: #555;">Docentes</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $hay_grupos = false; @endphp
                                @foreach($secciones as $seccion)
                                    @foreach(isset($seccion['grupos']) ? $seccion['grupos'] : [] as $grupo)
                                        @php $hay_grupos = true; @endphp
                                        <tr>
                                            <td class="text-center" style="border-color: #e8e8e8; font-size: 12px; color: #555;">S{{ isset($seccion['codigo']) ? $seccion['codigo'] : '—' }}</td>
                                            <td class="text-center" style="border-color: #e8e8e8; font-size: 12px; color: #555;">G{{ isset($grupo['codigo']) ? $grupo['codigo'] : '—' }}</td>
                                            <td style="border-color: #e8e8e8; font-size: 12px;">
                                                @if(!empty($grupo['docentes']))
                                                    {{ implode(', ', array_filter(array_column($grupo['docentes'], 'docente_nombre'))) }}
                                                @else
                                                    <span style="color: #999;">Sin docentes</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                @endforeach
                                @if(!$hay_grupos)
                                    <tr>
                                        <td colspan="3" class="text-center" style="border-color: #e8e8e8; font-size: 12px; color: #999;">Sin grupos</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @if($cursoIdx < $total_cursos - 1)
                <div style="height: 15px;"></div>
            @endif
        @empty
            <p style="margin: 20px 0 0 0; padding: 14px; font-size: 13px; color: #666; border: 1px solid #e8e8e8; background: #fafafa;">
                No hay cursos de cátedra compartida para este departamento y semestre.
            </p>
        @endforelse
    </div>
@endsection
