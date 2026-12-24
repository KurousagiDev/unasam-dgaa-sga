@extends('print.layout')

@section('title', 'Avance de notas - ' . $alumno->getId())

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
                <h2 style="margin-top: 0;">Avance de notas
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
                <th class="text-center" width="12%" rowspan="2">Código</th>
                <th rowspan="2">Curso</th>
                <th class="text-center" width="8%" rowspan="2">Créd.</th>
                <th class="text-center" colspan="2">Avance</th>
                <th class="text-center" colspan="2">Cierre</th>
                <th class="text-center" width="8%" rowspan="2">Pendientes</th>
                <th class="text-center" width="12%" rowspan="2">Estado</th>
            </tr>
            <tr>
                <th class="text-center" width="6%">Calc.</th>
                <th class="text-center" width="5%">Red.</th>
                <th class="text-center" width="6%">Calc.</th>
                <th class="text-center" width="5%">Red.</th>
            </tr>
            </thead>
            <tbody>
            @foreach($cursos as $indice => $curso)
                @php
                    $visible = $curso->Encuesta || $semestre->Semestre != config('settings.semestre') || guard()=='admin';
                    $nombreCurso = $curso->datoscurso ? $curso->datoscurso->Nombre : $curso->Curso;
                    $avance = $curso->avance;
                    $colorCurso = color_curso($indice);
                @endphp
                <tr>
                    <td class="text-center text-bold celda-codigo" style="background-color: {{$colorCurso}};">{{$curso->Curso}}</td>
                    <td>{{$nombreCurso}}</td>
                    <td class="text-center">{{$curso->datoscurso ? $curso->datoscurso->NumeroCreditos : '—'}}</td>
                    @if(!$curso->formulas || $curso->formulas->isEmpty())
                        <td class="text-center" colspan="2">—</td>
                        <td class="text-center" colspan="2">—</td>
                        <td class="text-center">—</td>
                        <td>Sin fórmula</td>
                    @elseif(!$visible)
                        <td class="text-center" colspan="2">—</td>
                        <td class="text-center" colspan="2">—</td>
                        <td class="text-center">—</td>
                        <td>Encuesta pendiente</td>
                    @else
                        <td class="text-center">
                            {{$avance['promedio_avance'] !== null ? number_format($avance['promedio_avance'], 2, '.', '') : '—'}}
                        </td>
                        <td class="text-center nota-redondeada nota-avance-redondeada">
                            {{$avance['promedio_avance'] !== null ? number_format($avance['promedio_avance_redondeado'], 0, '.', '') : '—'}}
                        </td>
                        <td class="text-center">
                            {{$avance['promedio_cierre'] !== null ? number_format($avance['promedio_cierre'], 2, '.', '') : '—'}}
                        </td>
                        <td class="text-center nota-redondeada">
                            {{$avance['promedio_cierre'] !== null ? number_format($avance['promedio_cierre_redondeado'], 0, '.', '') : '—'}}
                        </td>
                        <td class="text-center">{{$avance['pendientes']}} de {{$avance['total_hojas']}}</td>
                        <td class="text-center">
                            @if($avance['completo'] && $avance['promedio_final'] !== null)
                                {{$avance['aprobado'] ? 'Aprobado' : 'Desaprobado'}}
                                ({{$avance['promedio_final']}})
                            @elseif($avance['pendientes'] > 0)
                                En curso
                            @else
                                Completo
                            @endif
                        </td>
                    @endif
                </tr>
            @endforeach
            </tbody>
        </table>
        <p class="nota-ayuda">
            
            <strong>Importante:</strong> Este documento muestra solo el avance de notas.
            Las notas finales se pueden consultar en la Boleta de notas, después de que el docente valide su preacta.
            <br>
            El promedio de avance usa solo las evaluaciones ya ingresadas.
            En el resumen y el detalle se muestra el valor calculado y el redondeado.
        </p>
        <div class="tablero-avance">
            <table class="tablero-kpis">
                <tr>
                    <td class="kpi-avance">
                        <div class="kpi-valor">
                            {{$tablero['promedio_avance'] !== null ? number_format($tablero['promedio_avance'], 2, '.', '') : '—'}}
                        </div>
                        <div class="kpi-redondeado">
                            Redondeado {{$tablero['promedio_avance_redondeado'] !== null ? number_format($tablero['promedio_avance_redondeado'], 2, '.', '') : '—'}}
                        </div>
                        <div class="kpi-etiqueta">Promedio ponderado de avance</div>
                    </td>
                    <td class="kpi-cierre">
                        <div class="kpi-valor">
                            {{$tablero['promedio_cierre'] !== null ? number_format($tablero['promedio_cierre'], 2, '.', '') : '—'}}
                        </div>
                        <div class="kpi-redondeado">
                            Redondeado {{$tablero['promedio_cierre_redondeado'] !== null ? number_format($tablero['promedio_cierre_redondeado'], 2, '.', '') : '—'}}
                        </div>
                        <div class="kpi-etiqueta">Promedio ponderado de cierre</div>
                    </td>
                    <td class="kpi-progreso">
                        <div class="kpi-valor">
                            {{$tablero['pct_evaluaciones'] !== null ? number_format($tablero['pct_evaluaciones'], 1, '.', '') . '%' : '—'}}
                        </div>
                        <div class="kpi-etiqueta">
                            Evaluaciones ingresadas
                            ({{$tablero['evaluaciones_ingresadas']}} de {{$tablero['evaluaciones_total']}})
                        </div>
                    </td>
                    <td class="kpi-aprobados">
                        <div class="kpi-valor">
                            {{$tablero['cursos_aprobatorios']}} / {{$tablero['cursos_con_avance']}}
                        </div>
                        <div class="kpi-etiqueta">Cursos con avance ≥ 11</div>
                    </td>
                </tr>
            </table>

            <div class="grafico-bloque">
                <div class="grafico-titulo">Avance por curso</div>
                <div class="grafico-ayuda">Escala 0–20. La línea marca la nota aprobatoria 11.</div>
                <table class="grafico-tabla">
                    @foreach($tablero['filas'] as $indice => $fila)
                        <tr>
                            <td class="grafico-etiqueta" style="color: {{color_curso_fuente($indice)}};">{{$fila['etiqueta']}}</td>
                            <td class="grafico-pista-celda">
                                <div class="progress ">
                                    @if($fila['visible'] && $fila['avance'] !== null)
                                        <div class="progress-bar  {{$fila['avance'] >= 11 ? 'progress-bar-success' : 'progress-bar-danger'}}"
                                             style="width: {{min(100, max(0, $fila['avance'] * 5))}}%;"></div>
                                    @endif
                                    <div class="barra-umbral"></div>
                                </div>
                            </td>
                            <td class="grafico-valor">
                                @if($fila['visible'] && $fila['avance'] !== null)
                                    {{number_format($fila['avance'], 0, '.', '')}}
                                @else
                                    —
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </table>
            </div>

            <div class="grafico-bloque">
                <div class="grafico-titulo">Avance y cierre por curso</div>
                <div class="grafico-ayuda">La barra ámbar es el cierre si las pendientes se registran como 0.</div>
                <div class="grafico-leyenda">
                    <span class="leyenda-item"><span class="leyenda-muestra progress-bar progress-bar-success "></span> Avance ≥ 11</span>
                    <span class="leyenda-item"><span class="leyenda-muestra progress-bar progress-bar-danger "></span> Avance &lt; 11</span>
                    <span class="leyenda-item"><span class="leyenda-muestra progress-bar progress-bar-warning "></span> Cierre</span>
                </div>
                <table class="grafico-tabla">
                    @foreach($tablero['filas'] as $indice => $fila)
                        <tr>
                            <td class="grafico-etiqueta" style="color: {{color_curso_fuente($indice)}};">{{$fila['etiqueta']}}</td>
                            <td class="grafico-pista-celda">
                                <div class="progress  progress-doble">
                                    @if($fila['visible'] && $fila['avance'] !== null)
                                        <div class="progress-bar  {{$fila['avance'] >= 11 ? 'progress-bar-success' : 'progress-bar-danger'}}"
                                             style="width: {{min(100, max(0, $fila['avance'] * 5))}}%;"></div>
                                    @endif
                                    <div class="barra-umbral"></div>
                                </div>
                                <div class="progress  progress-doble">
                                    @if($fila['visible'] && $fila['cierre'] !== null)
                                        <div class="progress-bar  progress-bar-warning"
                                             style="width: {{min(100, max(0, $fila['cierre'] * 5))}}%;"></div>
                                    @endif
                                    <div class="barra-umbral"></div>
                                </div>
                            </td>
                            <td class="grafico-valor grafico-valor-doble">
                                @if($fila['visible'])
                                    {{$fila['avance'] !== null ? number_format($fila['avance'], 0, '.', '') : '—'}}
                                    <br>
                                    {{$fila['cierre'] !== null ? number_format($fila['cierre'], 0, '.', '') : '—'}}
                                @else
                                    —
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </table>
            </div>

            <div class="grafico-bloque">
                <div class="grafico-titulo">Evaluaciones ingresadas por curso</div>
                <div class="grafico-ayuda">Porcentaje de hojas de la fórmula que ya tienen nota.</div>
                <table class="grafico-tabla">
                    @foreach($tablero['filas'] as $indice => $fila)
                        <tr>
                            <td class="grafico-etiqueta" style="color: {{color_curso_fuente($indice)}};">{{$fila['etiqueta']}}</td>
                            <td class="grafico-pista-celda">
                                <div class="progress ">
                                    @if($fila['visible'] && $fila['pct_ingresadas'] !== null)
                                        <div class="progress-bar  progress-bar-info"
                                             style="width: {{min(100, max(0, $fila['pct_ingresadas']))}}%;"></div>
                                    @endif
                                </div>
                            </td>
                            <td class="grafico-valor">
                                @if($fila['visible'] && $fila['pct_ingresadas'] !== null)
                                    {{number_format($fila['pct_ingresadas'], 1, '.', '')}}%
                                @else
                                    —
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </table>
            </div>
        </div>

        @foreach($cursos as $indice => $curso)
            @php
                $visible = $curso->Encuesta || $semestre->Semestre != config('settings.semestre') || guard()=='admin';
                $nombreCurso = $curso->datoscurso ? $curso->datoscurso->Nombre : $curso->Curso;
                $avance = $curso->avance;
                $colorCurso = color_curso($indice);
                $colorCursoFuente = color_curso_fuente($indice);
            @endphp
            <div class="bloque-curso" style="border-left-color: {{$colorCursoFuente}};">
                <div class="curso-cabecera">
                    <h4>
                        <span class="curso-codigo" style="color: {{$colorCursoFuente}};">{{$curso->Curso}}</span>
                        — {{$nombreCurso}}
                    </h4>
                    <div class="curso-meta-row">
                        <div class="curso-meta">
                            @if($curso->datoscurso)
                                {{$curso->datoscurso->NumeroCreditos}} créditos
                            @endif
                            @if($curso->Seccion)
                                · Sección {{$curso->Seccion}}
                            @endif
                            @if($curso->Grupo)
                                · Grupo {{$curso->Grupo}}
                            @endif
                            @if(!empty($curso->Nombredocente))
                                · {{$curso->Nombredocente}}
                            @endif
                        </div>
                        @if($avance && !empty($avance['formula_texto']))
                            <div class="curso-formula">Fórmula: {{$avance['formula_texto']}}</div>
                        @endif
                    </div>
                </div>

                @if(!$curso->formulas || $curso->formulas->isEmpty())
                    <div class="alert alert-warning">
                        Este curso todavía no tiene fórmula de evaluación registrada.
                    </div>
                @elseif(!$visible)
                    <div class="alert alert-info">
                        Srs. Estudiantes: Se les recuerda y exhorta a cumplir puntualmente las normas de índole
                        académico, por lo que se les pide completar la encuesta al
                        desempeño docente dentro de las fechas establecidas.
                    </div>
                @else
                    <table class="table table-bordered table-condensed tabla-notas">
                        <thead>
                        <tr>
                            <th width="12%" style="background-color: {{$colorCurso}};" rowspan="2">Criterio</th>
                            <th style="background-color: {{$colorCurso}};" rowspan="2">Descripción</th>
                            <th width="10%" class="text-right" style="background-color: {{$colorCurso}};" rowspan="2">Peso</th>
                            <th class="text-center" style="background-color: {{$colorCurso}};" colspan="2">Nota</th>
                            <th width="14%" style="background-color: {{$colorCurso}};" rowspan="2">Estado</th>
                        </tr>
                        <tr>
                            <th width="8%" class="text-right" style="background-color: {{$colorCurso}};">Calc.</th>
                            <th width="6%" class="text-right" style="background-color: {{$colorCurso}};">Red.</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($avance['criterios'] as $criterio)
                            <tr class="fila-criterio">
                                <td>{{$criterio['variable']}}</td>
                                <td>
                                    {{$criterio['descripcion']}}
                                    @if(!empty($criterio['formula_texto']))
                                        <div class="subformula">{{$criterio['formula_texto']}}</div>
                                    @endif
                                </td>
                                <td class="text-right">{{$criterio['peso']}}</td>
                                <td class="text-right" colspan="2">
                                    {{$criterio['nota_avance'] !== null ? number_format($criterio['nota_avance'], 2, '.', '') : '—'}}
                                </td>
                                <td class="text-center">
                                    @if($criterio['estado'] == 'completo' || $criterio['estado'] == 'ingresada')
                                        Ingresada
                                    @elseif($criterio['estado'] == 'parcial')
                                        Parcial
                                    @elseif($criterio['estado'] == 'cero')
                                        Cero
                                    @elseif($criterio['estado'] == 'sustituida')
                                        Sustituida
                                    @else
                                        Pendiente
                                    @endif
                                </td>
                            </tr>
                            @foreach($criterio['detalles'] as $detalle)
                                <tr class="fila-detalle">
                                    <td>{{$detalle['variable']}}</td>
                                    <td>{{$detalle['descripcion']}}</td>
                                    <td class="text-right">{{$detalle['peso']}}</td>
                                    <td class="text-right" colspan="2">
                                        {{$detalle['nota'] !== null ? number_format($detalle['nota'], 2, '.', '') : '—'}}
                                    </td>
                                    <td>
                                        @if($detalle['estado'] == 'sustituida')
                                            Sustituida
                                        @elseif($detalle['estado'] == 'cero')
                                            Cero
                                        @elseif($detalle['estado'] == 'ingresada')
                                            Ingresada
                                        @else
                                            Pendiente
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        @endforeach
                        </tbody>
                        <tfoot>
                        <tr>
                            <td colspan="3" class="text-right text-bold">Promedio de avance</td>
                            <td class="text-right">
                                {{$avance['promedio_avance'] !== null ? number_format($avance['promedio_avance'], 2, '.', '') : '—'}}
                            </td>
                            <td class="text-right nota-redondeada nota-avance-redondeada">
                                {{$avance['promedio_avance'] !== null ? number_format($avance['promedio_avance_redondeado'], 0, '.', '') : '—'}}
                            </td>
                            <td>Solo ingresadas</td>
                        </tr>
                        <tr>
                            <td colspan="3" class="text-right text-bold">Promedio de cierre</td>
                            <td class="text-right text-bold">
                                {{$avance['promedio_cierre'] !== null ? number_format($avance['promedio_cierre'], 2, '.', '') : '—'}}
                            </td>
                            <td class="text-right nota-redondeada">
                                {{$avance['promedio_cierre'] !== null ? number_format($avance['promedio_cierre_redondeado'], 0, '.', '') : '—'}}
                            </td>
                            <td>Pendientes = 0</td>
                        </tr>
                        @if($curso->sustitutorio)
                            <tr>
                                <td colspan="3" class="text-right text-bold">Sustitutorio</td>
                                <td class="text-right text-bold" colspan="2">
                                    {{$avance['sustitutorio_nota'] !== null ? number_format($avance['sustitutorio_nota'], 2, '.', '') : '—'}}
                                </td>
                                <td>
                                    {{$avance['sustitutorio_variable'] ? $avance['sustitutorio_variable'] : '—'}}
                                </td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-right text-bold">Promedio sustituido</td>
                                <td class="text-right text-bold">
                                    {{$avance['promedio_sustituido'] !== null ? number_format($avance['promedio_sustituido'], 2, '.', '') : '—'}}
                                </td>
                                <td class="text-right nota-redondeada">
                                    {{$avance['promedio_sustituido'] !== null ? number_format($avance['promedio_sustituido_redondeado'], 0, '.', '') : '—'}}
                                </td>
                                <td></td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-right text-bold">Aplazado</td>
                                <td class="text-right text-bold" colspan="2">
                                    @if(substr($semestre->Semestre, 4, 2) == '-0')
                                        —
                                    @else
                                        {{$avance['aplazado_nota'] !== null ? number_format($avance['aplazado_nota'], 2, '.', '') : '—'}}
                                    @endif
                                </td>
                                <td></td>
                            </tr>
                        @endif
                        @if($avance['promedio_final'] !== null)
                            <tr>
                                <td colspan="3" class="text-right text-bold">Promedio final</td>
                                <td class="text-right text-bold">
                                    {{number_format($avance['promedio_final_calculado'], 2, '.', '')}}
                                </td>
                                <td class="text-right nota-redondeada">
                                    {{$avance['promedio_final']}}
                                </td>
                                <td>{{$avance['aprobado'] ? 'Aprobado' : 'Desaprobado'}}</td>
                            </tr>
                        @endif
                        </tfoot>
                    </table>
                @endif
            </div>
        @endforeach
    </div>
