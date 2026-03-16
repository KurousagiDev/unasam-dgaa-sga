@extends('print.layout')

@section('title', 'Resumen de carga - ' . (isset($departamento_nombre) ? $departamento_nombre : '') . ' - ' . (isset($semestre) ? $semestre : ''))

@section('content')
    <div class="container">
        @include('auth._header')

        {{-- Cabecera del reporte --}}
        <div class="row">
            <div class="col-xs-8">
                <h1 style="margin-top: 0;">Resumen de carga <small>(múltiples docentes)</small></h1>
            </div>
            <div class="col-xs-4 text-right">
                <p style="margin: 0;">
                    <span class="label label-default">{{ isset($semestre_nombre) ? $semestre_nombre : (isset($semestre) ? $semestre : '') }}</span>
                </p>
                <p style="margin: 5px 0 0 0; font-size: 12px;">{{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}</p>
            </div>
        </div>
        <div class="row" style="margin-bottom: 15px;">
            <div class="col-xs-12">
                <p style="margin: 0;">
                    <strong>Departamento:</strong>
                    <span class="label label-primary" style="font-size: 12px;">{{ isset($departamento_nombre) ? $departamento_nombre : '—' }}</span>
                </p>
            </div>
        </div>

        @php $total_cursos = isset($cursos) ? count($cursos) : 0; @endphp
        @forelse($cursos ?? [] as $cursoIdx => $curso)
            <div class="" style="margin-bottom: 20px; padding: 12px 15px;">
                {{-- Título del curso --}}
                <div class="row">
                    <div class="col-xs-12">
                        <h3 style="margin: 0 0 10px 0;">
                            <span class="label label-primary" style="font-size: 14px;">{{ isset($curso['Curso']) ? $curso['Curso'] : '' }}</span>
                            {{ isset($curso['Nombre']) ? $curso['Nombre'] : '' }}
                        </h3>
                    </div>
                </div>
                <div class="row" style="margin-bottom: 12px;">
                    <div class="col-xs-6">
                        <span class="text-muted">Escuela:</span> {{ isset($curso['nombre_escuela']) ? $curso['nombre_escuela'] : (isset($curso['Escuela']) ? $curso['Escuela'] : '—') }}
                    </div>
                    <div class="col-xs-6">
                        <span class="label label-default">Ciclo {{ isset($curso['Ciclo']) ? $curso['Ciclo'] : '—' }}</span>
                        <span class="label label-default">{{ isset($curso['NumeroCreditos']) ? $curso['NumeroCreditos'] : '—' }} créd.</span>
                    </div>
                </div>

                @php $secciones = isset($curso['secciones']) ? $curso['secciones'] : []; @endphp

                {{-- Secciones (docentes de teoría) --}}
                <div class="row">
                    <div class="col-xs-12">
                        <h4 style="margin: 0 0 8px 0;">
                            <span class="label label-info">Secciones (teoría)</span>
                        </h4>
                        <table class="table table-bordered table-condensed" style="margin-bottom: 15px;">
                            <thead>
                                <tr class="active">
                                    <th style="width: 80px;">Sección</th>
                                    <th>Docente</th>
                                    <th class="text-center" style="width: 100px;">Rol</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($secciones as $seccion)
                                    @php $docentes = isset($seccion['docentes']) ? $seccion['docentes'] : []; @endphp
                                    @if(count($docentes) > 0)
                                        @foreach($docentes as $docIdx => $doc)
                                            <tr>
                                                @if($docIdx === 0)
                                                    <td rowspan="{{ count($docentes) }}" class="text-center">
                                                        <span class="badge" style="font-size: 12px; background-color: #5bc0de;">S{{ isset($seccion['codigo']) ? $seccion['codigo'] : '—' }}</span>
                                                    </td>
                                                @endif
                                                <td>{{ isset($doc['docente_nombre']) ? $doc['docente_nombre'] : '—' }}</td>
                                                <td class="text-center">
                                                    @if(!empty($doc['es_principal']))
                                                        <span class="label label-success">Principal</span>
                                                    @else
                                                        <span class="label label-default">Auxiliar</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td class="text-center">
                                                <span class="badge" style="font-size: 12px; background-color: #5bc0de;">S{{ isset($seccion['codigo']) ? $seccion['codigo'] : '—' }}</span>
                                            </td>
                                            <td colspan="2" class="text-muted">Sin docentes asignados</td>
                                        </tr>
                                    @endif
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-muted text-center">Sin secciones</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Grupos de práctica --}}
                <div class="row">
                    <div class="col-xs-12">
                        <h4 style="margin: 0 0 8px 0;">
                            <span class="label label-info">Grupos de práctica</span>
                        </h4>
                        <table class="table table-bordered table-condensed" style="margin-bottom: 0;">
                            <thead>
                                <tr class="active">
                                    <th style="width: 80px;">Sección</th>
                                    <th style="width: 80px;">Grupo</th>
                                    <th>Docentes</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $hay_grupos = false; @endphp
                                @foreach($secciones as $seccion)
                                    @foreach(isset($seccion['grupos']) ? $seccion['grupos'] : [] as $grupo)
                                        @php $hay_grupos = true; @endphp
                                        <tr>
                                            <td class="text-center">
                                                <span class="badge" style="font-size: 11px; background-color: #5bc0de;">S{{ isset($seccion['codigo']) ? $seccion['codigo'] : '—' }}</span>
                                            </td>
                                            <td class="text-center">
                                                <span class="label label-primary">G{{ isset($grupo['codigo']) ? $grupo['codigo'] : '—' }}</span>
                                            </td>
                                            <td>
                                                @if(!empty($grupo['docentes']))
                                                    {{ implode(', ', array_filter(array_column($grupo['docentes'], 'docente_nombre'))) }}
                                                @else
                                                    <span class="text-muted">Sin docentes</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                @endforeach
                                @if(!$hay_grupos)
                                    <tr>
                                        <td colspan="3" class="text-muted text-center">Sin grupos</td>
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
            <div class="alert alert-info" style="margin-top: 15px;">
                No hay cursos con múltiples docentes para este departamento y semestre.
            </div>
        @endforelse
    </div>
@endsection
