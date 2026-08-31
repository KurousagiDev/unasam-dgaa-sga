@extends('print.layout')
@section('title', 'Alternativas de horario - ' . $cursoInfo->Curso)

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-xs-12">
                <img src="{{ public_path() . '/images/logo_frase_md.png' }}" style="float: left;" width="300px" height="80px" alt="Unasam">
                <h4 class="text-center pull-right">
                    Vicerrectorado académico <br>
                    <small>Oficina General de Estudios</small>
                </h4>
            </div>
        </div>
        <hr>

        <div class="row">
            <div class="col-xs-8">
                <h3>
                    Alternativas de horarios disponibles de cursos
                    <small>{{ $semestre }}</small>
                </h3>
            </div>
            <div class="col-xs-4 text-right">
                {{ \Carbon\Carbon::now()->format('Y-m-d H:i:s') }}<br>
                {{ user()->getId() }}
            </div>
        </div>

        <div class="row">
            <div class="col-xs-12">
                <p><strong>Escuela:</strong> {{ $escuela->nombre }}</p>
                <p><strong>Currícula:</strong> {{ $curricula }}</p>
                <p><strong>Curso:</strong> {{ $cursoInfo->Curso }} - {{ $cursoInfo->Codigo }} - {{ encode($cursoInfo->Nombre) }}</p>
            </div>
        </div>

        <div class="row">
            <div class="col-xs-12">
                <table class="table table-bordered table-condensed">
                    <thead>
                        <tr>
                            <th width="16%" class="text-center">Hora</th>
                            <th width="14%" class="text-center">Lunes</th>
                            <th width="14%" class="text-center">Martes</th>
                            <th width="14%" class="text-center">Miércoles</th>
                            <th width="14%" class="text-center">Jueves</th>
                            <th width="14%" class="text-center">Viernes</th>
                            <th width="14%" class="text-center">Sábado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tabla as $fila)
                            <tr>
                                <td class="text-center">
                                    <div>{{ $fila['inicio'] }} - {{ $fila['fin'] }}</div>
                                </td>
                                @foreach ($dias as $dia)
                                    @php
                                        $alumnos = trim((string) ($fila['dias'][$dia] ?? ''));
                                        $tieneCruce = $alumnos !== '' && (int) $alumnos > 0;
                                        $claseCelda = $dia === 'SA'
                                            ? ($tieneCruce ? 'celda-sabado' : 'celda-sabado-libre')
                                            : ($tieneCruce ? 'celda-cruce' : 'celda-libre');
                                    @endphp
                                    <td class="text-center {{ $claseCelda }}">
                                        @if ($tieneCruce)
                                            <span class="texto-cruce">
                                                Cruce con
                                                <span class="numero-cruce">{{ $alumnos }}</span>
                                                alumno(s)
                                            </span>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                            @if ((int) $fila['id'] === 113 || (int) $fila['id'] === 119)
                                <tr class="fila-break fila-descanso text-center">
                                    <td colspan="7"><h5>Descanso</h5></td>
                                </tr>
                            @endif
                            @if ((int) $fila['id'] === 6)
                                <tr class="fila-break fila-refrigerio text-center">
                                    <td colspan="7"><h5>REFRIGERIO</h5></td>
                                </tr>
                            @endif
                        @empty
                            <tr>
                                <td class="text-center" colspan="7">No hay datos de horario para el curso seleccionado.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@section('css')
    <style>
        .container {
            font-family: 'Actor', Arial, sans-serif;
        }

        td, th {
            border-color: #7f7f7f !important;
            vertical-align: middle !important;
            font-size: 11px;
            padding: 6px 4px !important;
        }

        .celda-cruce {
            background-color: #d9e2ec;
        }

        .celda-libre {
            background-color: #9be7a7;
        }

        .celda-sabado {
            background-color: #d9e2ec;
        }

        .celda-sabado-libre {
            background-color: #ffffff;
        }

        .texto-cruce {
            font-size: 9px;
            color: #444;
            display: inline-block;
            line-height: 1.2;
        }

        .numero-cruce {
            font-size: 16px;
            font-weight: 700;
            color: #1f2937;
            margin: 0 2px;
        }

        .slot-id {
            display: inline-block;
            font-size: 10px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 2px;
        }

        .fila-break td {
            padding: 2px 0 !important;
        }

        .fila-break h5 {
            margin: 0;
            font-family: 'Actor', Arial, sans-serif;
            font-weight: 700;
        }

        .fila-descanso {
            background-color: #c8c8c8;
            color: #000;
        }

        .fila-refrigerio {
            background-color: #8e8d96;
            color: #fff;
        }
    </style>
@endsection
