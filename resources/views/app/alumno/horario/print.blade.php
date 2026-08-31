@extends('print.layout')
@section('title', 'Horario - ' . $alumno->NombreCompleto)

{{-- Content --}}
@section('content')
    <div class="container">
        <div class="row">
            <div class="col-xs-12">
                <img src="{{ public_path() . '/images/logo_frase_md.png' }}" style="float: left;" width="350px" height="90px"
                    alt="Unasam">
                <h4 class="text-center pull-right">Vicerrectorado académico <br>
                    <small> Oficina General de Estudios</small>
                </h4>
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-xs-8">
                <h2>Horario personalizado
                    <small>{{ $semestre->Semestre }}</small>
                </h2>
            </div>
            <div class="col-xs-4 pull-right">
                <div class="text-right">
                    {{ Carbon::now() }}
                    <br>
                    {{ user()->getId() }}
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-8">
                <h4>{{ $alumno->NombreCompleto }}
                    <small>{{ $alumno->getId() }}</small>
                </h4>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-4">
                <p>
                    <strong>Escuela: </strong>{{ $alumno->escuela->nombre }}
                </p>
            </div>
            <div class="col-xs-4">
                <p><strong>Currícula: </strong>{{ $alumno->Curricula }}</p>
            </div>
        </div>
        <div class="panel-body">
            <div class="row">
                <h2>Listado de Cursos</h2>
                <table class="table table-bordered table-condensed" style="font-size: 12px">
                    <tbody>
                        @foreach ($titulos as $key => $titulo)
                            <tr>
                                <th style="background-color: {{ $titulo->first()->color }}" width="5%">
                                    [{{ sprintf('%02d', $key) }}]
                                </th>
                                <th colspan="6" width="95%">
                                    {{ encode($titulo->first() ? $titulo->first()->nombre_curso : '??') }}</th>
                            </tr>
                            <tr>
                                <th style="background-color: {{ $titulo->first()->color }}"></th>
                                <th width="10%">Teoría</th>
                                <th width="5%">
                                    {{ $titulo->where('TipoHora', 'T')->first() ? $titulo->where('TipoHora', 'T')->first()->Seccion : '??' }}
                                </th>
                                <td>{{ encode($titulo->where('TipoHora', 'T')->first() ? $titulo->where('TipoHora', 'T')->first()->docente : '??') }}
                                </td>
                                <th width="10%">Práctica</th>
                                <th width="5%">
                                    {{ $titulo->where('TipoHora', 'P')->first() ? $titulo->where('TipoHora', 'P')->first()->Grupo : '??' }}
                                </th>
                                <td>{{ encode($titulo->where('TipoHora', 'P')->first() ? $titulo->where('TipoHora', 'P')->first()->docente : '??') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="row">
                <h2>Mi Horario</h2>
                <table class="table table-bordered table-condensed" style="font-size: 12px">
                    <thead>
                        <tr class="bold">
                            <th width="10%">HORA</th>
                            <th width="15%">LUNES</th>
                            <th width="15%">MARTES</th>
                            <th width="15%">MIERCOLES</th>
                            <th width="15%">JUEVES</th>
                            <th width="15%">VIERNES</th>
                            <th width="15%">SABADO</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $hora = 7;
                        $index = 1;
                        ?>
                        @if (count($horario) > 0)
                            @foreach ($horas as $hora)
                                <tr>
                                    <td style="white-space: nowrap; vertical-align: middle" class="text-center">
                                        {{ $hora->hora_inicio }} - {{ $hora->hora_fin }}
                                    </td>
                                    @for ($j = 0; $j < 6; $j++)
                                        {{-- */; $x = $horario->get($hora->id + ($j*13)); /* --}}
                                        <td class="text-center"
                                            style="vertical-align: middle;height: {{ 100 / (count($x) ?: 1) }}%; padding: 0 !important">

                                            @if (is_array($x) || is_object($x))
                                                @foreach ($x as $curso)
                                                    <div
                                                        style="background-color: {{ $curso->color }}; color: #000;
                                                        height: {{ 100 / (count($x) ?: 1) }}%; vertical-align: middle; padding: 4px; margin: 0 !important">
                                                        [{{ sprintf('%02d', $curso->Numero) }}] [{{ $curso->Ambiente }}
                                                        - {{ $curso->TipoHora }}]
                                                    </div>
                                                @endforeach
                                            @endif
                                        </td>
                                    @endfor
                                </tr>
                                @if ($hora->id == 113)
                                    <tr style="background-color: #c8c8c8; color: #000000;" class="text-center">
                                        <td colspan="7">
                                            <h4 style="font-weight: medium; margin: 0; font-family: 'Ubuntu Condensed';">Descanso</h4>
                                        </td>
                                    </tr>
                                @endif
                                @if ($hora->id == 6)
                                    <tr style="background-color: #8e8d96; color: #fff;" class="text-center">
                                        <td colspan="7">
                                            <h4 style="font-weight: bold; margin: 0; font-family: 'Ubuntu Condensed';">REFRIGERIO</h4>
                                        </td>
                                    </tr>
                                @endif
                                @if ($hora->id == 119)
                                    <tr style="background-color: #c8c8c8; color: #000000;" class="text-center">
                                        <td colspan="7">
                                            <h4 style="font-weight: medium; margin: 0; font-family: 'Ubuntu Condensed';">Descanso</h4>
                                        </td>
                                    </tr>
                                @endif
                            @endforeach
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
{{-- Custom Imports --}}
@section('css')
    <style>
        td,
        th {
            border-color: #7f7f7f !important;
            vertical-align: middle !important;
        }

        .row {
            page-break-inside: avoid !important;
        }
    </style>
@endsection
@section('js')

@endsection
