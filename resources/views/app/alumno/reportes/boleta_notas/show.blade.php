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
                <th class="text-center" width="10%">Grupo</th>
                <th>Curso</th>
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
                    <td class="text-center">{{ $curso->seccion }}</td>
                    <td>
                        <div class="text-bold">{{ encode($curso->nombre) }}</div>
                        <div class="text-muted curso-docente">{{ encode(isset($curso->docente) ? $curso->docente : '—') }}</div>
                    </td>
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
        @php
            $graficoCursos = [];
            foreach ($detalle['cursos'] as $indice => $curso) {
                if (!is_numeric($curso->promedio)) {
                    continue;
                }
                $graficoCursos[] = [
                    'codigo' => $curso->curso,
                    'nombre' => encode($curso->nombre),
                    'promedio' => round((float) $curso->promedio, 2),
                    'color' => color_curso_fuente($indice),
                    'fondo' => color_curso($indice),
                ];
            }
            $altoGrafico = max(280, count($graficoCursos) * 38 + 96);
        @endphp
        @if(count($graficoCursos) > 0)
            <div class="grafico-boleta">
                <div class="grafico-boleta-titulo">Promedio por curso</div>
                <div class="grafico-boleta-ayuda">Escala 0–20. La línea marca la nota aprobatoria 11.</div>
                <div class="chartjs-boleta-canvas" style="height: {{ $altoGrafico }}px;">
                    <canvas id="graficoPromedios" width="700" height="{{ $altoGrafico }}" aria-label="Promedio por curso"></canvas>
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

        .grafico-boleta-titulo {
            font-size: 13px;
            font-weight: bold;
            color: #222;
            margin-bottom: 2px;
        }

        .grafico-boleta-ayuda {
            font-size: 9px;
            color: #555;
            margin-bottom: 8px;
        }

        .chartjs-boleta-canvas {
            position: relative;
            width: 700px;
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

@section('js')
    <script>
        if (!Function.prototype.bind) {
            Function.prototype.bind = function (thisp) {
                var fn = this;
                return function () {
                    return fn.apply(thisp, arguments);
                };
            };
        }
        window.requestAnimationFrame = window.requestAnimationFrame || function (cb) {
            return setTimeout(cb, 16);
        };
        window.cancelAnimationFrame = window.cancelAnimationFrame || function (id) {
            clearTimeout(id);
        };
        (function () {
            var proto = window.CanvasRenderingContext2D && CanvasRenderingContext2D.prototype;
            if (!proto) {
                return;
            }
            var original = proto.setLineDash;
            proto.setLineDash = function (dash) {
                if (!original) {
                    return;
                }
                if (!dash || !dash.length) {
                    dash = [1, 0];
                }
                return original.call(this, dash);
            };
        })();
    </script>
    @if(count($graficoCursos) > 0)
    <script>
        @php
            include(public_path() . '/js/plugins/chart2.9.4.js');
        @endphp
    </script>
    <script>
        (function () {
            var canvas = document.getElementById('graficoPromedios');
            if (!canvas || typeof Chart === 'undefined') {
                return;
            }

            var cursos = {!! json_encode($graficoCursos, JSON_UNESCAPED_UNICODE) !!};
            var etiquetas = [];
            var promedios = [];
            var fondos = [];
            var bordes = [];
            var i;

            for (i = 0; i < cursos.length; i++) {
                etiquetas.push(cursos[i].codigo);
                promedios.push(cursos[i].promedio);
                fondos.push(cursos[i].fondo);
                bordes.push(cursos[i].color);
            }

            Chart.pluginService.register({
                afterDraw: function (chart) {
                    if (!chart.chartArea || chart.canvas.id !== 'graficoPromedios') {
                        return;
                    }

                    var ctx = chart.chart.ctx;
                    var xScale = chart.scales['x-axis-0'];
                    var meta = chart.getDatasetMeta(0);
                    var xUmbral = xScale.getPixelForValue(11);
                    var j;
                    var barra;
                    var valor;
                    var xValor;

                    ctx.save();
                    ctx.beginPath();
                    ctx.moveTo(xUmbral, chart.chartArea.top);
                    ctx.lineTo(xUmbral, chart.chartArea.bottom);
                    ctx.lineWidth = 1;
                    ctx.strokeStyle = '#c53030';
                    ctx.stroke();
                    ctx.fillStyle = '#c53030';
                    ctx.font = '9px DejaVu Sans, sans-serif';
                    ctx.fillText('11', xUmbral + 3, chart.chartArea.top + 10);

                    ctx.font = '10px DejaVu Sans, sans-serif';
                    ctx.textBaseline = 'middle';
                    for (j = 0; j < meta.data.length; j++) {
                        barra = meta.data[j];
                        valor = chart.data.datasets[0].data[j];
                        if (valor >= 17) {
                            ctx.fillStyle = '#222';
                            ctx.textAlign = 'right';
                            ctx.fillText(valor.toFixed(2), barra._model.x - 6, barra._model.y);
                        } else {
                            ctx.fillStyle = '#333';
                            ctx.textAlign = 'left';
                            ctx.fillText(valor.toFixed(2), barra._model.x + 6, barra._model.y);
                        }
                    }
                    ctx.textAlign = 'left';
                    ctx.restore();
                }
            });

            new Chart(canvas, {
                type: 'horizontalBar',
                data: {
                    labels: etiquetas,
                    datasets: [{
                        label: 'Promedio',
                        data: promedios,
                        backgroundColor: fondos,
                        borderColor: bordes,
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    layout: {
                        padding: { right: 8 }
                    },
                    legend: { display: false },
                    tooltips: {
                        callbacks: {
                            title: function (items) {
                                var indice = items[0].index;
                                return cursos[indice].codigo + ' · ' + cursos[indice].nombre;
                            }
                        }
                    },
                    scales: {
                        xAxes: [{
                            ticks: {
                                beginAtZero: true,
                                min: 0,
                                max: 20,
                                stepSize: 2,
                                fontColor: '#555'
                            },
                            gridLines: { color: 'rgba(108, 117, 125, .15)' }
                        }],
                        yAxes: [{
                            ticks: { fontColor: '#333' },
                            gridLines: { display: false }
                        }]
                    }
                }
            });
        })();
    </script>
    @endif
@endsection