@endsection
@section('css')
    <style>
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

        .resumen-cursos,
        .tabla-notas {
            font-size: 10px;
            width: 100%;
        }

        .celda-codigo {
            color: #222;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .grafico-etiqueta {
            background: transparent;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .nota-ayuda {
            font-size: 9px;
            color: #555;
            margin-bottom: 16px;
        }

        .nota-ayuda strong {
            color: #222;
        }

        .tablero-avance {
            margin-bottom: 18px;
            page-break-inside: avoid;
        }

        .tablero-kpis {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }

        .tablero-kpis td {
            width: 25%;
            border: 1px solid #d0d7de;
            text-align: center;
            padding: 8px 6px;
            vertical-align: middle;
        }

        .kpi-avance {
            background: #e8f2fb;
            border-color: #8fb8dc !important;
        }

        .kpi-cierre {
            background: #fff4e5;
            border-color: #f0c48a !important;
        }

        .kpi-progreso {
            background: #eaf6f4;
            border-color: #8ec9c0 !important;
        }

        .kpi-aprobados {
            background: #eaf6ea;
            border-color: #93c793 !important;
        }

        .kpi-avance .kpi-valor { color: #1f6aa5; }
        .kpi-cierre .kpi-valor { color: #c56a00; }
        .kpi-progreso .kpi-valor { color: #0f766e; }
        .kpi-aprobados .kpi-valor { color: #2e7d32; }

        .kpi-valor {
            font-size: 16px;
            font-weight: bold;
            line-height: 1.2;
        }

        .kpi-etiqueta {
            font-size: 8px;
            color: #555;
            margin-top: 2px;
        }

        .kpi-redondeado {
            font-size: 8px;
            color: #555;
            font-weight: normal;
        }

        .nota-redondeada {
            color: #555;
            font-weight: normal;
        }

        .nota-avance-redondeada {
            font-weight: bold;
            color: #222;
            background-color: #f0f0f0;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .grafico-bloque {
            margin-bottom: 12px;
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
        }

        .grafico-valor {
            width: 42px;
            font-size: 8px;
            text-align: right;
            padding-left: 6px !important;
        }

        .grafico-valor-doble {
            line-height: 1.15;
        }

        .grafico-pista-celda {
            width: auto;
        }

        .tablero-avance .progress {
            position: relative;
            height: 10px;
            margin-bottom: 0;
            background-color: #eef2f5;
            border-radius: 2px;
            box-shadow: none;
        }

        .tablero-avance .progress-doble {
            height: 8px;
            margin-bottom: 2px;
        }

        .tablero-avance .progress-bar {
            line-height: 10px;
            box-shadow: none;
        }

        .tablero-avance .progress-bar-success {
            background-color: #57a663;
        }

        .tablero-avance .progress-bar-danger {
            background-color: #dc7272;
        }

        .tablero-avance .progress-bar-warning {
            background-color: #e29956;
        }

        .tablero-avance .progress-bar-info {
            background-color: #5e98cb;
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

        .bloque-curso {
            margin-bottom: 18px;
            padding-left: 8px;
            border-left: 3px solid #ccc;
            page-break-inside: avoid !important;
        }

        .curso-cabecera h4 {
            margin-bottom: 2px;
        }

        .curso-codigo {
            font-weight: bold;
        }

        .tabla-notas thead th {
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .curso-meta,
        .curso-formula,
        .subformula {
            font-size: 9px;
            color: #555;
        }

        .curso-meta-row {
            display: table;
            width: 100%;
            margin-bottom: 6px;
        }

        .curso-meta-row .curso-meta,
        .curso-meta-row .curso-formula {
            display: table-cell;
            vertical-align: middle;
        }

        .curso-meta-row .curso-formula {
            text-align: right;
        }

        .fila-criterio td {
            font-weight: bold;
            background: #f3f3f3;
        }

        .fila-detalle td:first-child,
        .fila-detalle td:nth-child(2) {
            padding-left: 16px;
        }

        tr, th, td {
            vertical-align: middle !important;
        }
    </style>
@endsection
