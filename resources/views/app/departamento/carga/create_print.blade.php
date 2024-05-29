@extends('print.layout')
@section('title', 'Carga académica - ' . $departamento->nombre)

{{-- Content --}}
@section('content')
    <div class="container">
        <div class="row">
            <div class="col-xs-4">
                <img src="{{ public_path() . '/images/logo_frase_md.png' }}" style="float: left;" width="350px" height="90px"
                    alt="Unasam">
            </div>
            <div class="col-xs-4">

            </div>
            <div class="col-xs-4">
                <h3 class="text-center pull-right">Vicerrectorado académico <br>
                    <small> Oficina General de Estudios</small>
                </h3>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-4 pull-right">
                <div class="text-right">
                    {{ Carbon::now() }}, {{ user()->getId() }}
                </div>
            </div>

        </div>
        <div class="row">
            <div class="col-xs-12">
                <h2>Carga académica por curso</h2>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
                <h3>{{ $departamento->nombre }}
                    <small>{{ $semestre }}</small>
                </h3>
            </div>
        </div>
        <hr>

        <div class="row">
            <div class="col-xs-12">
                <table class="table table-hover table-condensed table-bordered" id="table_teoria"
                    style="width: 100%; font-size: 10px">
                    <thead>
                        <tr>
                            <th>N°</th>
                            <th>Escuela</th>
                            <th>Código</th>
                            <th>Curr.</th>
                            <th>Curso</th>
                            <th>Ciclo</th>
                            <th>Cred.</th>
                            <th>H.T.</th>
                            <th>H.P.</th>
                            <th>Matri</th>
                            <th>Secciones (T)</th>
                            <th>Grupos (P)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($cursos as $index => $curso)
                            @if (count($curso->secciones) > 0)
                                @foreach ($curso->secciones as $index2 => $seccion)
                                    @foreach ($seccion->grupos as $index3 => $grupo)
                                        <tr>
                                            @if ($index2 == 0 && $index3 == 0)
                                                <td style="white-space: nowrap;" rowspan="{{ $curso->longitud }}">
                                                    {{ $index + 1 }}
                                                </td>
                                                <td style="white-space: nowrap;" rowspan="{{ $curso->longitud }}">
                                                    {{ $curso->abreviatura_escuela }}
                                                </td>
                                                <td style="" rowspan="{{ $curso->longitud }}">
                                                    {{ $curso->Curso }}
                                                </td>
                                                <td rowspan="{{ $curso->longitud }}">
                                                    {{ $curso->Curricula }}
                                                </td>
                                                <td rowspan="{{ $curso->longitud }}">
                                                    <b>{{ $curso->Nombre }}</b>
                                                </td>
                                                <td rowspan="{{ $curso->longitud }}">
                                                    {{ $curso->Ciclo }}
                                                </td>
                                                <td rowspan="{{ $curso->longitud }}" class="text-right">
                                                    {{ $curso->NumeroCreditos }}
                                                </td>
                                                <td rowspan="{{ $curso->longitud }}" class="text-right">
                                                    {{ $curso->HorasTeoria }}
                                                </td>
                                                <td rowspan="{{ $curso->longitud }}" class="text-right">
                                                    {{ $curso->HorasPractica }}
                                                </td>
                                                <td rowspan="{{ $curso->longitud }}" class="text-right">
                                                    {{ $curso->pre_matriculados }} </td>
                                            @endif
                                            @if ($index3 == 0)
                                                <td class="text-thin" rowspan="{{ $seccion->longitud }}">
                                                    ({{ $seccion->Seccion }})
                                                    - {{ $seccion->nombre_docente }} -
                                                    ({{ $seccion->Matriculado }}) -
                                                    [{{ $seccion->tipo }}]
                                                </td>
                                            @endif
                                            <td>

                                                ({{ $grupo->Grupo }}) - {{ $grupo->Nombredocente }}
                                            </td>

                                        </tr>
                                    @endforeach
                                    @if (count($seccion->grupos) == 0)
                                        @if (!($con_alumnos && $curso->pre_matriculados + $curso->ingresantes <= 0))
                                            <tr>
                                                <td style="white-space: nowrap;" v-if="index2 == 0 "
                                                    rowspan="{{ $curso->longitud }}">{{ $index + 1 }}</td>
                                                <td style="white-space: nowrap;" v-if="index2 == 0 "
                                                    rowspan="{{ $curso->longitud }}">{{ $curso->abreviatura_escuela }}
                                                </td>
                                                <td style="" v-if="index2 == 0 " rowspan="{{ $curso->longitud }}">
                                                    {{ $curso->Curso }}</td>
                                                <td v-if="index2 == 0 " rowspan="{{ $curso->longitud }}">
                                                    {{ $curso->Curricula }}</td>
                                                <td v-if="index2 == 0 " rowspan="{{ $curso->longitud }}">
                                                    <b>{{ $curso->Nombre }}</b>
                                                </td>
                                                <td v-if="index2 == 0 " rowspan="{{ $curso->longitud }}">
                                                    {{ $curso->Ciclo }}</td>
                                                <td v-if="index2 == 0 " rowspan="{{ $curso->longitud }}"
                                                    class="text-right">{{ $curso->NumeroCreditos }}</td>
                                                <td v-if="index2 == 0 " rowspan="{{ $curso->longitud }}"
                                                    class="text-right">{{ $curso->HorasTeoria }}</td>
                                                <td v-if="index2 == 0 " rowspan="{{ $curso->longitud }}"
                                                    class="text-right">{{ $curso->HorasPractica }}</td>
                                                <td v-if="index2 == 0 " rowspan="{{ $curso->longitud }}"
                                                    class="text-right">
                                                    {{ $curso->pre_matriculados }}
                                                </td>
                                                <td>
                                                    ({{ $seccion->Seccion }})
                                                    - {{ $seccion->nombre_docente }} -
                                                    ({{ $seccion->Matriculado }}) -
                                                    [{{ $seccion->tipo }}]
                                                </td>
                                                <td>
                                                    No hay grupos en esta sección
                                                </td>
                                            </tr>
                                        @endif
                                    @endif
                                @endforeach
                            @else
                                @if (!($con_alumnos && $curso->pre_matriculados + $curso->ingresantes <= 0))
                                    <tr>
                                        <td style="white-space: nowrap;">{{ $index + 1 }}</td>
                                        <td style="white-space: nowrap;">{{ $curso->abreviatura_escuela }}</td>
                                        <td style="white-space: nowrap;">{{ $curso->Curso }}</td>
                                        <td>{{ $curso->Curricula }}</td>
                                        <td>
                                            <b>{{ $curso->Nombre }}</b>
                                        </td>
                                        <td>{{ $curso->Ciclo }}</td>
                                        <td class="text-right">{{ $curso->NumeroCreditos }}</td>
                                        <td class="text-right">{{ $curso->HorasTeoria }}</td>
                                        <td class="text-right">{{ $curso->HorasPractica }}</td>
                                        <td class="text-right">
                                            {{ $curso->pre_matriculados }}
                                        </td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                @endif
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>
@endsection
{{-- Custom Imports --}}
@section('css')
    <style>
        .row {
            page-break-inside: avoid !important;
        }

        .container {
            page-break-inside: avoid !important;
        }

        td {
            vertical-align: middle !important;
        }

        tr,
        thead,
        tbody,
        table {
            page-break-inside: avoid !important;
        }
    </style>
@endsection
@section('js')
    <script></script>
@endsection
