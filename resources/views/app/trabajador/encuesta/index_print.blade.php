@extends('print.layout')
@section('title', 'Resultado de mis encuestas - ' . $trabajador->NombreCompleto)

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
                <h2>Resultados de las encuestas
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
            <div class="col-xs-12">
                <h3>{{ $trabajador->departamento->nombre }}</h3>
            </div>
        </div>
        <hr>
        <div class="row" style="padding-top: 100px">

        </div>

        <div class="row">
            <div class="row">
                <h3 class="text-center">
                    Resultados de las encuestas
                    <small>{{ $semestre->Semestre }}</small>
                </h3>
            </div>
            <div class="col-xs-8 col-xs-offset-2">
                <h4 class="text-justify">
                    El docente {{ encode($trabajador->NombreCompleto) }}, adscrito en el departamento
                    académico {{ $trabajador->departamento->nombre }}, obtuvo el calificativo
                    de <b>{{ $resumen->datos->promedio }}</b> en la
                    encuesta estudiantil del semestre {{ $semestre->Semestre }}, lo cual
                    indica un
                    resultado de <b>{{ $resumen->calificacion }}</b> según especificado a continuación:

                </h4>
            </div>
        </div>
        <hr>
        <div class="row">
            <h3>Cursos</h3>
        </div>
        <div class="row">
            <table class="table table-bordered table-hover table-condensed" id="docentes_table" style="width: 100%">
                <thead>
                    <tr>
                        <th rowspan="2">N°</th>
                        <th rowspan="2">Código</th>
                        <th class="nowrap" rowspan="2">Apellidos y nombres</th>
                        @foreach ($criterios as $key => $criterio)
                            <th class="text-center" colspan="3">Encuesta {{ $key + 1 }}
                            </th>
                        @endforeach
                        <th rowspan="2">Prom</th>
                        <th rowspan="2">Calificación</th>
                    </tr>
                    <tr>
                        @foreach ($criterios as $criterio)
                            <th class="text-center">Enc</th>
                            <th class="text-center">Pun</th>
                            <th class="text-center">Val</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($cursos as $key => $curso)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $curso['datos']['curricula'] }} {{ $curso['datos']['curso_codigo'] }}</td>
                            <td>
                                @if (!user()->esConsultas())
                                    <a
                                        href="/trabajador/{{ $curso['datos']['codigo'] }}/encuesta/{{ $semestre->Semestre }}">
                                        {{ $curso['datos']['curso'] }}
                                    </a>
                                @else
                                    {{ $curso['datos']['curso'] }}
                                @endif
                            </td>
                            @foreach ($criterios as $criterio)
                                <td class="text-center">{{ $curso[$criterio]['alumnos'] }}</td>
                                <td class="text-center">{{ $curso[$criterio]['suma'] }}</td>
                                <td class="text-center">
                                    {{ number_format(round($curso[$criterio]['promedio'], 2), 2) }}
                                </td>
                            @endforeach
                            <td class="text-center">
                                <b>{{ number_format(round($curso['datos']['promedio'], 2), 2) }}</b>
                            </td>
                            <td class="text-center">
                                <span class="label label-{{ $curso['datos']['label'] }}">
                                    {{ $curso['datos']['calificacion'] }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="row" style="padding-top: 250px">

        </div>
    </div>
@endsection
{{-- Custom Imports --}}
@section('css')
    <style>
        td,
        th {
            border-color: #7f7f7f !important;
        }

        .row {
            page-break-inside: avoid !important;
        }

        .container {
            page-break-inside: avoid !important;
        }
    </style>
@endsection
@section('js')

@endsection
