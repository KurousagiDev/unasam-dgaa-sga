@extends('print.layout')

@section('title', $tituloReporte . ' - ' . $semestre->Semestre)

@section('content')
    @foreach ($secciones as $index => $seccion)
        @if ($index > 0)
            <div style="page-break-before: always;"></div>
        @endif
        <div class="container">
            @include('auth._header')
            <div class="row">
                <div class="col-xs-8">
                    <h1>{{ $tituloReporte }}</h1>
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
                <div class="col-xs-6">
                    <p><strong>Semestre:</strong> {{ $semestre->nombre_completo }}</p>
                </div>
                <div class="col-xs-6">
                    <p><strong>Tipo de horario:</strong> {{ $tipoHorario ? $tipoHorario->Descripcion : '' }}</p>
                </div>
            </div>
            <div class="row">
                <div class="col-xs-12">
                    <h3>{{ $seccion['titulo'] }}
                        @if (!empty($seccion['subtitulo']))
                            <small>{{ $seccion['subtitulo'] }}</small>
                        @endif
                    </h3>
                </div>
            </div>
            <div class="row">
                <div class="col-xs-12">
                    @if ($modo === 'escuela')
                        <table class="table table-bordered table-condensed" width="100%">
                            <thead>
                                <tr style="page-break-inside: avoid">
                                    <th class="text-center">CÓDIGO</th>
                                    <th>DESCRIPCIÓN</th>
                                    <th class="text-center">CAP.</th>
                                    <th>TIPO</th>
                                    <th>LUGAR</th>
                                    <th class="text-center">PAB.</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (count($seccion['filas']) === 0)
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">Sin ambientes asignados.</td>
                                    </tr>
                                @else
                                    @foreach ($seccion['filas'] as $fila)
                                        <tr>
                                            <td width="10%" class="pad-hor text-center">{{ $fila[0] }}</td>
                                            <td class="pad-hor">{{ $fila[1] }}</td>
                                            <td width="6%" class="pad-hor text-center">{{ $fila[2] }}</td>
                                            <td width="18%" class="pad-hor">{{ $fila[3] }}</td>
                                            <td width="18%" class="pad-hor">{{ $fila[4] }}</td>
                                            <td width="8%" class="pad-hor text-center">{{ $fila[5] }}</td>
                                        </tr>
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                    @else
                        <table class="table table-bordered table-condensed" width="100%">
                            <thead>
                                <tr style="page-break-inside: avoid">
                                    <th>ESCUELA</th>
                                    <th class="text-center" width="20%">ABREVIATURA</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (count($seccion['filas']) === 0)
                                    <tr>
                                        <td colspan="2" class="text-center text-muted">Sin escuelas asignadas.</td>
                                    </tr>
                                @else
                                    @foreach ($seccion['filas'] as $fila)
                                        <tr>
                                            <td class="pad-hor">{{ $fila[0] }}</td>
                                            <td class="pad-hor text-center">{{ $fila[1] }}</td>
                                        </tr>
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>
        </div>
    @endforeach

    @if (count($secciones) === 0)
        <div class="container">
            @include('auth._header')
            <div class="row">
                <div class="col-xs-12">
                    <h1>{{ $tituloReporte }}</h1>
                    <p>No hay asignaciones para los filtros seleccionados.</p>
                </div>
            </div>
        </div>
    @endif
@endsection

@section('css')
    <style>
        .pad-hor {
            padding: 0 5px 0 5px !important;
        }
        h1 {
            font-size: 22px;
            margin-top: 10px;
        }
        h3 {
            font-size: 16px;
            margin-top: 15px;
        }
    </style>
@endsection
