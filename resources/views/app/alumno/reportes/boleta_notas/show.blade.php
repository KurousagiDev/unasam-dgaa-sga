@extends('print.layout')

@section('title', 'Boleta de notas - ' . $alumno->getId() . ' - ' . $semestre->Semestre)

@section('content')
    <div class="container">
        <div class="row header-membrete">
            <div class="col-xs-4 text-left">
                <img src="{{ public_path() .'/images/logo_frase.png'}}"
                     width="300px" alt="Unasam">
            </div>
            <div class="col-xs-8 text-muted text-right">
                <h5 class="lead" style="font-size: 15px; margin-bottom: 0">Vicerrectorado académico</h5>
                <div class="lead" style="font-size: 12px;">Dirección General de Asuntos Académicos</div>
            </div>
        </div>
        <hr>
        <div class="row row-valign-middle">
            <div class="col-xs-8">
                <h2 style="margin-top: 0;">Boleta de notas
                    <small>{{$semestre->Semestre}}</small>
                </h2>
                <p>
                    {{$alumno->escuela->nombre}} - {{$alumno->Curricula}}
                </p>
            </div>
            <div class="col-xs-4">
                <div class="text-right text-muted" style="font-size: 10px;">
                    {{Carbon::now()}}
                </div>
                <div class="text-right text-muted" style="font-size: 8px;">
                    {{user()->getId()}}
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-8">
                <h4>{{$alumno->NombreCompleto}}
                    <small>{{$alumno->getId()}}</small>
                </h4>
            </div>
        </div>

        <table class="table table-bordered table-condensed resumen-cursos">
            <thead>
            <tr>
                <th class="text-center" width="14%">Código</th>
                <th>Curso</th>
                <th class="text-center" width="10%">Sección</th>
                <th class="text-center" width="12%">Créd.</th>
                <th class="text-center" width="12%">Promedio</th>
            </tr>
            </thead>
            <tbody>
            @forelse($detalle['cursos'] as $indice => $curso)
                <tr>
                    <td class="text-center text-bold celda-codigo" style="background-color: {{ color_curso($indice) }};">
                        {{ $curso->curso }}
                    </td>
                    <td>
                        <div class="text-bold">{{ encode($curso->nombre) }}</div>
                        <div class="text-muted curso-docente">{{ encode(isset($curso->docente) ? $curso->docente : '—') }}</div>
                    </td>
                    <td class="text-center">{{ $curso->seccion }}</td>
                    <td class="text-center">{{ $curso->numerocreditos }}</td>
                    <td class="text-center text-bold">
                        {{ is_numeric($curso->promedio) ? number_format($curso->promedio, 2, '.', '') : $curso->promedio }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">No hay cursos con notas validadas en este semestre.</td>
                </tr>
            @endforelse
            </tbody>
            <tfoot>
            <tr>
                <td colspan="3" class="text-right text-bold">Promedio semestre</td>
                <td colspan="2" class="text-center text-bold">
                    {{ number_format($detalle['promedio_semestre'], 2, '.', '') }}
                </td>
            </tr>
            <tr>
                <td colspan="3" class="text-right text-bold">Créditos aprobados</td>
                <td colspan="2" class="text-center text-bold">{{ $detalle['creditos_aprobados'] }}</td>
            </tr>
            <tr>
                <td colspan="3" class="text-right text-bold">Total créditos</td>
                <td colspan="2" class="text-center text-bold">{{ $detalle['total_creditos'] }}</td>
            </tr>
            </tfoot>
        </table>
        <p class="nota-ayuda">
            Esta boleta muestra las notas finales validadas en el acta, después de que el docente validó su preacta.
        </p>
        @if(count($detalle['cursos']) > 0)
            <div class="grafico-boleta">
                <div class="grafico-titulo">Promedio por curso</div>
                <div class="grafico-ayuda">Escala 0–20. Cada barra usa el color del curso. La línea marca la nota aprobatoria 11.</div>
                <table class="grafico-tabla">
                    @foreach($detalle['cursos'] as $indice => $curso)
                        <tr>
                            <td class="grafico-etiqueta" style="color: {{ color_curso_fuente($indice) }};">{{ $curso->curso }}</td>
                            <td class="grafico-pista-celda">
                                <div class="progress">
                                    @if(is_numeric($curso->promedio))
                                        <div class="progress-bar"
                                             style="width: {{ min(100, max(0, $curso->promedio * 5)) }}%; background-color: {{ color_curso($indice) }}; border: 1px solid {{ color_curso($indice) }};"></div>
                                    @endif
                                    <div class="barra-umbral"></div>
                                </div>
                            </td>
                            <td class="grafico-valor">
                                {{ is_numeric($curso->promedio) ? number_format($curso->promedio, 2, '.', '') : '—' }}
                            </td>
                        </tr>
                    @endforeach
                </table>
            </div>
            @php
                $cursosAprobados = 0;
                $cursosDesaprobados = 0;
                foreach ($detalle['cursos'] as $curso) {
                    if (is_numeric($curso->promedio) && $curso->promedio >= 11) {
                        $cursosAprobados++;
                    } else {
                        $cursosDesaprobados++;
                    }
                }
                $cursosResultado = $cursosAprobados + $cursosDesaprobados;
                $pctAprobados = $cursosResultado > 0 ? round($cursosAprobados * 100 / $cursosResultado, 2) : 0;
                $pctDesaprobados = $cursosResultado > 0 ? round(100 - $pctAprobados, 2) : 0;
            @endphp
            <div class="grafico-boleta grafico-resultado">
                <div class="grafico-titulo">Aprobados y desaprobados</div>
                <div class="grafico-ayuda">Número de cursos con promedio ≥ 11 y con promedio &lt; 11.</div>
                <div class="progress progress-stacked">
                    @if($cursosAprobados > 0)
                        <div class="progress-bar progress-bar-success" style="width: {{ $pctAprobados }}%;">{{ $cursosAprobados }}</div>
                    @endif
                    @if($cursosDesaprobados > 0)
                        <div class="progress-bar progress-bar-danger" style="width: {{ $pctDesaprobados }}%;">{{ $cursosDesaprobados }}</div>
                    @endif
                </div>
                <div class="grafico-leyenda">
                    <span class="leyenda-item"><span class="leyenda-muestra progress-bar progress-bar-success"></span> {{ $cursosAprobados }} aprobados</span>
                    <span class="leyenda-item"><span class="leyenda-muestra progress-bar progress-bar-danger"></span> {{ $cursosDesaprobados }} desaprobados</span>
                </div>
            </div>
        @endif
    </div>
@endsection

@section('css')
    <style>
        
        .grafico-boleta {
            margin-top: 8px;
            page-break-inside: avoid;
        }

        .grafico-titulo {
            font-size: 11px;
            font-weight: bold;
            margin-bottom: 1px;
        }

        .grafico-ayuda,
        .grafico-leyenda {
            font-size: 8px;
            color: #555;
            margin-bottom: 4px;
        }

        .leyenda-item {
            margin-right: 12px;
        }

        .leyenda-muestra {
            display: inline-block;
            float: none;
            width: 12px;
            height: 8px;
            margin-right: 3px;
            vertical-align: middle;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .grafico-tabla {
            width: 100%;
            border-collapse: collapse;
        }

        .grafico-tabla td {
            padding: 2px 0;
            vertical-align: middle;
            border: 0;
        }

        .grafico-etiqueta {
            width: 78px;
            font-size: 8px;
            font-weight: bold;
            text-align: center;
            padding: 2px 4px !important;
            background: transparent;
        }

        .grafico-valor {
            width: 42px;
            font-size: 8px;
            text-align: right;
            padding-left: 6px !important;
        }

        .grafico-pista-celda {
            width: auto;
        }

        .grafico-boleta .progress {
            position: relative;
            height: 10px;
            margin-bottom: 0;
            background-color: #eef2f5;
            border-radius: 2px;
            box-shadow: none;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .grafico-boleta .progress-bar {
            line-height: 10px;
            box-shadow: none;
            box-sizing: border-box;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .grafico-boleta .progress-bar-success {
            background-color: #57a663;
        }

        .grafico-boleta .progress-bar-danger {
            background-color: #dc7272;
        }

        .grafico-resultado {
            margin-top: 12px;
        }

        .grafico-boleta .progress-stacked {
            height: 18px;
            margin-bottom: 4px;
        }

        .grafico-boleta .progress-stacked .progress-bar {
            float: left;
            line-height: 18px;
            font-size: 9px;
            font-weight: bold;
            color: #fff;
        }

        .barra-umbral {
            position: absolute;
            top: 0;
            bottom: 0;
            left: 55%;
            width: 1px;
            background: #1f4e79;
            z-index: 2;
        }

        @media print {
            table {
                page-break-after: auto
            }

            tr {
                page-break-inside: avoid;
                page-break-after: auto
            }

            td {
                page-break-inside: avoid;
                page-break-after: auto
            }

            thead {
                display: table-header-group
            }

            tfoot {
                display: table-footer-group
            }
        }

        .header-membrete,
        .row-valign-middle {
            display: table;
            width: 100%;
        }

        .header-membrete {
            margin-bottom: 30px;
        }

        .header-membrete:before,
        .header-membrete:after,
        .row-valign-middle:before,
        .row-valign-middle:after {
            display: none;
            content: none;
        }

        .header-membrete > [class*="col-"],
        .row-valign-middle > [class*="col-"] {
            display: table-cell;
            float: none;
            vertical-align: middle;
        }

        .resumen-cursos {
            font-size: 10px;
            width: 100%;
        }

        .celda-codigo {
            color: #222;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .curso-docente {
            font-size: 9px;
            margin-top: 1px;
        }

        .nota-ayuda {
            font-size: 9px;
            color: #555;
            margin-bottom: 16px;
        }

        tr, th, td {
            vertical-align: middle !important;
        }
    </style>
@endsection